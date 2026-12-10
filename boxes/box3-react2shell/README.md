# box3-react2shell — React2Shell (CVE-2025-55182)

**自作の最小 Next.js 15.5.6 アプリ**（App Router / React Server Components）。
vulhub は使わず、中身が読めるように薄く自前で構築している。

- ⚠️ 実際に悪用が観測され CISA KEV 登録済み（Advisory: `GHSA-fv66-9v8q-g76r` / 2025-12-03）。**絶対に外部公開しない。**

## なぜ「薄いアプリ」で成立するのか（教材ポイント）
この CVE の脆弱性は **アプリのコードではなく、Next.js 15.5.6 が内蔵する
`react-server-dom-webpack`（19.x）のデシリアライザ側**にある。
Next.js は Server Action のリクエストボディを **React Flight 形式**として復元するが、
この復元処理に細工した値（`$1:__proto__:then` / `constructor:constructor` 等）を流し込むと
プロトタイプチェーンを辿られ、最終的に `Function` 経由で任意コード実行に至る。

→ つまり **Server Action を 1 つ持つだけの素の App Router アプリ**（＝このログイン画面）で
再現する。「自分のコードは綺麗でも、脆弱バージョンのフレームワークを使っているだけで陥落する」
というサプライチェーン/バージョン依存リスクを体験させるのが狙い。

脆弱な版: `react-server-dom-webpack` **19.0.0 / 19.1.0 / 19.1.1 / 19.2.0**（修正: 19.0.1 / 19.1.2 / 19.2.1）。
`next@15.5.6` はこの未修正の版を内蔵する（vulhub のプレビルドイメージ `vulhub/nextjs:15.5.6` と同じ土台）。

## 構成
```
boxes/box3-react2shell/
├── Dockerfile          # node:20 で next@15.5.6 を厳密固定ビルド → next start (0.0.0.0:3000)。root.txt フラグ同梱
├── package.json        # next/react/react-dom を厳密固定（^ を付けない。上げると脆弱性が消える）
├── next.config.js      # 最小（特別な「穴」は不要）
└── app/
    ├── layout.js
    ├── page.js         # それっぽいログイン画面（Server Action を参照）
    ├── actions.js      # "use server" のログイン Action（中身はごく普通）
    └── globals.css
```

## 攻撃の流れ
1. 細工した multipart POST を `/` へ送る（ヘッダ `Next-Action: x`、未認証）。
2. React Flight のデシリアライズでプロトタイプチェーン汚染 → `Function` 経由で RCE。
3. まず `id` で確認（結果はヘッダ `x-action-redirect` の `/login?a=...` に返る）→ リバースシェルに差し替え。
   Node は root 実行なので返るシェルも root → `cat /root/root.txt` で**フラグゲットして侵入完了**（box1/box2 と統一）。
4. PoC は [`attacker/exploits/react2shell/`](../../attacker/exploits/react2shell/) を使う。
   手順は [`docs/handson/03-box3-react2shell.md`](../../docs/handson/03-box3-react2shell.md)。

## ⚠️ バージョンを上げないこと
`package.json` の `next` を 15.5.6 より上げる / `react-server-dom-webpack` の修正版を引く構成にすると、
脆弱性が解消して PoC が通らなくなる。教材として成立させるため **厳密固定のまま**にしている。

# box3-react2shell — React2Shell (CVE-2025-55182)

vulhub の `react/CVE-2025-55182` 環境（Next.js 15.5.6 / React Server Components）を
**このディレクトリに vendoring（コピー）** して使う。

- 出典: https://github.com/vulhub/vulhub/tree/master/react/CVE-2025-55182
- ⚠️ 実際に悪用が観測され CISA KEV 登録済み。**絶対に外部公開しない。**

## 攻撃の流れ
1. 細工した multipart POST を Server Function エンドポイントへ送る（未認証）。
2. React Flight プロトコルのデシリアライズでプロトタイプチェーン汚染 → `Function()` 経由で RCE。
3. まず `id` で確認（結果はヘッダ `x-action-redirect` に返る）→ リバースシェルに差し替え。
4. PoC は `attacker/exploits/react2shell/` を使う。

## 取り込み TODO
- [ ] vulhub の該当ディレクトリ一式をここへコピー
- [ ] ルートの `compose.yaml` に service を統合し `labnet` に接続（ブラウザ確認用に `ports: "3000:3000"`）
- [ ] PoC（`attacker/exploits/react2shell/`）と手順書 `docs/handson/03-...md` を突き合わせて再現確認

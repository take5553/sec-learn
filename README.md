# sec-learn — セキュリティ勉強会ハンズオンラボ

`docker compose` で **やられ箱 × 3** と **攻撃箱 × 1** を 1 つの Docker ネットワークに立ち上げ、
攻撃箱から各やられ箱を攻撃して体験するための教材リポジトリ。

> ⚠️ **安全上の注意（必読）**
> 本リポジトリの箱は *意図的に脆弱* に作られています（**CVE-2021-44228 / CVE-2025-55182** を含む。
> 後者は実際に悪用が観測され CISA KEV に登録済み）。
> - **インターネットに公開しない。** 隔離された手元環境でのみ起動すること。
> - 公開ポートはハンズオンに必要な最小限（box1: `8080` など）に留める。
> - 攻撃対象は本リポジトリの箱のみ。許可のない対象への攻撃は行わない。

## 扱うテーマ（3 箱）

| 箱 | テーマ | 技術要素 |
|---|---|---|
| `box1-classic-web` | 古典 Web（LAMP） | gobuster 列挙 → hydra ブルートフォース → ファイルアップロード → リバースシェル |
| `box2-log4shell`   | Log4Shell (CVE-2021-44228) | JNDI インジェクション → RCE → リバースシェル |
| `box3-react2shell` | React2Shell (CVE-2025-55182) | React Server Components のデシリアライズ（プロトタイプ汚染）→ RCE |

## 前提

- Docker / Docker Compose v2
- メモリ **8GB 以上推奨**（box2 の Java 環境が重め）
- 当日ネットに繋がない運用なら、イメージは事前に `make setup` でビルド/取得しておく

## クイックスタート

```bash
make setup     # イメージをビルド/取得（初回）
make up        # 全箱 + 攻撃箱を起動
make attack    # 攻撃箱に入る（gobuster/hydra/nc/curl/git と PoC を同梱。辞書は SecLists を clone）
make down      # 停止・片付け
```

- box1 はブラウザから `http://localhost:8080`
- 攻撃箱から各箱へは `box1-web.local` など（.local エイリアス。短い `box1-web` も可）で到達できる
- リバースシェルの戻り先は攻撃箱（例 `attacker:4444`）。先に攻撃箱で `nc -lvnp 4444` を起動してから発火する

- 辞書は SecLists を使用（攻撃箱に git 同梱）。make attack 後に: git clone --depth 1 https://github.com/danielmiessler/SecLists.git ~/SecLists （当日ネット前提）
ハンズオン手順は [`docs/handson/`](docs/handson/) を参照。

## 構成

```
sec-learn/
├── compose.yaml              # 全体統合（attacker + box1〜3 を共有ネットワーク labnet に）
├── Makefile                  # up / down / logs / attack / lint / test …
├── attacker/                 # 攻撃箱（Dockerfile + wordlists/ + exploits/）
├── boxes/
│   ├── box1-classic-web/     # 自作 LAMP（gobuster→hydra→upload→rev shell）
│   ├── box2-log4shell/       # vulhub CVE-2021-44228 を vendoring
│   └── box3-react2shell/     # vulhub CVE-2025-55182 を vendoring
└── docs/
    ├── facilitator/          # 進行役向け
    └── handson/              # 参加者向け手順書
```

## ステータス

**scaffold 済み。** 各箱の中身（box1 アプリ・vulhub の取り込み・PoC・辞書・手順書）は構築中。
各ディレクトリの `README.md` と `TODO:` を参照。

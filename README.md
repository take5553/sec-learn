# sec-learn — セキュリティ勉強会ハンズオンラボ

`docker compose` で **やられ箱 × 3** と **攻撃箱(Kali) × 1** を 1 つの Docker ネットワークに立ち上げ、
攻撃箱から各やられ箱を攻撃して体験するための教材リポジトリ。

> ⚠️ **安全上の注意（必読）**
> 本リポジトリの箱は *意図的に脆弱* に作られています（**CVE-2021-44228 / CVE-2025-55182** を含む。
> 後者は実際に悪用が観測され CISA KEV に登録済み）。
> - **インターネットに公開しない。** 隔離された手元環境でのみ起動すること。
> - 公開ポートはハンズオンに必要な最小限（box1: `8080`）に留める。
> - 攻撃対象は本リポジトリの箱のみ。許可のない対象への攻撃は行わない。

## 扱うテーマ（3 箱）

| 箱 | テーマ | 技術要素 |
|---|---|---|
| `box1-classic-web` | 古典 Web（LAMP）＋権限昇格 | gobuster → hydra → アップロード → リバースシェル(www-data) → SSH 使い回しで root |
| `box2-log4shell`   | Log4Shell (CVE-2021-44228) | JNDI インジェクション → RCE → リバースシェル |
| `box3-react2shell` | React2Shell (CVE-2025-55182) | React Server Components のデシリアライズ（プロトタイプ汚染）→ RCE |

## 前提

- Docker / Docker Compose v2
- メモリ **8GB 以上推奨**（box2 の Java 環境が重め）
- 攻撃箱は **Kali ベース**のため**初回ビルドは時間がかかる**。当日ネットに繋がないなら事前に `make setup`。

## クイックスタート

```bash
make setup     # イメージをビルド/取得（初回。Kali 攻撃箱は時間がかかる）
make up        # 全箱 + 攻撃箱を起動
make attack    # 攻撃箱に入る（kali@attacker。gobuster/hydra/nc/tmux/ps 等。box1/2 の PoC 同梱、box3 は当日取得）
make down      # 停止・片付け
```

- box1 はブラウザから `http://localhost:8080`／box2 は `http://localhost:8983`／box3 は `http://localhost:3000`
- 攻撃箱から各箱へは `box1-web.local` など（.local エイリアス。短い `box1-web` も可）で到達
- 辞書は SecLists を**必要分だけ curl**（`docs/handson/00` 参照。当日ネット前提）
- リバースシェルの戻り先は攻撃箱（`attacker:4444`）。先に `nc -lvnp 4444` を起動してから発火

ハンズオン手順は [`docs/handson/`](docs/handson/) を参照。

## 構成

```
sec-learn/
├── compose.yaml              # 共有ネットワーク labnet（<name>.local エイリアス付き）
├── Makefile                  # up / down / logs / attack / lint / test …
├── attacker/                 # 攻撃箱(Kali) Dockerfile + exploits/
├── boxes/
│   ├── box1-classic-web/     # 自作 LAMP（web→www-data→SSHでroot）
│   ├── box2-log4shell/       # vulhub CVE-2021-44228 を vendoring
│   └── box3-react2shell/     # 自作の最小 Next.js 15.5.6（意図的脆弱 / CVE-2025-55182）
└── docs/
    ├── facilitator/          # 進行役向け
    └── handson/              # 参加者向け手順書
```

## ステータス

**box1 / box2 / box3 実装済み。** box1=自作 LAMP（SSH 権限昇格まで）、box2=vulhub CVE-2021-44228 を vendoring、
box3=自作の最小 Next.js 15.5.6（CVE-2025-55182）。各 README / `docs/handson/` 参照。

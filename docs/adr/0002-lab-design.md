# 2. 勉強会ラボの構成（3 箱 + 攻撃箱）

- ステータス: 承認
- 日付: 2026-11-10

## 文脈
docker compose で「やられ箱 + 攻撃箱」を 1 ネットワークに立て、攻撃体験をしてもらう勉強会。
扱いたい要素: gobuster/hydra、Log4Shell、React2Shell、（当初案の PHP2Shell）。

## 決定
- **3 箱構成**にする。
  - box1（古典 Web / LAMP）: gobuster → hydra → ファイルアップロード → **直アクセスでリバースシェル（案A・LFI なし）**。
    初学者が gobuster/hydra に集中できるよう LFI は入れない。
  - box2: **Log4Shell (CVE-2021-44228)** を vulhub から vendoring。
  - box3: **React2Shell (CVE-2025-55182)** を vulhub から vendoring（Next.js 15.5.6 / RSC）。
- **PHP2Shell は本リポジトリでは作らない**（別の実験環境付きリポジトリを使うため）。
- box2/box3 は vulhub 環境を**リポジトリ内にコピー（vendoring）**して自己完結させる。
- 土台は**軽量ガバナンス込み**（CLAUDE.md / settings deny / gitleaks / lab-reviewer）。

## 結果
- 「古典的な手作業の kill chain（box1）→ 有名 CVE の一撃 RCE（box2=2021, box3=2025）」という
  対比のあるストーリーになる。
- 意図的に脆弱なため、外部公開しない運用を安全ルールとして全体に明記する。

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
  - box3: **React2Shell (CVE-2025-55182)**。当初は vulhub vendoring を想定したが、**自作の最小 Next.js 15.5.6**
    に変更（下記 2026-11-14 追補）。
- **PHP2Shell は本リポジトリでは作らない**（別の実験環境付きリポジトリを使うため）。
- box2 は vulhub 環境を**リポジトリ内にコピー（vendoring）**して自己完結させる（box3 は自作）。
- 土台は**軽量ガバナンス込み**（CLAUDE.md / settings deny / gitleaks / lab-reviewer）。

## 結果
- 「古典的な手作業の kill chain（box1）→ 有名 CVE の一撃 RCE（box2=2021, box3=2025）」という
  対比のあるストーリーになる。
- 意図的に脆弱なため、外部公開しない運用を安全ルールとして全体に明記する。

## 追補（2026-11-11・初回プレイテスト反映）
- 攻撃箱を Debian → **Kali ベース**に変更。既定ユーザー `kali`（プロンプト `kali@attacker`）、
  `gobuster`/`hydra` は Kali 標準リポジトリから導入。`procps`(ps/top)・`tmux` も同梱。
- 辞書は SecLists の**フル clone をやめ、必要ファイルだけ curl**（`common.txt` / `rockyou-75.txt`）。
- box1 の正解パスワードを `funfun` → **`felicidad`**（rockyou-75 の約2000番目。体感的な所要時間を調整）。
- box1 に **SSH 権限昇格シナリオ**を追加：`webadmin`（SSH パスワードログイン・全 sudo NOPASSWD）、
  `inc/auth.php` のコメントに残した“旧パスワードの使い回し”を足がかりに root 奪取。
- box1 に `python3` を同梱（侵入後の PTY 安定化のため）。

## 追補（2026-11-13・box2 実装＋プレイテスト反映）
- box2 は vulhub `log4j/CVE-2021-44228`（`vulhub/solr:8.11.0` / Log4j 2.14.1）を vendoring。
  公開は **8983 のみ**（上流の 5005/JDWP は落とす＝最小ポート）。`vulhub/solr` は amd64 配布のため
  Apple Silicon では `platform: linux/amd64` でエミュレーション実行。
- 攻撃箱の JNDI サーバは **pimps/JNDI-Exploit-Kit v1.1**（当日 curl 取得・sha256 でピン留め・`*.jar` は
  コミットしない）。攻撃箱に `default-jre-headless` を同梱（Kali の JRE で起動確認済み。フォールバックに
  kit 公式 Docker/JDK8）。
- 実機（Apple Silicon）で RCE 成立を確認。得られるシェルは **root**（このイメージの Solr は root 実行）。
  box1「段階的に root」↔ box2「有名 CVE 一撃で即 root」の対比が成立。
- プレイテストで判明した要点: ①ペイロードは **URL エンコード必須**（素のクエリだと `{}` が Jetty に
  落とされ発火しない）、②対象は **JDK 1.8.0_102（<8u191, trustURLCodebase true）** でリモートクラス型が有効、
  ③安定化は `script`（box2 に python3 なし）。

## 追補（2026-11-14・box3 を vulhub から自作に変更）
- box3 は vulhub vendoring をやめ、**自作の最小 Next.js 15.5.6 アプリ**にした。
  理由: React は読めるエンジニアが対象で、vulhub のプレビルドイメージだと中身がブラックボックスになり
  学習効果が薄い。アプリを自前にして「中身が見える」状態にする（log4j=box2 は既製のままで可）。
- ただし **CVE-2025-55182 の脆弱性は Next.js 内蔵 `react-server-dom-webpack`(19.x) のデシリアライザ側**にあるため、
  自作するのは「Server Action を 1 つ持つ、それっぽいログイン画面」の薄い外枠のみ。`next@15.5.6` を
  **厳密固定**（vulhub の `vulhub/nextjs:15.5.6` と同じ土台）することで未修正版を内蔵させ、PoC を成立させる。
  → 教材の狙い=「自分のコードが綺麗でも脆弱バージョンを使うだけで未認証 RCE」というバージョン依存リスク。
- PoC は公開実装 `surajhacx/react2shellpoc` の `exploit.py`。**当日に各自が上流 GitHub から取得**する方式にした
  （box1 の辞書・box2 の JNDI kit と同じ「必要分だけ当日取得」。リポジトリ/イメージには同梱せず、`react2shell/` には
  入手手順の README だけ置く）。「PoC は自分で取ってこれる」体験が目的。副次的に**未改変再配布を避けられる**
  （上流に LICENSE なし）。攻撃箱には実行用に `python3-requests` のみ追加。公開は **3000 のみ**（ブラウザ確認用）。
- 制約: 開発環境で Docker が使えずビルド/発火の**最終実機確認は未実施**。版の根拠（GHSA-fv66-9v8q-g76r:
  脆弱 19.0.0/19.1.0/19.1.1/19.2.0、vulhub が 15.5.6 を採用）で固めており、疎通は `make up` 後に各自確認する。

## 追補（2026-12-11・box1 の管理画面パス変更＋デコイ追加）
- box1 の管理画面を `/admin_login`＋`/admin` の 2 本立てから **`/backoffice` 1 本に統合**（未認証はログイン、
  認証済みはアップロードを同一 URL で出す）。理由: `/admin` は辞書の先頭かつ人類の第一候補で、gobuster を
  動かす前に手で当てられてしまい「列挙ツールが隠れたパスを見つける」体験が成立しないため。`backoffice` は
  `common.txt` に実在するので gobuster では見つかるが、手打ちの第一候補にはなりにくい。
- 併せて **デコイ `/blog` `/news` `/careers`**（中身のない静的ページ・いずれも `common.txt` 実在）を追加。
  gobuster の結果から当たりを取捨選択する体験を足す。資格情報・保存先・権限昇格の本筋は変更なし。

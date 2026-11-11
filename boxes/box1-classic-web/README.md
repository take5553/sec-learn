# box1-classic-web — 古典 Web（LAMP）＋ SSH 権限昇格

一見ただの 1 枚ペラだが、列挙すると管理画面とアップロード機能が見つかり、
さらにソース中のパスワード使い回しで SSH 権限昇格まで繋がる構成。

## 攻撃チェーン（案A・LFI なし）
1. `gobuster` でルート列挙 → 普通の企業サイトの裏に `/admin_login` 発見（SecLists `common.txt`）。
2. `hydra` で `/admin_login/` をブルートフォース（`admin:felicidad`。rockyou-75 の約2000番目）。
3. ログイン後のアップロード機能（`/admin/`）。**保存先は画面に出さない。**
4. `/admin/` 配下を `gobuster` 再実行 → `/admin/uploads/`（`Options +Indexes`・未認証閲覧可・PHP 実行可）を特定。
5. `php-reverse-shell.php` を上げ、ブラウザで直接アクセス → **www-data** リバースシェル。
6. `python3` でシェル安定化（PTY 化）。
7. `ls /home` で `webadmin` を発見、`inc/auth.php` のコメントに**旧パスワードの使い回し**。
8. その値で `ssh webadmin@box1-web.local` → `webadmin` は**全 sudo(NOPASSWD)** → root。
9. `cat /root/root.txt` で**フラグ回収**（CTF 定番。固定ハッシュ値）。


## 構成
- `src/index.php` — トップ（それっぽい企業サイト。admin への導線は出さない）
- `src/admin_login/index.php` — ログイン（hydra 対象、失敗時 `Invalid credentials`）
- `src/admin/index.php` — ダッシュボード＋アップロード（認証必須）
- `src/admin/upload.php` — アップロード処理（**未検証・元ファイル名保存**）
- `src/admin/uploads/` — 保存先（**未認証閲覧可・一覧露出・PHP 実行可**）
- `src/inc/auth.php` — 認証と弱資格情報。**旧パスワードのコメント**が SSH 足がかり
- `src/assets/style.css` — 共有スタイル（それっぽい見た目用）
- `apache-lab.conf` — uploads の `Options +Indexes`
- `lab-entrypoint.sh` — sshd 起動 → apache 前面起動

## 意図的な脆弱性（教材ポイント）
- 弱資格情報（ブルートフォース） / 無制限アップロード / uploads での PHP 実行＋一覧露出
- **ソースへの機密ハードコード（旧パスワード）と使い回し** → SSH + 全 sudo で権限昇格

## 侵入後に入っているもの
- `python3`（PTY 安定化） / `procps`（ps,top） / `openssh-server` / `sudo`
- ユーザー `webadmin`（SSH パスワードログイン可・`ALL=(ALL) NOPASSWD:ALL`）

## 残 TODO
- [ ] `make up` 後に 1〜8 を手元ホストで通し確認

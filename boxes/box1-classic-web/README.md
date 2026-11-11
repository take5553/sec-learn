# box1-classic-web — 古典 Web（LAMP）＋ SSH 権限昇格

一見ただの 1 枚ペラだが、列挙すると管理画面とアップロード機能が見つかり、
さらにソース中のパスワード使い回しで SSH 権限昇格まで繋がる構成。

## 攻撃チェーン（案A・LFI なし）
1. `gobuster` でルート列挙 → `/admin_login` 発見（SecLists `common.txt` に実在）。
2. `hydra` で `/admin_login/` をブルートフォース（`admin:felicidad`。rockyou-75 の約2000番目）。
3. ログイン後のアップロード機能（`/admin/`）。
4. `/admin/uploads/`（`Options +Indexes`・未認証閲覧可・PHP 実行可）。
5. `php-reverse-shell.php` を上げ、ブラウザで直接アクセス → **www-data** リバースシェル。
6. `python3` でシェル安定化（PTY 化）。
7. `ls /home` で `webadmin` を発見、`inc/auth.php` のコメントに**旧パスワードの使い回し**。
8. その値で `ssh webadmin@box1-web.local` → `webadmin` は**全 sudo(NOPASSWD)** → **制圧完了**。

詳細手順は `docs/handson/01-box1-gobuster-hydra-upload.md`。辞書は必要分を curl で取得。

## 構成
- `src/index.php` — トップ（1 枚ペラ）
- `src/admin_login/index.php` — ログイン（hydra 対象、失敗時 `Invalid credentials`）
- `src/admin/index.php` — ダッシュボード＋アップロード（認証必須）
- `src/admin/upload.php` — アップロード処理（**未検証・元ファイル名保存**）
- `src/admin/uploads/` — 保存先（**未認証閲覧可・一覧露出・PHP 実行可**）
- `src/inc/auth.php` — 認証と弱資格情報。**旧パスワードのコメント**が SSH 足がかり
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

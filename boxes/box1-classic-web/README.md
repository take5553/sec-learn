# box1-classic-web — 古典 Web（LAMP）

一見ただの 1 枚ペラの Web サーバだが、列挙すると管理画面とアップロード機能が見つかる構成。

## 攻撃チェーン（案A・LFI なし）
1. `gobuster` でルートを列挙 → `/admin_login` を発見（SecLists `common.txt` に実在）。
2. `hydra` で `/admin_login/` をブルートフォース（`admin:funfun`。`funfun` は SecLists rockyou-50 に実在）。
3. ログイン後のアップロード機能（`/admin/`）を発見。
4. `/admin/` 配下を再度 `gobuster`、またはダッシュボードのリンクから `/admin/uploads/`
   （`Options +Indexes` で一覧が見える・未認証で閲覧可）。
5. リバースシェルの `php-reverse-shell.php` をアップロード。
6. ブラウザで `http://localhost:8080/admin/uploads/php-reverse-shell.php` に直接アクセス → 実行され、
   攻撃箱（`attacker:4444`）へ **www-data** のリバースシェル。

詳細手順は `docs/handson/01-box1-gobuster-hydra-upload.md`。辞書は **SecLists**（攻撃箱で clone）を使う。

## 構成
- `src/index.php` — トップ（1 枚ペラ）
- `src/admin_login/index.php` — ログイン（hydra 対象、失敗時 `Invalid credentials`）
- `src/admin/index.php` — ダッシュボード＋アップロードフォーム（認証必須）
- `src/admin/upload.php` — アップロード処理（**未検証・元ファイル名保存**）
- `src/admin/uploads/` — 保存先（**未認証で閲覧可・一覧露出・PHP 実行可**）
- `src/inc/auth.php` — 認証と**意図的な弱資格情報**（gitleaks は `.gitleaks.toml` で除外）
- `apache-lab.conf` — uploads の `Options +Indexes`

## 既知の意図的脆弱性（教材ポイント）
- 弱い資格情報（SecLists でブルートフォース可能）
- 無制限ファイルアップロード（拡張子/内容の検証なし）
- アップロード先での PHP 実行 ＆ ディレクトリ一覧露出

## 残 TODO
- [ ] `make up` 後に手順どおり再現するか手元ホストで通し確認

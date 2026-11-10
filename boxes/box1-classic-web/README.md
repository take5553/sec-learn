# box1-classic-web — 古典 Web（LAMP）

一見ただの 1 枚ペラの Web サーバだが、列挙すると管理画面とアップロード機能が見つかる構成。

## 攻撃チェーン（案A・LFI なし）
1. `gobuster` でルートを列挙 → `/admin-login` を発見。
2. `hydra` で `/admin-login` をブルートフォース（辞書に当たるパスワードを同梱しておく）。
3. ログイン後のアップロード機能を発見。
4. `/admin` 配下を再度 `gobuster` → `/admin/uploads`（`Options +Indexes` で一覧が見える）。
5. リバースシェルの `shell.php` をアップロード。
6. ブラウザで `http://localhost:8080/admin/uploads/shell.php` に直接アクセス → 実行され、
   攻撃箱（`attacker:4444`）へリバースシェル。

## 実装 TODO
- [ ] トップ / `/admin-login` / アップロード / `/admin/uploads` を `src/` に実装
- [ ] 弱い資格情報の seed（辞書 `attacker/wordlists/passwords.txt` と整合）
- [ ] uploads ディレクトリで PHP が実行される設定（案A）
- [ ] `.gitleaksignore` に意図的な弱い資格情報を明示
- [ ] 手順書 `docs/handson/01-box1-...md` と突き合わせて再現確認

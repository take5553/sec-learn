# 03. box3 — React2Shell (CVE-2025-55182)

TODO（vendoring / PoC 後に具体コマンドを埋める）:
1. 攻撃箱で `nc -lvnp 4444`
2. PoC で `id` 実行 → RCE 確認（結果はヘッダ `x-action-redirect`）
3. 実行コマンドをリバースシェルに差し替え → シェル取得（root）

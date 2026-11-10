# wordlists

本ラボは **SecLists** を使う。攻撃箱には `git` が入っているので、当日その場で clone する
（SecLists 自体を紹介できるのもねらい）。**当日ネットがある前提。**

```bash
# 攻撃箱の中で（make attack のあと。初回のみ）
git clone --depth 1 https://github.com/danielmiessler/SecLists.git ~/SecLists
```

よく使うファイル:
- ディレクトリ列挙 (gobuster): `~/SecLists/Discovery/Web-Content/common.txt`
  - box1 のログインパス `admin_login` はこの `common.txt` に実在する。
- パスワード (hydra): rockyou 系。box1 の正解 `funfun` は **rockyou-50** に実在する。
  - 置き場所の確認: `find ~/SecLists -iname 'rockyou-50*.txt'`
  - フル rockyou を使う場合は `.tar.gz` を `tar xf` で展開してから。

> オフライン運用にするなら、事前に clone してボリュームマウントする構成に切り替える。

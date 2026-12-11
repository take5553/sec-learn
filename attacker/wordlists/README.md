# wordlists（SecLists を必要分だけ curl）

SecLists のフル clone は重いので、**必要なファイルだけ curl** で取得する（当日ネット前提）。
攻撃箱の中で:

```bash
mkdir -p ~/wl
# ディレクトリ列挙(gobuster)用
curl -fsSL -o ~/wl/common.txt \
  https://raw.githubusercontent.com/danielmiessler/SecLists/master/Discovery/Web-Content/common.txt
# パスワード(hydra)用: rockyou-75（tar.gz でない中で最大）
curl -fsSL -o ~/wl/rockyou-75.txt \
  https://raw.githubusercontent.com/danielmiessler/SecLists/master/Passwords/Leaked-Databases/rockyou-75.txt
```

- box1 の管理画面パス `backoffice` とデコイ `blog` / `news` / `careers` は `common.txt` に実在（gobuster で全部出る）。
- box1 の正解 `felicidad` は `rockyou-75.txt` の約2000番目に実在（当たるまで少し時間がかかり“攻撃してる感”が出る）。

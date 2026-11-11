# 00. セットアップ

```bash
make setup   # 初回：イメージをビルド/取得（攻撃箱は Kali ベースなので初回は時間がかかる）
make up      # 起動
make ps      # 稼働確認
make attack  # 攻撃箱に入る（kali@attacker）
```

## 辞書の取得（攻撃箱の中・必要分だけ curl）
SecLists のフル clone は重いので、使うファイルだけ curl する（当日ネット前提）。
```bash
mkdir -p ~/wl
curl -fsSL -o ~/wl/common.txt \
  https://raw.githubusercontent.com/danielmiessler/SecLists/master/Discovery/Web-Content/common.txt
curl -fsSL -o ~/wl/rockyou-75.txt \
  https://raw.githubusercontent.com/danielmiessler/SecLists/master/Passwords/Leaked-Databases/rockyou-75.txt
```

## メモ
- box1: ブラウザで `http://localhost:8080`
- 攻撃箱から各箱へは `box1-web.local` 等（.local エイリアス。短い `box1-web` も可）で到達
- リバースシェルは先に攻撃箱で `nc -lvnp 4444` を起動してから発火

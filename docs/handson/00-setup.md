# 00. セットアップ

```bash
make setup   # 初回：イメージをビルド/取得
make up      # 起動
make ps      # 稼働確認
make attack  # 攻撃箱に入る
```

## SecLists の取得（攻撃箱の中・初回のみ）
本ラボの gobuster / hydra は SecLists を使う。攻撃箱に `git` が入っているのでその場で clone する。
```bash
git clone --depth 1 https://github.com/danielmiessler/SecLists.git ~/SecLists
```

## メモ
- box1: ブラウザで `http://localhost:8080`
- 攻撃箱から各箱へは `box1-web.local` 等（.local エイリアス。短い `box1-web` も可）で到達
- リバースシェルは先に攻撃箱で `nc -lvnp 4444` を起動してから発火

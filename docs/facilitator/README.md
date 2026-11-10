# 進行役（facilitator）向け

## 事前準備（当日ネットに繋がない前提）
- [ ] `make setup` で全イメージをビルド/取得しておく（box2 の Java 環境は重いので特に）
- [ ] box2 の悪性 LDAP/HTTP サーバを事前ビルドしておく（当日の詰まりどころ）
- [ ] 参加者 PC 要件の周知（Docker + メモリ 8GB 以上推奨）
- [ ] リポジトリ配布方法（clone / zip）

## タイムテーブル案
- 導入（安全ルール・環境起動） … TODO
- box1（gobuster/hydra/upload）… 厚め
- box2（Log4Shell）… 触って実感
- box3（React2Shell）… 触って実感

## トラブルシュート
- TODO: ポート競合 / イメージ取得失敗 / リバースシェルが返らない 等

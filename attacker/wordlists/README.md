# wordlists

攻撃箱に同梱する最小辞書置き場。**当日ネットに繋がなくても成立する**よう、ここに同梱する。

- `dirs-common.txt` — gobuster のディレクトリ列挙用（`/admin-login`, `/admin`, `/uploads` などに
  **確実にヒットする**エントリを含める。dirb/SecLists の common.txt から必要分を抜粋でよい）。
- `passwords.txt` — hydra のブルートフォース用（**box1 の弱いパスワードを必ず含める**こと。
  含まれていないと体験にならない）。

TODO:
- [ ] `dirs-common.txt` を用意（box1 の実在パスをカバー）
- [ ] `passwords.txt` を用意（box1 の seed パスワードを含める）
- [ ] ライセンス表記（SecLists 由来の抜粋を使う場合は出典を明記）

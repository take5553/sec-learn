# wordlists

攻撃箱に同梱する最小辞書。当日ネットに繋がなくても成立するよう同梱する。

- `dirs-common.txt` — gobuster のディレクトリ列挙用。`admin-login` / `admin` / `uploads` など
  box1 の実在パスを**確実にヒット**するよう含めてある（＋デコイ）。
- `passwords.txt` — hydra 用。box1 の正解 `summer2024` を含む（これが無いと体験にならない）。
- `usernames.txt` — 参考。box1 は `-l admin` 単体でよい。

> box1 以外（box2/box3）向けに追加が要れば随時足す。SecLists 由来を抜粋する場合は出典を明記。

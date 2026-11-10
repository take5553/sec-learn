# sec-learn

> このファイルには常時注意すべきルールだけを置く。特定作業の手順は `docs/` 側に分け、末尾の索引から辿る。

セキュリティ勉強会のハンズオン教材。`docker compose` でやられ箱 3 + 攻撃箱 1 を 1 ネットワークに立て、
攻撃体験をしてもらうための **教育用ラボ**。中身は *意図的に脆弱*。

## 最重要の安全ルール
- 箱は意図的に脆弱（CVE-2021-44228 / CVE-2025-55182 を含む）。**インターネットに公開するコード・設定を書かない。**
- 公開ポートはハンズオンに必要な最小限に留める（不要な `ports:` を足さない）。
- 攻撃用ペイロード/PoC は本リポジトリの箱に対してのみ動く前提で書く。

## 開発体制（マルチエージェント）

| 役割 | 担当 |
| --- | --- |
| リーダー（統括） | Takeshi（人間） |
| 実装（docker / box1 アプリ / 手順書） | AI |
| レビュー | PR 前に `/code-review` ＋ `lab-reviewer` サブエージェント |
| ドキュメント | AI |

## サブエージェント委譲の基本方針
- 教材リポジトリのため常時フル委譲はしないが、compose / Dockerfile / 攻撃手順を変更したら
  **PR 前に独立レビューを必ず通す**（`/code-review` と `.claude/agents/lab-reviewer.md`）。
- 実装 AI のセルフレビューだけで済ませない。

## 開発フロー（Git 運用）
- 変更は worktree かブランチを切ってから。コミット/PR は AI が作成し、PR 前に
  ①セルフレビュー ②`/code-review`（または `lab-reviewer`）の 2 段を通す。
- 通常マージ（squash しない）／`--no-verify` 禁止／CI グリーンをマージ条件。

## 開発コマンド
- setup: `make setup` ／ 起動: `make up` ／ 攻撃箱: `make attack`
- lint: `make lint`（compose/Dockerfile 検証）／ test: `make test`（compose 配線の検証）

## ツール操作の節制（AI 向け）
- 1 情報に 1 ツール呼び出し。同種コマンドを連投しない。`cd <path> && git` ではなく `git -C <path>` を使う。

## 特定作業時の参照ドキュメント
| 作業 | 参照先 |
| --- | --- |
| ラボ設計の背景・決定事項 | `docs/adr/0002-lab-design.md` |
| 進行役の事前準備 | `docs/facilitator/` |
| 各箱のハンズオン手順 | `docs/handson/` |

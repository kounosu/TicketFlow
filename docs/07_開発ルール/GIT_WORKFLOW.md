# TicketFlow Git運用規約

版 1.0 / 2026-12-10

## 1. 運用方針

GitHubはprivateを推奨。単独開発でもチケット・ブランチ・PR・レビュー・マージの流れを実践する。GitHubへの公開、リポジトリ作成、push・PR・マージは本人が実施。AIは差分のレビューとコマンド案内まで。mainは安定した進捗を保持し、直接業務修正しない。長期developブランチは不要。

| 用途 | ブランチ名例 |
|---|---|
| Phase0 | chore/PRE-01-bootstrap, chore/PRE-02-static-ui |
| 基盤 | chore/PRE-03-auth-schema |
| 機能 | feature/DEV-AUTH-001-login |
| バグ | fix/DEF-001-ticket-conflict |
| 設計改訂 | docs/DEV-TKT-007-status-spec |

PRE-01/02はCodexの許可範囲、PRE-03以降は本人の学習範囲。1チケット1ブランチを原則とする。大きい機能の分割は親チケットを追跡し、仕様・テストの完了条件は維持。

## 2. 初回準備（WSL）

```bash
cd ~/workspace/TicketFlow
pwd
ls -la
git status
```

Git未初期化と確認できた場合だけ:

```bash
git init -b main
git config --local user.name "YOUR_NAME"
git config --local user.email "YOUR_EMAIL_OR_GITHUB_NOREPLY"
git status --short
```

まず設計資料・AGENTS.md・README・規約をベースラインとしてコミットする。同梱の `.gitignore` を先に確認し、`.env*`（`.env.example`等のダミー例は例外）、vendor、node_modules、public/hot、public/build、ログ・添付・DBダンプ、Excelの一時ファイル（`~$`）を除外する。設計Excelとロックファイルはコミット対象。

```bash
git add AGENTS.md README.md docs .gitignore
git diff --cached --stat
git diff --cached --check
git commit -m "docs: TicketFlow 設計資料と開発規約を追加"
```

GitHubで空のprivateリポジトリを作成（README等を追加しない）。以下URLは自分のものに置換。既存remoteがあれば上書きしない。

```bash
git remote -v
git remote add origin git@github.com:YOUR_ACCOUNT/TicketFlow.git
git push -u origin main
```

SSH鍵・トークンをリポジトリに保存しない。初回構築前に `git switch -c chore/PRE-01-bootstrap`。PRE-02はPRE-01マージ後のmainから別ブランチにする。両作業をまとめて許可した場合は `chore/PRE-01-02-bootstrap` で1PRでもよい（完了判定は2件別々）。

## 3. チケットの実装サイクル

```bash
git status --short
git switch main
git pull --ff-only origin main
git switch -c feature/DEV-AUTH-001-login
# 本人が実装・テスト
git diff
git status --short
git add <変更したファイル>
git diff --cached --check
git diff --cached
git commit -m "feat(auth): DEV-AUTH-001 ログイン機能を追加"
git push -u origin feature/DEV-AUTH-001-login
```

`<変更したファイル>` は実際のパスに置換し、そのまま実行しない。未コミット変更がある場合はブランチ切替前に整理する。remote未設定時はpull/pushを省く。PRでmainをbaseに、実装内容・テスト・影響範囲を記述する。レビューはAIで代替可能だが、人間の確認・承認を行ったうえで本人がマージする。GitHubでSquash mergeを推奨（1チケット1履歴）。その後:

```bash
git switch main
git pull --ff-only origin main
# squash mergeでは -d が拒否されることがある。PRとmainの差分を確認し、不要と確認した場合だけ削除する。
git branch -d feature/DEV-AUTH-001-login
```

無理に強制削除しない。コンフリクトは内容を理解して本人が解消。共有ブランチを履歴改変しない。誤マージは原則revertのPRで戻す。

## 4. コミット規則

`type(scope): ID 日本語の要約`。typeは feat/fix/refactor/test/docs/chore/style/perf。例 `test(ticket): DEV-TKT-004 競合時の更新拒否を検証`。変更理由を本文に記載できる。意味のある小さな単位、仕様とテストの追跡可能性を優先。無関係なファイル・一括フォーマットを混ぜない。

## 5. PR記載テンプレート（本人が入力）

```markdown
## 対象チケット
- DEV-... / 機能ID / Phase
## 参照設計
- SCR-... / E... / A... / T... / TX-... / テストID
## 変更概要・理由
## 変更したファイル・影響範囲
## 試験結果
- 実行コマンド・環境・PASS/FAIL/BLOCKED・証跡（秘密除去）
## レビューと修正
## 未実施・残課題・設計差分
```

## 6. 完了条件

- 要件・詳細・API・DBとの整合、該当試験PASS、回帰確認、Pint/本人テストの結果を記録。
- レビュー指摘S1/S2は未解消のまま完了にしない。S3/S4も未対応なら理由と承認を記録（必須試験を免除しない）。
- PRマージ後、ExcelのDEV進捗・レビュー・テスト結果・障害ID・PR参照を本人が更新する。Phaseゲートは全該当試験PASS、最終は全226ケース＋91イベント等の確認。
- Excel原本の改訂はファイル・版・改訂履歴を更新し、承認した変更のみ別コミット。Excelのバイナリ競合は手動照合し、同時編集を避ける。

## 7. 禁止・注意

`git reset --hard`、`git clean -fd`、`git push --force`、秘密のコミットは原則禁止。秘密をコミットしたらpushしない。既に共有した場合は資格情報の無効化・再発行を優先し、履歴処理は別途確認。AIはユーザーの変更を勝手にstash/dropしない。

公式資料: https://git-scm.com/docs / https://docs.github.com/en/pull-requests

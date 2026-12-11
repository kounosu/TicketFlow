# TicketFlow

Laravel × Vanilla JavaScript — 問い合わせ・チケット管理システム（学習用）

社内の問い合わせ・障害・作業依頼を一元管理する模擬業務システム。3ロール（一般ユーザー、対応担当者、管理者）、50機能、18画面を段階的に開発する。実装者自身がバックエンド・JavaScript・テストを実装することが目的。現在は設計・開発準備段階で、業務実装は0/50。

## まず読むもの

1. `AGENTS.md` — AIの作業許可・禁止範囲。Codex起動前に確認。
2. `docs/07_開発ルール/SETUP.md` — Windows/WSL2/Dockerの準備と検収。
3. `docs/07_開発ルール/CODEX_PROMPT.md` — PRE-01/02の初期構築依頼。
4. `docs/07_開発ルール/CODING_STANDARDS.md` / `GIT_WORKFLOW.md` — 本人実装時の規約。
5. `docs/05_テスト/` の開発チケット・テストケース。基盤準備とPhaseゲートを順番に確認。

## 現在の構成

PRE-01でPHP-FPM/Laravel、Nginx、MySQL LTS、Node/Vite、Mailpitの5サービスを構築済み。Dockerイメージは完全なバージョンタグとdigestで固定している。実測値と根拠は `docs/07_開発ルール/VERSIONS.md` を参照。

```text
TicketFlow/
├── .env.example                      # 秘密を含まない設定例
├── .gitignore                        # 秘密・生成物の除外
├── AGENTS.md                         # AI運用ルール
├── README.md                         # 本書
├── docs/
│   ├── 01_要件定義/                  # 1冊
│   ├── 02_基本設計/                  # 2冊（基本・画面）
│   ├── 03_DB設計/                    # 1冊
│   ├── 04_詳細設計/                  # 1冊
│   ├── 05_テスト/                    # 1冊（開発チケット含む）
│   └── 07_開発ルール/                # 規約、手順、Codexプロンプト
├── compose.yaml                      # 5サービスの定義
├── docker/{php,nginx,mysql}/         # コンテナ設定
├── app/                              # Laravel標準、本人が業務実装
├── database/                         # 標準Migration、本人が追加
├── resources/{views,css,js}/         # Laravel標準＋空のViteエントリ
├── routes/                           # Laravel標準ルートのみ
└── tests/                            # 標準、本人が追加
```

## 設計資料（Excelが正）

| ファイル（docs配下） | 主な参照シート |
|---|---|
| 01_要件定義/TicketFlow_要件定義書_v1.0.xlsx | 機能要件、権限、状態・業務ルール、非機能、AI・開発ルール |
| 02_基本設計/TicketFlow_基本設計書_v0.1.xlsx | システム構成、技術・バージョン、通信・ルート設計、決定・保留事項 |
| 02_基本設計/TicketFlow_画面設計書_v1.0.xlsx | 00_画面一覧、01_共通仕様、SCR-001〜018、04_設計補足 |
| 03_DB設計/TicketFlow_DB設計書・テーブル定義書・ER図_v1.0.xlsx | ER図、T01〜18、08_処理・排他、07_作成順序 |
| 04_詳細設計/TicketFlow_詳細設計書・API仕様書_v1.0.xlsx | 01_機能索引、02_API一覧、要求/応答、F_*、11_設計判断 |
| 05_テスト/TicketFlow_テスト仕様書・開発チケット一覧_v1.0.xlsx | 01_テストケース、02_開発チケット、07_準備・Phaseゲート、10_整合性・判断 |

原本は上書きしていない。矛盾時は承認済み後続設計による具体化を優先し、要件の無断変更はしない。特に履歴はPhase3、監査はPhase5、添付はPhase4、通知はPhase6。DB設計のPhase1履歴・監査案は採用しない。一括重複IDは422。削除・復元のlock_version、ユーザー編集のupdated_at/edit_snapshotを画面にも反映。未確定事項は対象機能着手前に確認する。

## 開発環境の初期構築

前提はDocker EngineとDocker Compose plugin。リポジトリはWSL2/Ubuntu側へ配置する。以下はPRE-01で実際に確認した手順で、MigrationとSeederは実行しない。

```bash
cd /home/kouno/workspace2/TicketFlow
cp .env.example .env
```

`.env`の`HOST_UID`と`HOST_GID`を`id -u`、`id -g`の結果に合わせ、`DB_PASSWORD`と`MYSQL_ROOT_PASSWORD`をローカル専用値へ変更する。`.env`とAPP_KEYはGitへ追加しない。一度MySQLを初期化した後にパスワードだけを変更しても既存volumeへは反映されない。

通常は次のコマンドでPHPイメージを構築する。

```bash
docker compose build app
```

確認環境ではDocker buildx pluginが未導入だったため、既存Dockerのlegacy builderを使って次のコマンドを実行した。buildxが利用できる環境ではこの指定は不要。

```bash
DOCKER_BUILDKIT=0 docker compose build app
```

依存関係はホストUID/GIDで生成する。`vendor`と`node_modules`は名前付きvolumeではなく、Git除外されたホストディレクトリである。

```bash
docker compose run --rm --no-deps --user "$(id -u):$(id -g)" app \
  composer install --no-interaction --prefer-dist
docker compose run --rm --no-deps node npm ci --ignore-scripts
docker compose run --rm --no-deps node npm run build
docker compose run --rm --no-deps --user "$(id -u):$(id -g)" app \
  php artisan key:generate --force
docker compose pull web db node mail
docker compose up -d --no-build
docker compose ps
```

`composer.json`から自動Migrationを含む`setup`と`post-create-project-cmd`を除外している。それでも、初期構築では`composer setup`やLaravel標準のセットアップコマンドを使わず、上記を個別に実行する。

### 確認用URL

| URL | 用途 |
|---|---|
| http://localhost:8080/ | Laravel標準画面 |
| http://localhost:8080/up | Laravelヘルスチェック |
| http://localhost:8080/preview/SCR-001 | 静的プレビュー（ログイン） |
| http://localhost:8080/preview/SCR-018 | 静的プレビュー（エラー画面） |
| http://localhost:8025/ | Mailpit UI |
| http://localhost:5173/@vite/client | Vite/HMRクライアント確認 |

PRE-02の全18画面は`/preview/SCR-001`〜`/preview/SCR-018`で確認できる。`APP_ENV=local`かつ`PREVIEW_ENABLED=true`の場合だけ登録される静的な`Route::view`であり、通常の`/login`、`/tickets`等は未実装。フォーム送信、JavaScriptイベント、認証、認可、DB処理は実装していない。MySQLにはLaravel標準Migrationを含めて一切適用しておらず、PRE-01確認時のテーブル数は0。

### 日常操作

```bash
cd /home/kouno/workspace2/TicketFlow
docker compose up -d --no-build
docker compose ps
docker compose logs --tail=100 web app db node mail
docker compose stop
```

`docker compose down -v`はMySQLの名前付きvolumeを削除するため実行しない。依存関係をロックどおりに再作成する場合は次を使う。

```bash
docker compose run --rm --no-deps --user "$(id -u):$(id -g)" app \
  composer install --no-interaction --prefer-dist
docker compose run --rm --no-deps node npm ci --ignore-scripts
docker compose run --rm --no-deps node npm run build
```

### 動作確認コマンド

```bash
docker compose config --quiet
curl -fsS http://127.0.0.1:8080/up
curl -fsS http://127.0.0.1:8025/
curl -fsS http://127.0.0.1:5173/@vite/client
docker compose exec --user "$(id -u):$(id -g)" app composer check-platform-reqs
docker compose exec --user "$(id -u):$(id -g)" app php artisan db:show
docker compose exec node npm ls --depth=0
```

`composer diagnose`は自己更新署名用の公開鍵が未登録という警告を返す。Composer 2.11.4自体はDockerビルド時に公式SHA-256で検証して固定しており、コンテナ内で`composer self-update`は行わない。

## ロードマップ

| Phase | 対象 | 機能数 |
|---|---|---:|
| 0 | PRE-01/02 Docker/Laravel/静的画面 | 0 |
| 1 | PRE-03/04、認証・基本CRUD | 7 |
| 2 | 検索・非同期処理 | 7 |
| 3 | PRE-05、業務ルール・履歴 | 8 |
| 4 | PRE-06、コメント・添付 | 7 |
| 5 | PRE-08、集計・管理・監査 | 15 |
| 6 | PRE-07、通知・定期処理 | 5 |
| 7 | PRE-09、品質改善・カンバン | 1 |
| 合計 | | 50 |

最初の機能はDEV-AUTH-001。PRE-03/04の必要基盤を本人が作成したうえで、DEV-IDを確認→ブランチ→調査→本人実装→試験→レビュー→PR→本人がExcel更新。テスト226件、画面イベント91件、HTTP45＋内部3契約、TX14種類。AIが合格結果を捏造しない。機能完了はPhaseゲートに従う。

## AIサポート

公式ドキュメント → ヒント → 類似例 → 本人の明示希望で完成コード＋解説。コードレビューは読み取りのみ。完成コードを説明することと、リポジトリに直接適用することは別の許可。詳細はAGENTS.md。

## 取り扱い

ローカル学習専用。実顧客・個人情報・秘密を登録しない。GitHubはprivate推奨。.env、APP_KEY、DBパスワード、ログ、DBダンプ、添付をコミットしない。公開・本番運用の安全要件は別途設計する。

### 初期構築実績

2026-12-11にPRE-01を構築。Compose構文、全5サービスのhealthy、Laravel `/`・`/up`、MySQL接続・再起動後のvolume保持、Vite build/HMR、Mailpit UI・内部SMTP、Composer platform requirements、ホスト/コンテナ双方の書込権限を確認した。PRE-01時点ではMigration、Seeder、業務処理、業務試験、PRE-02の静的画面は未実施。

2026-12-11にPRE-02を構築。設計書の全18画面、共通レイアウト、素のCSS、ダミーデータ、ローカル限定の静的プレビューを追加した。全18URLのHTTP 200、Vite build、設計DOMキー、重複ID、実送信不可、非local／無効設定時のルート未登録を確認した。ブラウザ目視とコンソール確認は本人が実施する。

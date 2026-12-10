# TicketFlow 環境構築手順書

版 1.0 / 2026-12-10 / 対象: Windows + WSL2 Ubuntu + Docker Desktop

本書は構築仕様と構築後の操作手順。現時点の配布物にはLaravel、Compose、Dockerfile、HTML/CSSの実体はない。CodexがBOOTSTRAPで作成・検証し、差異をREADMEに記録する。本人が業務Migrationを実行するまではDBは空でよい。

## 1. 構成・ポート

| サービス | 役割 | ホスト公開 |
|---|---|---|
| web | Nginx、document rootはLaravel publicのみ、app:9000へFastCGI | 127.0.0.1:8080 → 80 |
| app | PHP-FPM、Laravel、Composer、必要PHP拡張 | なし |
| db | MySQL LTS、InnoDB、utf8mb4、UTC、名前付きvolume | なし（内部3306） |
| node | Node.js LTS、Vite、node_modules名前付きvolume | 127.0.0.1:5173 → 5173 |
| mail | Mailpit、内部SMTP 1025 | 127.0.0.1:8025 → 8025 |
| worker / scheduler | 同一appイメージを利用する将来のPhase6サービス | なし、Phase0では起動・実装しない |

ソースはWSL Linux側の `~/workspace/TicketFlow`。app/web/nodeは同じソースを参照し、webは必要に応じread-only。MySQL永続データと非公開添付領域は分離した名前付きvolume（後者の業務利用はPhase4）。vendor・node_modulesのマウント方式は整合させ、ホストにPHP/Node/MySQLをインストールする必要がない構成。開発者UID/GIDとPHP-FPMの書込権限を検証し、chmod 777を使わない。

## 2. 版選定・記録（Codex構築時）

| 技術 | 方針・確認先 |
|---|---|
| Laravel / PHP | 13.x / 8.5.xを暫定候補。13系公式対応範囲・セキュリティサポートと最新安定パッチを確認: https://laravel.com/docs/13.x/releases , https://www.php.net/supported-versions.php |
| MySQL | 構築時の最新LTS安定パッチ、実在するイメージ: https://dev.mysql.com/doc/ , https://hub.docker.com/_/mysql |
| Node.js | 最新LTS安定パッチ: https://nodejs.org/en/about/previous-releases |
| Vite / laravel-vite-plugin | Node/Laravelと互換性のある最新安定版: https://vite.dev/guide/ , https://laravel.com/docs/13.x/vite |
| Composer | 最新安定版: https://getcomposer.org/download/ |
| Nginx | 最新安定版: https://nginx.org/en/download.html |
| Mailpit | 最新安定版: https://mailpit.axllent.org/ |
| Docker Desktop / Compose | 最新安定版とローカル実測版: https://docs.docker.com/desktop/ , https://docs.docker.com/compose/ |

正確な版・公式URL・確認日・互換根拠・実行結果を `docs/07_開発ルール/VERSIONS.md` に記録する。Dockerイメージは実在する具体的なタグを固定し、可能ならdigestも記録。composer.lock / package-lock.jsonをコミット。`latest`、未検証の版番号、RC/nightlyを採用しない。依存解決不能・公式情報を確認できない場合は作業を止めて報告。majorの変更、LTS方針からの逸脱は本人承認。Docker Desktop自体を無断アップグレードしない。

## 3. Windows側準備

PowerShellで確認:

```powershell
wsl --status
wsl -l -v
```

Ubuntuが未導入の場合のみ `wsl --install -d Ubuntu`（管理者権限、必要に応じ再起動）。既存Ubuntuを消さない。Docker Desktopを公式サイトから導入/起動し、WSL2 engineを有効化、Settings > Resources > WSL Integrationで利用するUbuntuを有効にする。設定名称は版により変わる。WSL内に別Docker daemonを重複導入しない。VS CodeとWSL拡張、Codexを利用できるエディタ/CLIを用意。既存のインストール済みツールは再導入不要。

Ubuntuのターミナル:

```bash
docker version
docker compose version
git --version
pwd
```

Docker接続が失敗するならDesktop起動・WSL Integration・現在のDocker contextを確認する。ソケットの権限を緩めない。

## 4. 設計資料を配置してCodexに依頼

Windowsで `TicketFlow_開発準備パッケージ_v1.0.zip` をダウンロード。Ubuntuで次を実行（Windowsのユーザー名や保存先に合わせる必要はなく、エクスプローラからコピーできる）。

```bash
mkdir -p ~/workspace
cd ~/workspace
explorer.exe .
```

ZIPを展開し、展開された `TicketFlow` フォルダを表示されたWSL側workspaceへコピー。既存同名フォルダがある場合は上書きせず、別名で展開して差分を確認。

```bash
cd ~/workspace/TicketFlow
ls -la
find docs -name '*.xlsx' -type f
code .
```

`AGENTS.md`、`README.md`、6冊のExcel、規約4冊を確認。VS CodeでWSL接続表示を確認し、Codexをリポジトリルートで開始。Gitは `GIT_WORKFLOW.md` を参照。同梱の `.gitignore` を確認して設計ベースラインをコミット。Codexへ `CODEX_PROMPT.md` の全文を渡す。ファイル編集に進む前に、構築計画・候補バージョン・許可範囲を本人が確認する。

### Codexが初期構築で満たす条件

- 既に設計ファイルがある非空フォルダなので、Laravelの公式素スケルトンは一時ディレクトリに生成し、衝突を調べてコピー。`composer create-project` は既定の自動Migration等を避けるため `--no-scripts`、選定した互換版を指定。Gitや既存設計を上書きしない。Composerはコンテナで実行。上流標準のUser・Migration・テストは保持するが業務追加なし。セットアップ/起動フックでの自動migrate・seed・worker起動を無効化する。
- PHP拡張は選定Laravelの必須条件とpdo_mysql、mbstring、openssl、fileinfo、zip、intl等を確認。Argon2idサポート確認。Composerでplatform requirements検証。Nginxはpublic以外を公開せず、FastCGIパスがappと一致。`.env`、隠しファイルへのHTTPアクセスを拒否する。
- Nginx `client_max_body_size 60m`、PHP `upload_max_filesize=10M`、`post_max_size=60M`、`max_file_uploads` は5以上（詳細D13）。この設定だけで業務添付の検証を実装したとはみなさない。
- DB healthcheckと依存の起動順、DB永続volume、MySQL非rootのアプリ接続ユーザーを用意。DBの物理テーブルは作成しない。専用試験DBの準備は本人のPRE-03。
- ViteはLaravel plugin、resources/css/app.css、resources/js/app.js（空/コメントのみ）。Tailwind、Axios等、標準スケルトンに含まれる不要な依存・読み込みを除く。Vite dev serverはコンテナ内部0.0.0.0、ホストはloopbackに限定、ブラウザ到達可能なlocalhost:5173、Originはlocalhost:8080のみ。実際の版のserver設定に合わせる。`public/hot` 残留とbuild manifestを確認。
- `compose.yaml` はrepo root、app/nodeのworking_dirは同じアプリルート（例 /var/www/html）。appの一時コンテナでcomposer、nodeの一時コンテナでnpmを実行できる構成。`.env` 未作成時に秘密が漏れない設計。node起動はnpm ci後に行う。
- 一覧・詳細・管理・認証・エラーを含む全18画面の静的preview。`/preview/SCR-001` など固定GETのみ。`APP_ENV=local` かつ `PREVIEW_ENABLED=true` の場合に限る。HTTP業務ルートは未実装。実際のフォームsubmit・JS・DBなし。`/up` は標準ヘルスチェックとして許容。

## 5. Codex構築後の初回起動（コマンド契約）

以下は構築完了後の手順。Codexが作るComposeとREADMEがこの契約を満たすことを検収。すでに起動済み/依存導入済みの手順は不要に繰り返さない。

```bash
cd ~/workspace/TicketFlow
# .env が存在しない時のみコピー
[ -f .env ] || cp .env.example .env
nano .env
```

`.env.example` にはダミー値のみ。ローカル `.env` でDB用パスワードとrootパスワードを別々に設定（Composeが参照する名前はREADMEで明示）。実際の値は共有しない。`APP_KEY` は生成前の空欄のみ。

| 設定 | Phase0の値・方針 |
|---|---|
| APP_ENV / APP_URL | local / http://localhost:8080 |
| APP_DEBUG / PREVIEW_ENABLED | true / true（ローカル限定、公開禁止） |
| DB_CONNECTION / DB_HOST / DB_PORT | mysql / db / 3306 |
| DB_DATABASE / DB_USERNAME | ticketflow / ticketflow（非root） |
| DB_PASSWORD / DB_ROOT_PASSWORD | .env内だけに設定した別のローカル値。ComposeのMySQL環境変数に対応 |
| SESSION_DRIVER / CACHE_STORE / QUEUE_CONNECTION | file / file / sync（DB未Migrationでもpreviewが動くための暫定設定） |
| MAIL_MAILER / MAIL_HOST / MAIL_PORT | smtp / mail / 1025（外部SMTP禁止） |
| timezone | app/DBはUTC、業務画面の表示は後でJST |

```bash
docker compose config --quiet
docker compose up -d --build db mail
# dbのhealthcheckがhealthyになるまで確認
docker compose ps
docker compose run --rm --no-deps app composer install --no-interaction
# APP_KEYが未生成の場合だけ実行。既存キーを上書きしない
docker compose run --rm --no-deps app php artisan key:generate
docker compose run --rm --no-deps node npm ci
docker compose run --rm --no-deps node npm run build
docker compose up -d --build
docker compose ps
```

上の `key:generate` は空欄時のみ。Codexはcomposer installフックにmigration等がないことを先に確認。依存解決に必要な初回lockfileはCodexが生成し、上記手順はlockfile取得後に使う。`docker compose config` の生出力は秘密を含み得るので貼らず `--quiet`。MySQL初期パスワードは初回volume作成時に設定され、後から.envだけ変えても既存DBのパスワードは変わらない。

## 6. 起動検証（PRE-01 / PRE-02）

```bash
docker compose ps
docker compose exec app php -v
docker compose exec app php artisan --version
docker compose exec app composer --version
docker compose exec app composer check-platform-reqs
docker compose exec app php artisan db:show
docker compose exec app php artisan route:list --path=preview
docker compose exec node node --version
docker compose exec node npm --version
docker compose exec node npm ls vite laravel-vite-plugin --depth=0
docker compose exec web nginx -v
docker compose exec db mysql --version
curl -fsS -o /dev/null -w '%{http_code}\n' http://localhost:8080/up
for i in $(seq -w 1 18); do
  curl -fsS -o /dev/null -w "SCR-0${i} %{http_code}\n" "http://localhost:8080/preview/SCR-0${i}" || break
done
```

`db:show` はテーブルの有無を調べる接続診断で、Migrationを実行しない。環境のエラー・依存や版の不整合は報告して修正。HTTP 200はレイアウトの見た目や機能の合格を意味しない。

| 検収 | 操作・期待 |
|---|---|
| ブラウザ | http://localhost:8080/preview/SCR-001 〜 SCR-018。各シートのワイヤーフレームと比較、PC/狭幅、CSS適用、文字・ラベル・DOM識別子を確認 |
| HMR | CSSのみ一時変更しブラウザ反映を確認、戻す。5173へ接続、コンソールエラーなし。node停止時はhotファイルの扱いを確認しbuild済みassetでも表示 |
| Mailpit | http://localhost:8025/ のUIとapp→mail:1025のTCP疎通。業務メールを実送信しない |
| 永続化 | db volumeのマウント確認、通常のstop/startまたはdown/upで同じvolumeが再接続。業務データを作成せず、実データ永続試験は本人実装後 |
| 外部公開 | web/node/mail UIのみloopback、DB/FPM/SMTP未公開。APP_ENVを非localにした隔離検証でpreview登録なし（.env変更を残さない） |
| 業務未実装 | route:listで業務URLなし、標準との差分で業務Migration/Controller/Model/JS/テストなし。DBに業務テーブルなし。認証や保存は実行不可 |
| Excel照合 | 18画面・DOM項目・静的エラー状態。D01/D08の追加hiddenを含む。未実装機能を動作済み扱いしない |

Codexの環境にDockerやブラウザがない場合、未実施理由と本人用コマンドを報告する。PRE-01/02の完了判断とExcel記録は本人が行う。

## 7. 日常操作

```bash
docker compose up -d
docker compose ps
docker compose logs --tail=100 app web node db
docker compose exec app sh
docker compose stop
# コンテナを削除するが名前付きvolumeは保持する通常停止
docker compose down
```

ログは秘密情報を除去して共有。`down -v` を使わない。Composer/Node/PHPの版・設定変更時は影響を確認して必要なサービスだけrebuild。ロックファイルの意図しない更新をしない。

## 8. Phase1以降（学習者のみ）

- PRE-03でroles/users等のMigration・Seeder・専用試験DBの作成、PRE-04でcategories/ticketsを定義。既存標準Migrationを調整する場合はDB設計と上流生成物を比較。Phase1では履歴・監査を参照しない。
- DB-backed session/cacheへ切り替えるのは本人が対応テーブルを作成・確認した後。標準jobs等が先に作成されてもqueue workerはPhase6まで起動しない。APP_KEYを維持。previewを無効化するか明示的に隔離し、業務ルートの本人実装と混在させない。
- `.env.testing` 等を本人が用意しDB名・資格情報・環境を本体と分ける。MySQLでFK/CHECK/Tx試験。破壊的コマンド前には接続先とバックアップを必ず確認。

本人が設計に従ってMigrationを作成した後、専用のローカル開発DBと確認してから実行する例:

```bash
docker compose exec app php artisan migrate:status
docker compose exec app php artisan migrate
# Seederは本人が内容を確認し、適切な環境でのみ実行
```

試験DBの確認後、本人が `docker compose exec app php artisan test` を実行。Phase4は非公開Storage・容量制限、Phase5は監査、Phase6はDB queue/worker/schedulerとMailpit、Phase7は10万件/p95性能等を検証する。

## 9. トラブルシューティング

| 症状 | 確認 |
|---|---|
| Docker daemon接続不可 | Desktop/WSL Integration/context。WSLを再起動する場合は作業を保存 |
| port already allocated | `docker compose ps`、他プロジェクト。ポート変更は本人承認、README/APP_URL/Viteも合わせる |
| 502 | app起動/9000・FastCGIパス・Nginxとappの共有ルート |
| vendor/autoload.phpなし | composer install、マウントでvendorを隠していないか、権限 |
| Vite manifest not found | node依存導入とnpm run build、public/build共有、public/hot残留 |
| npm ENOENT | package.jsonの存在、nodeのworking_dirとbind mount |
| sessions/cache table not found | Phase0のfile設定、config cacheの残留。業務migrationをAIに実行させず設定を確認 |
| DB access denied | db health、DB_HOST=db、既存volume初期資格情報、非rootユーザー。volume削除で解決しない |
| 419/403 | Phase0は業務書込なし。本人実装後はセッション/CSRF/認可を正しく調査、無効化しない |
| permission denied | storage/bootstrap/cache、UID/GID。chmod 777・rootで全ファイル生成を避ける |

参照: https://docs.docker.com/desktop/features/wsl/best-practices/ / https://docs.docker.com/compose/how-tos/startup-order/ / https://laravel.com/docs/13.x/installation / https://laravel.com/docs/13.x/vite / https://vite.dev/config/server-options

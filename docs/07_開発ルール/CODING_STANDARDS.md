# TicketFlow コーディング規約

版 1.0 / 2026-12-10 / 対象: 全50機能・全18画面

## 1. 基本原則

Laravelの標準を優先し、追加抽象化は責務・再利用・テスト容易性が明確な場合のみ。仕様にない便利機能は実装しない。すべての業務実装とテストは学習者が担当する。具体的な処理契約はExcelを正とする。

| 対象 | 規約 |
|---|---|
| エンコード | UTF-8（BOMなし。CSV出力のみ仕様のBOM）、改行LF、末尾改行 |
| PHP | Laravel Pintのlaravelプリセット、インデント4、型宣言・戻り値型を適切に付ける |
| JS | ES Modules、インデント2、single quote、セミコロンあり、const優先、letは再代入時のみ |
| HTML/CSS | インデント2、セマンティックHTML、CSSクラスはkebab-case。CSS変数で共通色等管理 |
| SQL | 予約語大文字、識別子snake_case、列名明示、クエリの意図が読める整形 |
| コメント | 実装内容の繰り返しではなく理由・制約・仕様ID。TODOにはチケットIDを付ける |

Pintの整形結果をPHPの細則の基準とする。IDEの自動整形は対象ファイルのみ。AIに勝手に整形させない。

## 2. 命名

| 対象 | 形式 | 例（名前のみ） |
|---|---|---|
| PHP class / Enum | PascalCase | TicketController, TicketStatus |
| メソッド・変数 | camelCase | requestedTickets, lockVersion |
| 定数 | UPPER_SNAKE_CASE | MAX_ATTACHMENTS |
| Controller | リソース名＋Controller | TicketController |
| FormRequest | 操作＋対象＋Request | StoreTicketRequest |
| Policy | Model名＋Policy | TicketPolicy |
| Service | 業務名＋Service | TicketStatusService |
| Job/Notification | 処理の意図を表す | SendTicketNotification |
| DBテーブル | snake_case・複数形 | ticket_comments |
| DBカラム | snake_case | requester_id, lock_version |
| ルート名 | dot区切り | tickets.index（詳細設計の定義優先） |
| Bladeファイル | 小文字・用途 | tickets/index.blade.php |
| JSファイル | kebab-case | ticket-list.js |
| HTML ID | kebab-case | search-keyword（画面設計優先） |
| HTML name / JSONキー | snake_case | lock_version |
| 反復要素 | class + data-* | data-ticket-id（同一IDを繰返さない） |
| テスト | 意図・条件・期待結果が読める | TicketStatusTest |

## 3. Laravelの責務分離

| 層 | 責務 | 避けること |
|---|---|---|
| routes/web.php | HTTPと処理の紐付け、middleware、名前、制約 | 業務処理の直書き。固定パスより動的IDを優先 |
| Middleware | 認証・有効状態など共通制御 | 個別チケットの状態遷移 |
| FormRequest | 入力項目、型、境界、形式、許可リスト | JSだけに入力検証を依存 |
| Policy/Gate | ロール・登録者・担当・対象・項目の権限 | ボタン非表示だけで認可済み扱い |
| Controller | HTTP入出力・業務処理の呼び出し | 大量のSQL・複雑な業務ルールを集約 |
| Service | 複数更新、状態遷移、トランザクションなど | 単純CRUDを一律で過剰分離 |
| Model | Eloquent関連、cast、scope、永続化 | HTTPリクエストに直接依存 |
| Resource | JSON契約に沿った出力 | Modelを丸ごと返却・秘密属性漏えい |
| Blade | HTML生成・表示 | DB検索や権限の最終判定 |

`app/Http/{Controllers,Requests,Resources,Middleware}`、`app/Models`、`app/Policies`、必要に応じ `app/Services`、`app/Enums`、`app/Jobs` 等を利用。業務ファイルはPhaseごとに本人が作る。標準Laravelの自動登録機構を使い、不要なRepository層を強制しない。

### HTTP・入力・認可

- 詳細06 C01/C02/C03/C07、07_異常系を参照。web.php、同一オリジン、セッション認証、CSRF。通常フォームはPRG、303採用案（D12に記載の302同等動作許容を個別契約で確認）。JSONの成功・エラー形は詳細04に従う。
- 未認証HTMLはlogin、JSONは401。閲覧権限や親子不一致は契約に従い403/404を区別。IDは正整数制約、通知UUID。固定ルートは動的ルートより先に登録。
- 検証済みかつ操作許可されたキーだけを更新。権限外キー403、未定義キー422、フォーム制御キーを除く。パスワードのtrim/old入力再表示禁止。新規設定12〜128文字、Argon2idの実行可否を確認。
- SQLパラメータはバインド。動的列・方向は許可リスト、部分一致のOR条件を括弧でまとめ権限scopeを維持。Bladeはエスケープを使用。CSRF除外で動作を合わせない。

## 4. DB・トランザクション

DB設計のT01〜T18、索引・CHECK・TX-01〜14を参照。InnoDB・utf8mb4、UTC。Migrationのup/downは依存順序、標準テーブルを重複生成しない。MySQLで検証し、SQLiteのみでCHECKやロックが動作したと判断しない。

- 一覧・集計・CSV・カンバン・添付・通知詳細は閲覧範囲を共通化。必要列だけ取得、Eager Loading、安定ソート（同値ID）。大量処理はチャンク等を検討。EXPLAIN ANALYZEは専用試験DBで実施。
- 更新は差分だけ。チケット更新・削除・復元・一括はlock_version照合、差分時のみ+1。同一ステータスの単独遷移は仕様どおり拒否。一括のno-opは詳細D05に従う。409で上書きしない。
- ロック順: roles → users → categories → tickets（ID昇順）→ 子行。ロック後に資格・版数・状態再確認。変更履歴・回答コメント等は必要な業務Tx内。外部送信はコミット後。DB・ファイル間の失敗は補償、孤立ファイルを確認。
- 一括更新は全件原子性、重複IDは422。最後の有効ADMINの無効化・降格は阻止。添付最大5件は親行ロック下で確認。
- Phase1は履歴・監査・通知・添付を参照しない。Phase3履歴・回答コメント、Phase4添付、Phase5監査、Phase6通知。過去履歴の捏造なし。標準ジョブテーブルがPhase1に存在しても通知機能はPhase6まで未実装。
- UTC日時とJSTの暦日を区別。日付検索はUTC半開区間。JSON IDは10進文字列（BIGINTの精度対策）、versionは整数。数値ステータス/優先度の値はDB初期値・マスタを正とする。

## 5. Vanilla JavaScript

`resources/js/app.js` は入口、`common/` は共通通信/UI、`pages/` は画面単位。初期構築は空エントリのみ。実装時はES Modulesのimport/exportを用い、グローバル変数・inline onclick・jQuery・Axios・SPAを使わない。依存追加は事前承認。DOM取得の失敗・要素不存在を考慮する。

| 観点 | 実装規約 |
|---|---|
| イベント | addEventListener、動的行にはイベント委譲も検討。重複登録防止 |
| 非同期 | async/await・Fetch。レスポンス.ok/HTTPと本文契約を確認。JSONでないエラーも処理 |
| 通信 | Accept: application/json、書込はX-CSRF-TOKEN、同一オリジン。FormDataではContent-Type境界をブラウザに任せる |
| 検索 | AbortControllerまたは連番で古い応答を破棄、確定した最新結果のみ更新。リセットとページ選択解除 |
| 書込 | 処理中無効化、finallyで復帰。失敗時の表示・入力を保持（秘密除く）。書込の自動再送は禁止 |
| DOM | textContent・createElement。外部入力をinnerHTML・evalに渡さない。IDは文字列のまま扱う |
| 保存 | LocalStorageは本人別の非機密条件のみ。自由入力、トークン、認証情報を保存しない。URL条件優先 |
| UI | aria-busy、aria-live、label、キーボード操作、フォーカス復元、ダイアログ取消・色以外の状態表示 |
| 競合 | 409は最新取得・比較を案内。カンバン失敗時は確定状態に戻す。通信結果不明なら再取得 |

## 6. ファイル・通知・監査・セキュリティ

ファイルは非公開disk、生成名、最大5×10MiB、許可MIME/拡張子/実体・認可を検証。Content-Disposition安全化、nosniff・private/no-store。public/storageへ業務添付を置かない。メールはMailpitのみ。宛先再認可・重複排除、通知生成台帳は期限通知の重複防止に使う。厳密一回メール配送は対象外。ログはrequest_id・action等の許可項目だけ。秘密や本文全文を残さない。CSVは仕様のBOM/CRLF/エスケープ・数式インジェクション対策。公開環境用のセキュリティ設計は別途必要。

## 7. テスト・レビュー・完了

本人がPHPUnit Unit/Featureとブラウザ手動試験を作成・実施。試験仕様の226ケース・91画面イベント・48契約・14TXを参照。CSRFは実HTTPでも確認。DB競合は独立2接続、DB試験は専用DB。Pintは `docker compose exec app vendor/bin/pint --test`、実装後の `php artisan test` は接続先の分離を確認してから実施。AIはコードを生成せず指摘のみ（明示例外はAGENTS）。Phaseゲート・関連ケースPASS・レビュー承認・本人の進捗更新・回帰確認を完了条件にする。基盤準備の合格は業務実装の完了に含めない。

## 8. 公式資料

- Laravel: https://laravel.com/docs/13.x （採用majorに合わせる）
- PHP: https://www.php.net/manual/ja/
- Laravel Pint: https://laravel.com/docs/13.x/pint
- MDN: https://developer.mozilla.org/ja/docs/Web/JavaScript / https://developer.mozilla.org/ja/docs/Web/API/Fetch_API
- MySQL: https://dev.mysql.com/doc/
- PHPUnit: https://docs.phpunit.de/

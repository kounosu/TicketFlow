# TicketFlow

Laravel × Vanilla JavaScript — 問い合わせ・チケット管理システム（学習用）

社内の問い合わせ・障害・作業依頼を一元管理する模擬業務システム。3ロール（一般ユーザー、対応担当者、管理者）、50機能、18画面を段階的に開発する。実装者自身がバックエンド・JavaScript・テストを実装することが目的。現在は設計・開発準備段階で、業務実装は0/50。

## まず読むもの

1. `AGENTS.md` — AIの作業許可・禁止範囲。Codex起動前に確認。
2. `docs/07_開発ルール/SETUP.md` — Windows/WSL2/Dockerの準備と検収。
3. `docs/07_開発ルール/CODEX_PROMPT.md` — PRE-01/02の初期構築依頼。
4. `docs/07_開発ルール/CODING_STANDARDS.md` / `GIT_WORKFLOW.md` — 本人実装時の規約。
5. `docs/05_テスト/` の開発チケット・テストケース。基盤準備とPhaseゲートを順番に確認。

## 構成予定

PHP-FPM/Laravel + Nginx、Blade、Vanilla JS/Vite、MySQL LTS、Mailpit、Docker Compose、Git/GitHub、PHPUnit。Windows/WSL2のLinux側にソースを配置。PHP 8.5系/Laravel 13系は暫定候補で、構築時に最新互換安定版を確認・固定する。Node/MySQLはLTS。公開先は完成後に検討。

```text
TicketFlow/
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
├── compose.yaml                      # 構築後
├── docker/                           # 構築後
├── app/                              # Laravel標準、本人が業務実装
├── database/                         # 標準Migration、本人が追加
├── resources/{views,css,js}/          # 静的ひな型＋本人実装
├── routes/                           # previewのみAI、業務は本人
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

## 開発準備と起動

この配布物には設計書と規約だけが含まれる。まずSETUP.mdとCODEX_PROMPT.mdに従ってCodexにPRE-01/02の初期構築を依頼し、許可された作業範囲を確認する。構築前は以下のComposeコマンドを実行できない。

構築後、初回はSETUP.mdの.env作成・依存導入・APP_KEY生成を行う。日常操作:

```bash
cd ~/workspace/TicketFlow
docker compose up -d
docker compose ps
# 終了時（volumeを保持）
docker compose stop
```

| URL | 用途 |
|---|---|
| http://localhost:8080/preview/SCR-001 | 静的ログイン画面 |
| http://localhost:8080/preview/SCR-004 | 静的ダッシュボード |
| http://localhost:8080/preview/SCR-005 | 静的チケット一覧 |
| http://localhost:8080/preview/SCR-018 | 静的エラー画面 |
| http://localhost:8025/ | Mailpit（ローカル） |
| http://localhost:5173/ | Vite開発用（通常はappのページを閲覧） |

すべてのSCR-001〜018の静的プレビューをlocal限定で用意する予定。実際の `/login`、`/tickets` 等は本人が作成するまで未実装。previewには実データを入力しない。DBはPhase0で空、業務Migrationなし。構築時にCodexは実際のバージョン・動作結果をREADMEに追記し、手順との差異を明示する。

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

### 初期構築実績（Codexが構築後に追記）

現時点: 未構築、バージョン確定・Docker起動・画面表示・DB疎通・業務試験は未実施。

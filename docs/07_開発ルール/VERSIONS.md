# TicketFlow 採用バージョン

確認日: 2026-12-11（Asia/Tokyo）  
対象: PRE-01 開発環境

## 実測バージョン

| 対象 | 実測値 | 固定方法 |
|---|---|---|
| Docker Engine | 29.4.0 | ホスト実測。リポジトリからは更新しない |
| Docker Compose | v5.1.2 | ホスト実測。リポジトリからは更新しない |
| Laravel application skeleton | v13.11.0 | `laravel/laravel`取得時の版 |
| Laravel Framework | v13.46.0 | `composer.lock` |
| PHP | 8.5.13 | Dockerfileのtag＋digest |
| Composer | 2.11.4 | PHARの版＋SHA-256 |
| MySQL image | 9.7.4.1 LTS | Composeのtag＋digest |
| MySQL server表示 | 9.7.4 | `php artisan db:show`、`mysql --version`の実測表示 |
| Node.js | v26.15.0 LTS | Composeのtag＋digest |
| npm | 11.21.3 | Node公式イメージ同梱版、`packageManager` |
| Vite | 8.4.2 | `package-lock.json` |
| laravel-vite-plugin | 3.2.1 | `package-lock.json` |
| Nginx | 1.30.9 | Composeのtag＋digest |
| Mailpit | 1.35.0 | Composeのtag＋digest |

## Dockerイメージ

```text
php:8.5.13-fpm-bookworm@sha256:b339335d5afbf13a15433bfb93fc3030942c7f922b512fe4dd2341854c825daa
mysql:9.7.4.1@sha256:b0007ee20ed1ad58819dda860ec0c5959bb649f2bcfaf5f772ba568a7b950afb
node:26.15.0-bookworm-slim@sha256:4a5807762790d6e489c993634938788d597859e636be4c5219f4f3690119ba2f
nginx:1.30.9-alpine-slim@sha256:42e4bf30f03dc544d9e7d5e3c09bb8eb7dea1e72f6892c9f828474c8d8e2ec84
axllent/mailpit:v1.35.0@sha256:e8e223dffcee725fc0e54371980e4c640a8994bcc38426a381f71988ef0749ec
```

Composer 2.11.4は確認時点で対応する公式Dockerタグが未公開だったため、公式PHARを次のSHA-256で検証してPHPイメージへ導入した。

```text
564e8ef1c09f08d3e3244b652e61379ee5153a8ea014debce0490ac9f81ec8de
```

## PHP拡張

PHP公式イメージに含まれる`ctype`、`curl`、`dom`、`fileinfo`、`mbstring`、`openssl`、`PDO`、`session`、`tokenizer`、`xml`、`OPcache`等を利用する。TicketFlow用イメージでは`pdo_mysql`、`zip`、`intl`、`bcmath`を追加した。実測で`pdo_mysql`、`mbstring`、`zip`、Argon2idが利用可能であることを確認した。

## 互換性の根拠

- Laravel 13はPHP 8.3〜8.5をサポートするため、PHP 8.5の最新パッチを採用した。
- Node.jsはActive LTSの26系を採用し、Vite 8.4のNode要件を満たす。
- MySQLはInnovation系ではなく9.7 LTSを採用した。
- Nginxはmainlineではなくstableを採用した。

公式資料:

- https://laravel.com/php/docs/13.x/releases
- https://www.php.net/supported-versions.php
- https://getcomposer.org/download/
- https://dev.mysql.com/doc/refman/9.7/en/which-version.html
- https://nodejs.org/en/about/previous-releases
- https://vite.dev/releases
- https://nginx.org/en/download.html
- https://github.com/axllent/mailpit/releases/latest

## 環境固有の注意

確認ホストには`docker-buildx` pluginがなかったため、PRE-01のビルド確認では`DOCKER_BUILDKIT=0 docker compose build app`を使用した。legacy builderは将来削除予定であるため、別環境ではDocker公式手順に従ってbuildxを利用する。

# Laravel Versioning

[English](./README.en.md) | 日本語

Laravel アプリに **リリースノート（更新履歴）画面** を数分で追加するパッケージです。
データベースも管理画面フレームワークも不要。対話式コマンドかブラウザのエディタでリリースノートを書くと、エンドユーザー向けの `/version` 画面にそのまま表示されます。

## Features

- **エンドユーザー向けの画面が標準付属** : `/version`（一覧）と `/version/{version}`（詳細）を自動で提供
- **ブラウザエディタ** : `/versioning/editor` でリリースノートを作成・編集（既定は `local` 環境のみ）
- **DB 不要** : リリースノートは `version.json`（と `versions/*.json`）に保存。マイグレーション不要で、Git で履歴管理できる（本番用の DB キャッシュは任意）
- **構造化された項目** : 新機能・変更・削除・お知らせ・セキュリティ・今後の予定など 12 項目を区別して記録
- **対話式 CLI** : `versioning:make` で、バージョン番号（major / minor / patch）の自動採番を含めてノートを生成
- **Markdown 対応** : 各項目で太字・リンク・画像などの Markdown 記法が使える（[詳細](#markdown)）
- **下書き・予約公開** : `draft` / `publishAt` で、公開前のバージョンを一般ユーザーに見せない（[詳細](#下書き予約公開)）
- **多言語対応** : 画面は英語 / 日本語（言語ファイルを publish して追加・変更可能）
- **カスタマイズ可能** : `except` による項目の非表示、一覧ビューの切替、ビュー・言語ファイル・ミドルウェアの差し替え
- **GitHub Actions 連携** : `version.json` の更新を検知して、タグ付き GitHub Release を自動作成（任意）
- **Laravel 11 / 12 / 13 対応**

## なぜ Laravel Versioning か

| | |
| --- | --- |
| **DB 不要** | テーブルやマイグレーションを増やさず、JSON ファイルだけで運用できます。 |
| **Filament 等の管理画面フレームワーク不要** | 追加の依存なしで、Laravel 標準の Blade ビューで動きます。 |
| **構造化された 12 項目** | 「新機能」「変更点」「削除」「重要なお知らせ」「セキュリティ」などを分けて書けるので、読み手が必要な情報だけ拾えます。 |
| **エンドユーザー向け画面が標準付属** | 開発者向けの CHANGELOG ではなく、アプリの利用者に見せるリリースノート画面がそのまま手に入ります。 |

## クイックスタート

要件: PHP 8.2 以上、Laravel 11 / 12 / 13（[対応バージョン](#対応バージョン)参照）

```bash
# 1. インストール
composer require ikepu-tp/laravel-versioning

# 2. 初期ファイルを配置 (version.json / versions/ / GitHub Actions ワークフロー)
php artisan versioning:install

# 3. リリースノートを対話式で作成
php artisan versioning:make
```

4. アプリを起動して `http://localhost/version` を開くと、リリースノートの一覧が表示されます（`http://localhost` は自分のドメインに読み替えてください）。

### 画面イメージ

| 一覧 (`/version`) | 詳細 (`/version/{version}`) |
| --- | --- |
| ![一覧](./docs/images/list.png) | ![詳細](./docs/images/detail.png) |

| エディタ (`/versioning/editor`) |
| --- |
| ![エディタ](./docs/images/editor.png) |

## 対応バージョン

| Laravel | PHP |
| --- | --- |
| 11.x | 8.2 以上 |
| 12.x | 8.2 以上 |
| 13.x | 8.3 以上 |

CI では PHP 8.2 / 8.3 / 8.4 でテストしています。

## 他のリリースノート系パッケージとの違い

| | Laravel Versioning | Filament 系のリリースノート/お知らせ プラグイン | 汎用 CHANGELOG ジェネレータ |
| --- | --- | --- | --- |
| 保存先 | JSON ファイル（DB 不要） | データベース | Markdown ファイル |
| 管理画面フレームワーク | 不要 | Filament が必要 | 不要 |
| エンドユーザー向けの表示画面 | 標準付属 | 実装が必要なことが多い | なし（ファイルを出力するのみ） |
| 構造化された項目 | あり（12 項目） | 実装による | 基本は自由記述 |

比較は一般的な傾向をまとめたもので、個別のパッケージの仕様は各リポジトリでご確認ください。

## 使い方

### 1. インストール

```bash
composer require ikepu-tp/laravel-versioning
```

### 2. 初期ファイルの配置

```bash
php artisan versioning:install
```

次のファイルがプロジェクトにコピーされます（既存の場合は上書き確認あり）。

- `version.json` : リリースノートの索引
- `.github/workflows/release.yml` : GitHub Actions のリリース用ワークフロー
- `versions/` ディレクトリも作成されます。

### 3. リリースノートの作成

```bash
php artisan versioning:make
```

| Option                 | Description                                           |
| ---------------------- | ----------------------------------------------------- |
| --VT / --version_type= | Specify the version type (`major`, `minor`, `patch`). |
| --J  / --major         | Perform a major version upgrade.                      |
| --M  / --minor         | Perform a minor version upgrade.                      |
| --P  / --patch         | Perform a patch version upgrade.                      |

#### 記録される項目

| Key             | 必須 | 内容 |
| --------------- | ---- | ---- |
| version         | Y | リリースノートのバージョン |
| releaseDate     | Y | リリース日 |
| createdDate     | - | 作成日（自動設定） |
| authors         | N | 作成者（name / homepage / email） |
| url             | N | リリースノートに含めるリンク（箇条書き） |
| description     | N | 変更内容の概要（箇条書き） |
| newFeatures     | N | 新機能（箇条書き） |
| changedFeatures | N | 変更された機能（箇条書き） |
| deletedFeatures | N | 削除された機能（箇条書き） |
| notice          | N | 利用者に伝えるべき重要な情報（箇条書き） |
| security        | N | セキュリティに関する情報（箇条書き） |
| futurePlans     | N | 今後の変更予定（箇条書き） |
| note            | N | 補足（箇条書き） |
| draft           | N | `true` で下書きとして保存（一般ユーザーには非表示） |
| publishAt       | N | 公開日時（例 `2026/05/05 10:30`）。それまで非公開 |

### `version.json` の形式

`version.json` は各バージョンの索引で、実際の内容は `versions/{version}.json` に保存されます。

```jsonc
// version.json
[
  { "version": "1.0.0", "path": "versions/1.0.0.json" },
  { "version": "1.1.0", "path": "versions/1.1.0.json" }
]
```

```jsonc
// versions/1.1.0.json（全キーの例）
{
  "version": "1.1.0",
  "releaseDate": "2026/12/15",
  "createdDate": "2026/12/15",
  "authors": {
    "1": {
      "name": "ikepu-tp",
      "homepage": "https://ikepu-tp.com",
      "email": "program@ikepu-tp.com"
    }
  },
  "url": ["https://github.com/ikepu-tp/laravel-versioning"],
  "description": ["検索機能を改善しました。"],
  "newFeatures": ["ダークモードに対応しました。"],
  "changedFeatures": ["一覧の表示順を新しい順に変更しました。"],
  "deletedFeatures": ["旧ダッシュボードを廃止しました。"],
  "notice": ["メンテナンスのため 12/20 02:00〜04:00 は利用できません。"],
  "security": ["依存ライブラリの脆弱性を修正しました。"],
  "futurePlans": ["次回は通知機能の追加を予定しています。"],
  "note": ["ご意見はお問い合わせフォームからお寄せください。"]
}
```

#### 下書き・予約公開

バージョンごとに公開状態を制御できます。キーは `versions/{version}.json`（または `version.json` 内のエントリ）に保存されます。

- `draft`（bool、既定 `false`）: `true` の間は非公開。
- `publishAt`（日時、例 `2026/05/05 10:30`）: この日時になるまで非公開。`config('app.timezone')` で解釈されます。
- どちらも未指定なら公開扱いです（既存データはそのまま動作します）。`draft` が `true` なら `publishAt` に関わらず非公開です。
- `releaseDate`（表示用のリリース日）とは独立しており、未来の `releaseDate` だけでは予約扱いになりません。
- 非公開のバージョンは `/version` の一覧に出ず、`/version/{version}` は 404 になります。公開日時に到達すると自動で表示されます。
- ローカル環境のエディタ（`/versioning/editor`）では、下書き・予約中も一覧に「下書き」「予約公開」として表示され、詳細（プレビュー）も確認できます。編集画面から公開設定を変更できます。
- `versioning:make` は「下書きとして保存するか」「公開日時」を質問します（空のままなら即公開）。`config/versioning.php` の `except` に `draft` / `publishAt` を指定すると質問・入力欄を省略できます。
- 公開関連キーは画面には表示されません。

### 4. リリースノートの表示

[http://localhost/version](http://localhost/version)
*`http://localhost` は自分のドメインに読み替えてください。

- `/version` : リリースノート一覧
- `/version/{version}` : 各バージョンの詳細

### 5. エディタ

`/versioning/editor` でブラウザからリリースノートを編集できます（プレフィックスは `editor_prefix` で変更可能）。

エディタは `VersioningEditorMiddleware` により **アプリケーションが `local` 環境のときのみ** アクセスでき、それ以外はルート自体を登録せず 404 を返します。
本番等で利用したい場合は、config の `editor_web_middleware` を独自のミドルウェア（認証・認可）に差し替えてください。

```php
// config/versioning.php
"editor_web_middleware" => [
    "web",
    "auth",
    "can:edit-release-notes", // 任意の認可
],
```

## 本番での表示を高速化する（DB キャッシュ・任意）

履歴は `version.json` をローカルで編集して Git で管理し、本番では **読み取り専用のキャッシュ** として DB テーブルに取り込めます（既定はオフ＝ファイルを直接読みます）。

```bash
# 1. マイグレーションを公開して実行（テーブルは自動作成されません）
php artisan vendor:publish --tag=LaravelVersioning-migrations
php artisan migrate

# 2. config/versioning.php で有効化（または .env に VERSIONING_STORAGE=database）
#    "storage" => "database"

# 3. version.json の内容を DB に取り込む（何度実行しても同じ結果。毎回全件置き換え）
php artisan versioning:import
```

- `versioning:import` はデプロイフック（`migrate` の後）に組み込めます。`--if-empty` を付けるとテーブルが空のときだけ取り込みます。
- DB モードでテーブルが空の場合は、最初のアクセス時に `version.json` から自動で取り込みます。テーブルが未作成の場合はファイルを読むため、画面は壊れません。
- `/version` と `/version/{version}` は DB から表示します（下書き・予約公開の判定も従来どおり）。
- エディタ（`/versioning/editor`）と `versioning:make` は常に **ファイルにのみ** 書き込みます。DB への反映は `versioning:import` で行ってください。
- テーブル名・接続は `database.table` / `database.connection`（`VERSIONING_DB_CONNECTION`）で変更できます。

## Markdown

各項目（`description`、`newFeatures` など）では Markdown が使えます。箇条書きの各行は行内記法（太字・斜体・`コード`・リンク・画像）、`note` は段落・リストなどのブロック記法も表示できます。

- 生の HTML は除去され、`javascript:` などの危険なリンクは無効化されます（`league/commonmark`、Laravel 同梱）。
- 記法を含まない既存の平文データは従来どおり表示されます。
- `config/versioning.php` の `markdown` を `false` にすると、すべて平文として表示します（既定は `true`）。

## API

リリースノートを JSON で取得する読み取り専用 API を提供します（下書き・予約公開前のバージョンは含まれません）。

| メソッド | パス | 内容 |
| --- | --- | --- |
| GET | `/api/version` | 一覧（新しい順）。`?per_page=`（既定15・最大100）、`?page=` |
| GET | `/api/version/latest` | 最新の公開済みバージョン |
| GET | `/api/version/{version}` | 指定バージョンの詳細 |

```json
{
  "data": [{ "version": "1.1.0", "releaseDate": "2026/01/01", "description": ["..."], "authors": [], "url": [], "newFeatures": [] }],
  "links": { "first": "...", "last": "...", "prev": null, "next": "..." },
  "meta": { "current_page": 1, "per_page": 15, "total": 3, "last_page": 1 }
}
```

- 詳細・`latest` は `{ "data": { ... } }` を返し、存在しない場合は `404 {"message": "Not Found"}` です。
- キー名は `version.json` と同じです。`authors` / `url` / 各リスト項目は常に配列で返ります。`except` で指定した項目は含まれません。
- 設定: `api_enabled`（既定 `true`）、`api_prefix`（既定 `api/version`）、`api_middleware`、`api_cache_max_age`。
- キャッシュ: 成功レスポンスに `Cache-Control: public, max-age={api_cache_max_age}`（既定60秒）と `ETag` を付与し、`If-None-Match` が一致すれば `304` を返します。`api_cache_max_age` を `null` にすると無効です。
- CORS: 他サイトから呼ぶ場合はアプリ側の `config/cors.php` の `paths` に `api/version/*` などを追加してください。
- 編集用 API（`editor_api_middleware`）は将来用の予約で、今回は提供しません。

## Atom フィード

公開済みリリースノートを Atom フィードで配信します（下書き・予約公開前は含まれません）。`/version` ページの `<head>` には購読用の `<link rel="alternate" type="application/atom+xml">` も出力されます。

- URL: `GET /version/feed`（`web_middleware` を使用、`Content-Type: application/atom+xml; charset=utf-8`）
- エントリ: タイトル=バージョン、リンク=`version.show`、更新日=`releaseDate`、本文=各項目（Markdown を安全に変換）。`except` で指定した項目は含まれません。
- 設定: `feed_enabled`（既定 `true`。`false` で 404 かつ `<link>` も出力しない）、`feed_limit`（既定20）、`feed_title` / `feed_description`（`null` で既定のタイトル）、`feed_cache_max_age`（`Cache-Control` / `ETag`。`null` で無効）。

## Configuration

設定ファイル・ビュー・言語ファイルは publish してカスタマイズできます。

```bash
php artisan vendor:publish --tag=LaravelVersioning-config
php artisan vendor:publish --tag=LaravelVersioning-views
php artisan vendor:publish --tag=LaravelVersioning-lang
```

| Publish先 | 内容 |
| --- | --- |
| `config/versioning.php` | ミドルウェア、非表示キー(`except`)、一覧ビュー(`list_view`)、エディタのプレフィックス、Markdown の有効/無効(`markdown`)、API(`api_enabled` `api_prefix` `api_cache_max_age`) |
| `resources/views/vendor/LaravelVersioning` | ビュー |
| `resources/lang/vendor/LaravelVersioning` | 言語ファイル (en / ja) |

`list_view` は `version-list` または `version-with-detail` を指定できます。

`except` に項目名を指定すると、その項目を画面に表示しません。

```php
"except" => [
    "authors",
    "futurePlans",
],
```

## GitHub Actions Release

`versioning:install` が配置する `.github/workflows/release.yml` は、`main` ブランチで `version.json` が更新（push）されるか手動実行されると、最新バージョンのタグ `v{version}` で GitHub Release を作成します。リリースノートの追加後に `version.json` をコミットして `main` へ push してください。下書き（`draft`）や公開日時前（`publishAt`）のバージョンはリリース対象外で、最新の「公開済み」バージョンが対象です。ワークフローは毎時実行され、予約公開の時刻（UTC）を過ぎると、まだタグのないバージョンのリリースを作成します。

## Contributing

Issue（バグ報告・機能提案など）や Pull Request を歓迎します。開発環境の構築方法は [CONTRIBUTING.md](./CONTRIBUTING.md) を参照してください。

## License

See [LICENSE](./LICENSE).

# Laravel Versioning

[English](./README.en.md) | 日本語

Laravel アプリに **リリースノート（更新履歴）画面** を数分で追加するパッケージです。
データベースも管理画面フレームワークも不要。対話式コマンドかブラウザのエディタでリリースノートを書くと、エンドユーザー向けの `/version` 画面にそのまま表示されます。

## Features

- **エンドユーザー向けの画面が標準付属** : `/version`（一覧）と `/version/{version}`（詳細）を自動で提供
- **ブラウザエディタ** : `/versioning/editor` でリリースノートを作成・編集（既定は `local` 環境のみ）
- **DB 不要** : リリースノートは `version.json`（と `versions/*.json`）に保存。マイグレーション不要で、Git で履歴管理できる
- **構造化された項目** : 新機能・変更・削除・お知らせ・セキュリティ・今後の予定など 12 項目を区別して記録
- **対話式 CLI** : `versioning:make` で、バージョン番号（major / minor / patch）の自動採番を含めてノートを生成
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

## Configuration

設定ファイル・ビュー・言語ファイルは publish してカスタマイズできます。

```bash
php artisan vendor:publish --tag=LaravelVersioning-config
php artisan vendor:publish --tag=LaravelVersioning-views
php artisan vendor:publish --tag=LaravelVersioning-lang
```

| Publish先 | 内容 |
| --- | --- |
| `config/versioning.php` | ミドルウェア、非表示キー(`except`)、一覧ビュー(`list_view`)、エディタのプレフィックス |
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

`versioning:install` が配置する `.github/workflows/release.yml` は、`main` ブランチで `version.json` が更新（push）されるか手動実行されると、最新バージョンのタグ `v{version}` で GitHub Release を作成します。リリースノートの追加後に `version.json` をコミットして `main` へ push してください。

## Contributing

Issue（バグ報告・機能提案など）や Pull Request を歓迎します。開発環境の構築方法は [CONTRIBUTING.md](./CONTRIBUTING.md) を参照してください。

## License

See [LICENSE](./LICENSE).

# Laravel Versioning

## Features

- Generate release notes using interactive command-line interface.
- Automatic release and tagging if using GitHub.

## How to use

### 1. **Installation**

```bash
composer require ikepu-tp/laravel-versioning
```

要件: PHP 8.2 以上、Laravel 11 / 12。

### 2. **Installation Command**

```bash
php artisan versioning:install
```

次のファイルがプロジェクトにコピーされます（既存の場合は上書き確認あり）。

- `version.json` : リリースノートの保存先
- `.github/workflows/release.yml` : GitHub Actions のリリース用ワークフロー
- `versions/` ディレクトリも作成されます。

### 3. **Create Release Notes**

```bash
php artisan versioning:make
```

| Option                 | Description                                           |
| ---------------------- | ----------------------------------------------------- |
| --VT / --version_type= | Specify the version type (`major`, `minor`, `patch`). |
| --J  / --major         | Perform a major version upgrade.                      |
| --M  / --minor         | Perform a minor version upgrade.                      |
| --P  / --patch         | Perform a patch version upgrade.                      |

#### Descriptions

When creating release notes, the following information will be recorded using an interactive command:

| Key             | Required (Y/N) | Description                                                      |
| --------------- | -------------- | ---------------------------------------------------------------- |
| version         | Y              | The version for which the release notes are being created.       |
| releaseDate     | Y              | The release date.                                                |
| Author          | N              | The name of the release note creator (bulleted list).            |
| url             | N              | Links to include in the release notes.                           |
| description     | N              | Concise descriptions of changes, etc. (bulleted list).           |
| newFeatures     | N              | Descriptions of new features (bulleted list).                    |
| changedFeatures | N              | Descriptions of changed features (bulleted list).                |
| deletedFeatures | N              | Descriptions of deleted features (bulleted list).                |
| notice          | N              | Important information to convey to users (bulleted list).        |
| security        | N              | Security-related information to convey to users (bulleted list). |
| futurePlans     | N              | Plans for future changes (bulleted list).                        |
| note            | N              | Additional notes.                                                |

リリースノートは `version.json` に追記されます（データベースは使用しません）。

### 4. **View Release Notes**

[http://localhost/version](http://localhost/version)
*Please replace `http://localhost` with your own domain.

- `/version` : リリースノート一覧
- `/version/{version}` : 各バージョンの詳細

### 5. **Editor**

`/versioning/editor` でブラウザからリリースノートを編集できます（プレフィックスは `editor_prefix` で変更可能）。

エディタは `VersioningEditorMiddleware` により **アプリケーションが `local` 環境のときのみ** アクセスでき、それ以外は 401 を返します。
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

## GitHub Actions Release

`versioning:install` が配置する `.github/workflows/release.yml` は、`main` ブランチで `version.json` が更新（push）されるか手動実行されると、最新バージョンのタグ `v{version}` で GitHub Release を作成します。リリースノートの追加後に `version.json` をコミットして `main` へ push してください。

## Contributing

We welcome contributions to the project! You can get involved through the following ways:

Issue: Use for bug reports, feature suggestions, and more.

Pull Requests: We encourage code contributions for new features and bug fixes.

## License

See [LICENSE](./LICENSE).

# Laravel Versioning

## Features

- Generate release notes using interactive command-line interface.
- Automatic release and tagging if using GitHub.

## How to use

### 1. **Installation**

```bash
composer require ikepu-tp/laravel-versioning
```

要件: PHP 8.2 以上、Laravel 11 / 12 / 13(Laravel 13 は PHP 8.3 以上が必要)。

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
| draft           | N              | `true` saves the version as a draft (hidden from general users). |
| publishAt       | N              | Publish date/time (e.g. `2026/05/05 10:30`). Hidden until then.  |

リリースノートは `version.json` に追記されます（データベースは使用しません）。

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

### 4. **View Release Notes**

[http://localhost/version](http://localhost/version)
*Please replace `http://localhost` with your own domain.

- `/version` : リリースノート一覧
- `/version/{version}` : 各バージョンの詳細

### 5. **Editor**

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

## Markdown

各項目（`description`、`newFeatures` など）では Markdown が使えます。箇条書きの各行は行内記法（太字・斜体・`コード`・リンク・画像）、`note` は段落・リストなどのブロック記法も表示できます。

- 生の HTML は除去され、`javascript:` などの危険なリンクは無効化されます（`league/commonmark`、Laravel 同梱）。
- 記法を含まない既存の平文データは従来どおり表示されます。
- `config/versioning.php` の `markdown` を `false` にすると、すべて平文として表示します（既定は `true`）。

## Configuration

設定ファイル・ビュー・言語ファイルは publish してカスタマイズできます。

```bash
php artisan vendor:publish --tag=LaravelVersioning-config
php artisan vendor:publish --tag=LaravelVersioning-views
php artisan vendor:publish --tag=LaravelVersioning-lang
```

| Publish先 | 内容 |
| --- | --- |
| `config/versioning.php` | ミドルウェア、非表示キー(`except`)、一覧ビュー(`list_view`)、エディタのプレフィックス、Markdown の有効/無効(`markdown`) |
| `resources/views/vendor/LaravelVersioning` | ビュー |
| `resources/lang/vendor/LaravelVersioning` | 言語ファイル (en / ja) |

`list_view` は `version-list` または `version-with-detail` を指定できます。

## GitHub Actions Release

`versioning:install` が配置する `.github/workflows/release.yml` は、`main` ブランチで `version.json` が更新（push）されるか手動実行されると、最新バージョンのタグ `v{version}` で GitHub Release を作成します。リリースノートの追加後に `version.json` をコミットして `main` へ push してください。下書き（`draft`）や公開日時前（`publishAt`）のバージョンはリリース対象外で、最新の「公開済み」バージョンが対象です。ワークフローは毎時実行され、予約公開の時刻（UTC）を過ぎると、まだタグのないバージョンのリリースを作成します。

## Contributing

We welcome contributions to the project! You can get involved through the following ways:

Issue: Use for bug reports, feature suggestions, and more.

Pull Requests: We encourage code contributions for new features and bug fixes.

## License

See [LICENSE](./LICENSE).

## 開発環境 (Docker / WSL + VSCode)

PHP 8.2以上のDocker環境を用意しています(既定は PHP 8.3)。

### Makefile を使う場合
```sh
make build     # イメージ作成(WSLのUID/GIDを自動反映)
make install   # composer install
make shell     # コンテナ内bash
make php82     # PHP 8.2で確認(php83 / php84 も可)
```

### VSCode Dev Containers を使う場合
WSL上でリポジトリを開き、`Dev Containers: Reopen in Container` を実行します。`composer install` が自動で走り、推奨拡張機能も入ります。
初回のみ、UID/GIDが1000以外の場合は `.env.example` を `.env` にコピーして値を設定してください。

> リポジトリはWSLのファイルシステム(`~/`配下)に置くと高速です(`/mnt/c`配下は避ける)。

## Development

手元で `/version` 画面と editor を確認しながら開発できます（[Orchestra Testbench](https://packages.tools/testbench) の workbench を使用）。

```bash
composer install
composer serve        # http://localhost:8000/version
```

- 一覧: <http://localhost:8000/version>
- Editor: <http://localhost:8000/versioning/editor> （`APP_ENV=local` は `testbench.yaml` で設定済みのため 404 になりません）
- サンプルデータは `workbench/version.json`、editor で作成した `versions/*.json` は `workbench/versions/` に保存されます（`composer install` し直しても残ります）。
- ポート 8000 が使用中の場合: `composer serve -- --port=8001`
- テスト: `composer test`

### Docker / Dev Containers

```bash
make serve            # コンテナ起動 → composer serve。ホストの http://localhost:8000/version を開く
```

ホスト側のポートを変える場合は `.env` の `APP_PORT` を変更してください。
Dev Containers ではコンテナ内で `composer serve` を実行すると、ポート 8000 が自動で転送されます。

### 開発用コマンド / Intelephense

`composer install` 後に以下が使えます。

| コマンド | 内容 |
| --- | --- |
| `composer format` / `composer lint` | Laravel Pint で整形 / 整形チェック |
| `composer analyse` | Larastan(PHPStan level 5)で静的解析 |
| `composer ide-helper` | `_ide_helper.php` / `.phpstorm.meta.php` を生成(Intelephense の補完強化。gitignore済み) |
| `composer test` | テスト実行(テスト導入後) |

VSCode では推奨拡張(`.vscode/extensions.json`)をインストールすると、`vendor/` の Laravel を Intelephense が認識します。

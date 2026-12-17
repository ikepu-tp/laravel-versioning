# Contributing

Issue（バグ報告・機能提案）と Pull Request を歓迎します。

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
| `composer test` | テスト実行 |

VSCode では推奨拡張(`.vscode/extensions.json`)をインストールすると、`vendor/` の Laravel を Intelephense が認識します。

### スタイルシートの再生成

`/version` のスタイルは、コンパイル済みの `src/resources/css/versioning.css` を同梱して配信しています(CSP で CDN スクリプトがブロックされるため)。ビューの Tailwind クラスを変更したときだけ再生成してください。

```bash
# make がある場合 (Node が無ければ Docker で実行)
make css

# make が無い場合 (Node)
npx --yes tailwindcss@3 -c tailwind.config.js -i build/tailwind.css -o src/resources/css/versioning.css --minify

# make も Node も無い場合 (Docker)
docker run --rm -v "$PWD":/app -w /app node:22-alpine \
  npx --yes tailwindcss@3 -c tailwind.config.js -i build/tailwind.css -o src/resources/css/versioning.css --minify
```

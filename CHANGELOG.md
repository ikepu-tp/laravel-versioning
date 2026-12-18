# Changelog

このプロジェクトの主な変更履歴です。形式は [Keep a Changelog](https://keepachangelog.com/ja/1.1.0/) に準拠し、バージョニングは [Semantic Versioning](https://semver.org/lang/ja/) に従います。

## [2.2.0] - 2026-12-18

### Added
- Atom フィード `GET /version/feed` を追加。`feed_enabled` / `feed_limit` / `feed_title` / `feed_description` / `feed_cache_max_age` で設定可能。`/version` に購読用 `<link>` を出力 (#25)

## [2.1.1] - 2026-12-17

### Fixed
- `version.json` が存在しないとき `/version` が500になる問題を修正(一覧は空、詳細は404)。不正なJSONは原因が分かる例外にした (#32)
- 本番の Content-Security-Policy 下で Tailwind CDN がブロックされスタイルが当たらない問題を修正。コンパイル済みCSSを同梱し `/version/assets/versioning.css` から配信 (#32)

## [2.1.0] - 2026-12-16

### Added
- 本番環境向けの読み取り専用DBキャッシュ。`storage=file|database` 設定、`versioning:import` コマンド、公開可能なマイグレーションを追加 (#30)
- リリースノート取得用の読み取りAPIを追加 (#22, #29)
- 下書き・予約公開に対応 (#28)
- 各項目でMarkdownを使用可能に

### Changed
- README・Packagist説明を刷新 (#21)

## [2.0.0] - 2026-12-15

### Added
- Laravel 13 に対応
- 開発用の Testbench workbench を追加 (`composer serve`)
- Testbench/PHPUnit のテストスイートとCIを追加
- Docker開発環境とDev Containers設定を追加

### Changed
- BladeビューをTailwind CSSで再設計し、エディタのUXを改善
- コントローラの重複を解消し、`ReleaseNoteFormatter` を導入するなどリファクタリング
- `laravel/framework` の要件を `^11.0|^12.0` に更新、開発依存関係を整理
- README・composer の説明を改善

### Removed
- `deploy` コマンドを削除

## [1.6.1] - 2024-10-27

### Added
- ミドルウェアを追加 (2024-02)

### Changed
- バージョン生成処理を更新 (2024-02)
- `composer.json` を更新

## [1.6.0] - 2023-11-08

### Added
- リリースを追加(設定・言語ファイル・バージョン種別・詳細表示の分割など、バージョン表示まわりを拡充)

## [1.3.0] - 2023-11-08

### Added
- Bootstrap を導入し、バージョン表示画面を更新
- 複数バージョンの管理と、作成者(authors)の記録に対応
- バージョン情報(JSON)の取得・設定処理を更新

## [1.2.0] - 2023-11-07

### Added
- `VersionFileService` を追加
- バージョン表示画面を更新

## [1.1.1] - 2023-11-03

### Added
- `deploy` コマンドを追加(2.0.0 で削除)
- バージョン表示画面を更新

## [1.0.1] - 2023-09-24

### Added
- 確認(confirm)処理を追加
- 公開(publish)まわりを整備

## [1.0.0] - 2023-09-24

初回リリース。

> 1.x の記載は GitHub Releases とコミット履歴をもとにしています。

[2.1.0]: https://github.com/ikepu-tp/laravel-versioning/compare/v2.0.0...v2.1.0
[2.0.0]: https://github.com/ikepu-tp/laravel-versioning/compare/v1.6.1...v2.0.0
[1.6.1]: https://github.com/ikepu-tp/laravel-versioning/compare/v1.6.0...v1.6.1
[1.6.0]: https://github.com/ikepu-tp/laravel-versioning/compare/v1.3.0...v1.6.0
[1.3.0]: https://github.com/ikepu-tp/laravel-versioning/compare/v1.2.0...v1.3.0
[1.2.0]: https://github.com/ikepu-tp/laravel-versioning/compare/v1.1.1...v1.2.0
[1.1.1]: https://github.com/ikepu-tp/laravel-versioning/compare/v1.0.1...v1.1.1
[1.0.1]: https://github.com/ikepu-tp/laravel-versioning/compare/v1.0.0...v1.0.1
[1.0.0]: https://github.com/ikepu-tp/laravel-versioning/releases/tag/v1.0.0

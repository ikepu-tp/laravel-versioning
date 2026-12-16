# Changelog

このプロジェクトの主な変更履歴です。形式は [Keep a Changelog](https://keepachangelog.com/ja/1.1.0/) に準拠し、バージョニングは [Semantic Versioning](https://semver.org/lang/ja/) に従います。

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

## [1.6.1]

以前のバージョンの履歴は [GitHub Releases](https://github.com/ikepu-tp/laravel-versioning/releases) を参照してください。

[2.1.0]: https://github.com/ikepu-tp/laravel-versioning/compare/v2.0.0...v2.1.0
[2.0.0]: https://github.com/ikepu-tp/laravel-versioning/compare/v1.6.1...v2.0.0
[1.6.1]: https://github.com/ikepu-tp/laravel-versioning/releases/tag/v1.6.1

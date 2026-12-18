# Laravel Versioning

English | [日本語](./README.md)

Add an **end-user-facing release notes page** to your Laravel app in minutes.
No database and no admin-panel framework required: write release notes with an interactive command or the in-browser editor, and they appear on the `/version` page right away.

## Features

- **End-user pages included** : serves `/version` (list) and `/version/{version}` (detail) out of the box
- **In-browser editor** : create and edit release notes at `/versioning/editor` (local environment only by default)
- **No database** : notes are stored in `version.json` (plus `versions/*.json`). No migrations, and the history lives in Git
- **Structured fields** : new features, changes, removals, notices, security, future plans and more, recorded as separate 12 fields
- **Interactive CLI** : `versioning:make` generates a note, including automatic major / minor / patch version bumping
- **Markdown support** : use bold, links, images and other Markdown in every field (see [Markdown](#markdown))
- **Drafts and scheduled publishing** : hide versions from general users until published with `draft` / `publishAt` (see [Drafts and scheduled publishing](#drafts-and-scheduled-publishing))
- **Multilingual** : the UI ships in English and Japanese (publish the language files to add or change languages)
- **Customizable** : hide fields with `except`, switch the list view, override views, language files and middleware
- **GitHub Actions integration** : creates a tagged GitHub Release when `version.json` changes (optional)
- **Supports Laravel 11 / 12 / 13**

## Why Laravel Versioning?

| | |
| --- | --- |
| **No database** | Run everything from JSON files, with no tables or migrations. |
| **No Filament (or other admin framework)** | Plain Laravel Blade views and no extra dependencies. |
| **12 structured fields** | Separate "new features", "changes", "removals", "notices", "security" and more, so readers can find what matters to them. |
| **End-user page included** | Not a developer-oriented CHANGELOG: you get a release notes page for your application's users. |

## Quick start

Requirements: PHP 8.2+ and Laravel 11 / 12 / 13 (see [Supported versions](#supported-versions)).

```bash
# 1. Install
composer require ikepu-tp/laravel-versioning

# 2. Copy the initial files (version.json, versions/, GitHub Actions workflow)
php artisan versioning:install

# 3. Create a release note interactively
php artisan versioning:make
```

4. Start your app and open `http://localhost/version` to see the list (replace `http://localhost` with your own domain).

### Screenshots

| List (`/version`) | Detail (`/version/{version}`) |
| --- | --- |
| ![List](./docs/images/list.png) | ![Detail](./docs/images/detail.png) |

| Editor (`/versioning/editor`) |
| --- |
| ![Editor](./docs/images/editor.png) |

## Supported versions

| Laravel | PHP |
| --- | --- |
| 11.x | 8.2+ |
| 12.x | 8.2+ |
| 13.x | 8.3+ |

CI runs on PHP 8.2 / 8.3 / 8.4.

## How it compares

| | Laravel Versioning | Filament-based release notes / announcement plugins | Generic CHANGELOG generators |
| --- | --- | --- | --- |
| Storage | JSON files (no database) | Database | Markdown file |
| Admin framework | Not required | Filament required | Not required |
| End-user display page | Included | Often needs to be built | None (outputs a file only) |
| Structured fields | Yes (12 fields) | Depends on the plugin | Mostly free text |

This table summarizes general tendencies. Please check each package's repository for its exact features.

## Usage

### 1. Installation

```bash
composer require ikepu-tp/laravel-versioning
```

### 2. Install files

```bash
php artisan versioning:install
```

The following files are copied into your project (you are asked before overwriting existing ones).

- `version.json` : index of release notes
- `.github/workflows/release.yml` : GitHub Actions workflow for releases
- A `versions/` directory is also created.

### 3. Create release notes

```bash
php artisan versioning:make
```

| Option                 | Description                                           |
| ---------------------- | ----------------------------------------------------- |
| --VT / --version_type= | Specify the version type (`major`, `minor`, `patch`). |
| --J  / --major         | Perform a major version upgrade.                      |
| --M  / --minor         | Perform a minor version upgrade.                      |
| --P  / --patch         | Perform a patch version upgrade.                      |

#### Fields

| Key             | Required | Description |
| --------------- | -------- | ----------- |
| version         | Y | The version the release note is for. |
| releaseDate     | Y | The release date. |
| createdDate     | - | Creation date (set automatically). |
| authors         | N | Authors (name / homepage / email). |
| url             | N | Links to include (bulleted list). |
| description     | N | Concise description of changes (bulleted list). |
| newFeatures     | N | New features (bulleted list). |
| changedFeatures | N | Changed features (bulleted list). |
| deletedFeatures | N | Removed features (bulleted list). |
| notice          | N | Important information for users (bulleted list). |
| security        | N | Security-related information (bulleted list). |
| futurePlans     | N | Planned future changes (bulleted list). |
| note            | N | Additional notes (bulleted list). |
| draft           | N | `true` saves the version as a draft (hidden from general users). |
| publishAt       | N | Publish date/time (e.g. `2026/05/05 10:30`). Hidden until then. |

#### Drafts and scheduled publishing

Control visibility per version. The keys are stored in `versions/{version}.json` (or the entry in `version.json`).

- `draft` (bool, default `false`): hidden while `true`.
- `publishAt` (date/time, e.g. `2026/05/05 10:30`): hidden until that time, interpreted in `config('app.timezone')`.
- If neither is set the version is public (existing data keeps working). `draft: true` wins over `publishAt`.
- It is independent of `releaseDate`; a future `releaseDate` alone does not schedule a version.
- Hidden versions do not appear in `/version`, and `/version/{version}` returns 404. They appear automatically once the time is reached.
- In the local editor (`/versioning/editor`) drafts and scheduled versions are still listed and previewable, and the publish settings can be changed on the edit screen.
- `versioning:make` asks whether to save as a draft and for the publish time (leave empty to publish immediately). Add `draft` / `publishAt` to `except` to skip these questions and inputs.
- These keys are not displayed on the pages.

### `version.json` format

`version.json` is an index of versions; the content of each version is stored in `versions/{version}.json`.

```jsonc
// version.json
[
  { "version": "1.0.0", "path": "versions/1.0.0.json" },
  { "version": "1.1.0", "path": "versions/1.1.0.json" }
]
```

```jsonc
// versions/1.1.0.json (example with every key)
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
  "description": ["Improved search."],
  "newFeatures": ["Added dark mode."],
  "changedFeatures": ["The list is now sorted newest first."],
  "deletedFeatures": ["Removed the old dashboard."],
  "notice": ["The service will be unavailable on 12/20 from 02:00 to 04:00."],
  "security": ["Fixed a vulnerability in a dependency."],
  "futurePlans": ["Notifications are planned for the next release."],
  "note": ["Please send feedback via the contact form."]
}
```

### 4. View release notes

[http://localhost/version](http://localhost/version)
*Replace `http://localhost` with your own domain.

- `/version` : list of release notes
- `/version/{version}` : details of each version

### 5. Editor

Edit release notes in the browser at `/versioning/editor` (the prefix can be changed with `editor_prefix`).

The editor is available **only when the application environment is `local`** (enforced by `VersioningEditorMiddleware`); otherwise the routes are not registered and return 404.
To use it elsewhere, replace `editor_web_middleware` in the config with your own middleware (authentication / authorization).

```php
// config/versioning.php
"editor_web_middleware" => [
    "web",
    "auth",
    "can:edit-release-notes", // any authorization
],
```

## Faster production reads (DB cache, optional)

Keep authoring release notes in `version.json` locally and track it in Git. In production you can load them into a DB table that is used as a **read-only cache** (off by default: files are read directly).

```bash
# 1. Publish and run the migration (the table is never created automatically)
php artisan vendor:publish --tag=LaravelVersioning-migrations
php artisan migrate

# 2. Enable it in config/versioning.php (or VERSIONING_STORAGE=database in .env)
#    "storage" => "database"

# 3. Import version.json into the DB (idempotent: replaces all rows)
php artisan versioning:import
```

- `versioning:import` is meant for deploy hooks (run it after `migrate`). `--if-empty` imports only when the table has no rows.
- In database mode, an empty table is filled from `version.json` on first access. If the table is not migrated yet, files are read instead, so pages keep working.
- `/version` and `/version/{version}` are served from the DB (draft / scheduled publishing still apply).
- The editor (`/versioning/editor`) and `versioning:make` always write to **files only**. Run `versioning:import` to reflect changes in the DB.
- Change the table / connection with `database.table` / `database.connection` (`VERSIONING_DB_CONNECTION`).

## Markdown

Markdown can be used in every field (`description`, `newFeatures`, ...). Each bullet supports inline syntax (bold, italic, `code`, links, images); `note` also supports block syntax such as paragraphs and lists.

- Raw HTML is stripped and dangerous links such as `javascript:` are neutralized (`league/commonmark`, bundled with Laravel).
- Existing plain-text data is displayed as before.
- Set `markdown` to `false` in `config/versioning.php` to render everything as plain text (default `true`).

## API

A read-only JSON API returns release notes (drafts and not-yet-published versions are excluded).

| Method | Path | Description |
| --- | --- | --- |
| GET | `/api/version` | List, newest first. `?per_page=` (default 15, max 100), `?page=` |
| GET | `/api/version/latest` | Latest published version |
| GET | `/api/version/{version}` | One version |

- The list returns `data` / `links` / `meta`; detail and `latest` return `{ "data": { ... } }`. A missing version returns `404 {"message": "Not Found"}`.
- Keys match `version.json`; `authors`, `url` and list items are always arrays. Keys in `except` are omitted.
- Config: `api_enabled` (default `true`), `api_prefix` (default `api/version`), `api_middleware`, `api_cache_max_age`.
- Caching: successful responses get `Cache-Control: public, max-age={api_cache_max_age}` (default 60s) and an `ETag`; a matching `If-None-Match` returns `304`. Set `api_cache_max_age` to `null` to disable.
- CORS: to call the API from other sites, add `api/version/*` to `paths` in your app's `config/cors.php`.
- The editor API (`editor_api_middleware`) is reserved for the future and not provided.

## Atom feed

Published release notes are served as an Atom feed (drafts and scheduled versions are excluded). The `/version` page also outputs `<link rel="alternate" type="application/atom+xml">` for feed readers.

- URL: `GET /version/feed` (uses `web_middleware`, `Content-Type: application/atom+xml; charset=utf-8`)
- Entries: title = version, link = `version.show`, updated = `releaseDate`, body = each item (Markdown rendered safely). Keys in `except` are omitted.
- Config: `feed_enabled` (default `true`; `false` returns 404 and drops the `<link>`), `feed_limit` (default 20), `feed_title` / `feed_description` (`null` = default title), `feed_cache_max_age` (`Cache-Control` / `ETag`; `null` disables).

## Configuration

Publish the config, views and language files to customize them.

```bash
php artisan vendor:publish --tag=LaravelVersioning-config
php artisan vendor:publish --tag=LaravelVersioning-views
php artisan vendor:publish --tag=LaravelVersioning-lang
```

| Published to | Contents |
| --- | --- |
| `config/versioning.php` | Middleware, hidden keys (`except`), list view (`list_view`), editor prefix, Markdown on/off (`markdown`) |
| `resources/views/vendor/LaravelVersioning` | Views |
| `resources/lang/vendor/LaravelVersioning` | Language files (en / ja) |

`list_view` accepts `version-list` or `version-with-detail`.

Keys listed in `except` are not shown.

```php
"except" => [
    "authors",
    "futurePlans",
],
```

## GitHub Actions Release

The `.github/workflows/release.yml` placed by `versioning:install` creates a GitHub Release tagged `v{version}` for the latest version when `version.json` is pushed to `main` or the workflow is run manually. After adding a release note, commit `version.json` and push it to `main`. Drafts (`draft`) and versions before their `publishAt` are not released; the latest *published* version is used. The workflow also runs hourly and, once a scheduled time (UTC) has passed, creates the release for any version that has no tag yet.

## Contributing

Issues (bug reports, feature suggestions) and pull requests are welcome. See [CONTRIBUTING.md](./CONTRIBUTING.md) for how to set up the development environment.

## License

See [LICENSE](./LICENSE).

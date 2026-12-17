<?php

namespace ikepu_tp\LaravelVersioning\app\Services;

use Carbon\Carbon;
use Exception;
use Throwable;

class VersionFileService extends Service
{
    public const LIST_VIEWS = ["version-list", "version-with-detail"];

    public static function saveVersions(array $versions): void
    {
        self::saveJson(base_path("version.json"), $versions);
    }

    public static function getVersions(): array
    {
        return self::getJson(base_path("version.json"));
    }

    /**
     * Versions for display, newest first.
     * `getVersions()` keeps the file order, which is what generate/save rely on.
     */
    public static function getVersionsNewestFirst(): array
    {
        return array_reverse(self::getVersions());
    }

    /**
     * `version.json` for the public pages: an empty list when the file does not exist yet
     * (e.g. `versioning:install` was not run or the file is not deployed), instead of a 500 error.
     *
     * @return array<int, array<string, mixed>>
     */
    protected static function getVersionsForRead(): array
    {
        if (!file_exists(base_path("version.json"))) return [];
        return self::getVersions();
    }

    /**
     * Find a release note by version.
     * Prefers `versions/{version}.json`, then falls back to the entry in `version.json`.
     *
     * @return array<string, mixed>|null
     */
    public static function findVersion(string $version): ?array
    {
        try {
            return self::getJson(base_path("versions/{$version}.json"));
        } catch (Exception $e) {
            foreach (self::getVersionsForRead() as $ver) {
                if (($ver["version"] ?? null) === $version) return $ver;
            }
        }
        return null;
    }

    /**
     * Resolve a `version.json` entry into the full release note
     * (entries may only hold a `path` to `versions/{version}.json`).
     *
     * @return array<string, mixed>
     */
    public static function resolveEntry(array $entry): array
    {
        if (isset($entry["path"])) {
            try {
                return self::getJson(base_path($entry["path"]));
            } catch (Exception $e) {
                return $entry;
            }
        }
        return $entry;
    }

    /**
     * Is the release note visible to general users?
     * Not published when `draft` is true or `publishAt` is still in the future.
     * Notes without these keys are published (backward compatible).
     * `publishAt` is interpreted in `config('app.timezone')`.
     */
    public static function isPublished(array $note, ?Carbon $now = null): bool
    {
        return self::publishState($note, $now) === "published";
    }

    /**
     * @return "published"|"scheduled"|"draft"
     */
    public static function publishState(array $note, ?Carbon $now = null): string
    {
        if (filter_var($note["draft"] ?? false, FILTER_VALIDATE_BOOLEAN)) return "draft";

        $publishAt = $note["publishAt"] ?? null;
        if ($publishAt === null || $publishAt === "") return "published";

        $tz = config("app.timezone", "UTC");
        try {
            $at = Carbon::parse($publishAt, $tz);
        } catch (Throwable $e) {
            return "published";
        }
        $now = ($now ?? Carbon::now($tz));
        return $at->greaterThan($now) ? "scheduled" : "published";
    }

    /**
     * Published release notes (full notes), newest first.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function getPublishedVersionsNewestFirst(): array
    {
        $notes = self::getResolvedNewestFirst();
        return array_values(array_filter($notes, fn($note) => self::isPublished($note)));
    }

    /**
     * Latest published release note, or null.
     *
     * @return array<string, mixed>|null
     */
    public static function getLatestPublishedVersion(): ?array
    {
        return self::getPublishedVersionsNewestFirst()[0] ?? null;
    }

    /**
     * Like `findVersion()`, but null for drafts and scheduled versions.
     *
     * @return array<string, mixed>|null
     */
    public static function findPublishedVersion(string $version): ?array
    {
        $json = self::findStoredVersion($version);
        return ($json !== null && self::isPublished($json)) ? $json : null;
    }

    /**
     * Full release notes for display, newest first.
     * Reads the DB cache when `versioning.storage` is "database" and the table is usable,
     * otherwise `version.json`.
     *
     * @return array<int, array<string, mixed>>
     */
    protected static function getResolvedNewestFirst(): array
    {
        if (ReleaseNoteStore::enabled() && ($notes = ReleaseNoteStore::all()) !== null) {
            return array_reverse($notes);
        }
        return array_map(fn($entry) => self::resolveEntry($entry), array_reverse(self::getVersionsForRead()));
    }

    /**
     * Find a note on the read path (DB cache in database mode, falling back to files).
     *
     * @return array<string, mixed>|null
     */
    protected static function findStoredVersion(string $version): ?array
    {
        if (ReleaseNoteStore::enabled() && ($notes = ReleaseNoteStore::all()) !== null) {
            foreach ($notes as $note) {
                if (($note["version"] ?? null) === $version) return $note;
            }
            return null;
        }
        return self::findVersion($version);
    }

    /**
     * Resolve the configured list view name.
     */
    public static function listView(): string
    {
        $view = config("versioning.list_view");
        return in_array($view, self::LIST_VIEWS, true) ? $view : self::LIST_VIEWS[0];
    }

    public static function getJson(string $path): array
    {
        if (!file_exists($path)) throw new Exception("Could not find `{$path}`");

        $json = json_decode(file_get_contents($path), true);
        if (!is_array($json)) throw new Exception("`{$path}` is not valid JSON: " . json_last_error_msg());
        return $json;
    }

    public static function saveJson(string $path, array $json): void
    {
        file_put_contents(
            $path,
            json_encode($json, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL
        );
    }
}
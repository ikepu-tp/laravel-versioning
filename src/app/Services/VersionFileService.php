<?php

namespace ikepu_tp\LaravelVersioning\app\Services;

use Exception;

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
            foreach (self::getVersions() as $ver) {
                if (($ver["version"] ?? null) === $version) return $ver;
            }
        }
        return null;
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

        $file = file_get_contents($path);
        return json_decode($file, true);
    }

    public static function saveJson(string $path, array $json): void
    {
        file_put_contents(
            $path,
            json_encode($json, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL
        );
    }
}
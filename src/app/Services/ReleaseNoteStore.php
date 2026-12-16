<?php

namespace ikepu_tp\LaravelVersioning\app\Services;

use Illuminate\Database\ConnectionInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Read-only DB cache of the release notes.
 * `version.json` stays the source of truth; the table is filled by `versioning:import`.
 */
class ReleaseNoteStore extends Service
{
    public static function enabled(): bool
    {
        return config("versioning.storage", "file") === "database";
    }

    public static function table(): string
    {
        return (string) config("versioning.database.table", "versioning_release_notes");
    }

    protected static function connection(): ConnectionInterface
    {
        return DB::connection(config("versioning.database.connection"));
    }

    public static function tableExists(): bool
    {
        return Schema::connection(config("versioning.database.connection"))->hasTable(self::table());
    }

    public static function hasRows(): bool
    {
        return self::connection()->table(self::table())->exists();
    }

    /**
     * Replace the table contents with the notes in `version.json` (idempotent).
     *
     * @return int number of imported release notes
     */
    public static function import(): int
    {
        $now = now();
        $rows = [];
        foreach (array_values(VersionFileService::getVersions()) as $i => $entry) {
            $note = VersionFileService::resolveEntry($entry);
            if (!isset($note["version"])) continue;
            $rows[$note["version"]] = [
                "version" => (string) $note["version"],
                "position" => $i,
                "data" => json_encode($note, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                "created_at" => $now,
                "updated_at" => $now,
            ];
        }

        $conn = self::connection();
        $conn->transaction(function () use ($conn, $rows) {
            $conn->table(self::table())->delete();
            foreach (array_chunk(array_values($rows), 100) as $chunk) {
                $conn->table(self::table())->insert($chunk);
            }
        });
        return count($rows);
    }

    /**
     * Release notes in `version.json` order, or null when the DB cannot be used
     * (table not migrated yet, or `version.json` missing while the table is empty).
     * An empty table is filled from `version.json` first.
     *
     * @return array<int, array<string, mixed>>|null
     */
    public static function all(): ?array
    {
        if (!self::tableExists()) return null;

        $conn = self::connection();
        if (!self::hasRows()) {
            try {
                self::import();
            } catch (\Throwable $e) {
                return null;
            }
        }

        return $conn->table(self::table())->orderBy("position")->pluck("data")
            ->map(fn($json) => json_decode($json, true))
            ->all();
    }
}

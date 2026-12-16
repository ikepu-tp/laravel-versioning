<?php

namespace ikepu_tp\LaravelVersioning\app\Services;

use DateTime;

/**
 * Normalize a stored release note into the shape the editor form expects.
 */
class ReleaseNoteFormatter extends Service
{
    public const LIST_KEYS = [
        "description",
        "newFeatures",
        "changedFeatures",
        "deletedFeatures",
        "notice",
        "security",
        "futurePlans",
        "note",
    ];

    /**
     * @param array<string, mixed> $json
     * @param array<string, int> $add number of blank inputs to append per key
     * @return array<string, mixed>
     */
    public static function forEdit(array $json, array $add = []): array
    {
        foreach (["releaseDate", "createdDate"] as $key) {
            if (!is_null($json[$key] ?? null)) $json[$key] = (new DateTime($json[$key]))->format("Y-m-d");
        }

        $json["draft"] = filter_var($json["draft"] ?? false, FILTER_VALIDATE_BOOLEAN);
        if (!empty($json["publishAt"])) {
            $json["publishAt"] = (new DateTime($json["publishAt"]))->format("Y-m-d\\TH:i");
        } else {
            $json["publishAt"] = null;
        }

        $json = self::normalize($json);

        foreach ($add as $key => $count) {
            if ($count === 0) continue;
            for ($i = 0; $i < $count; ++$i) {
                $json[$key][] = $key === "authors"
                    ? ["name" => "", "homepage" => "", "email" => ""]
                    : "";
            }
        }

        return $json;
    }

    /**
     * Normalize a stored release note for the API: same shape as `version.json`
     * with `authors` / `url` / list keys always present as arrays.
     *
     * @param array<string, mixed> $json
     * @return array<string, mixed>
     */
    public static function forApi(array $json): array
    {
        unset($json["path"]);
        $json = self::normalize($json);
        unset($json["Author"]);
        return $json;
    }

    /**
     * @param array<string, mixed> $json
     * @return array<string, mixed>
     */
    private static function normalize(array $json): array
    {
        if (isset($json["Author"])) $json["authors"] = $json["Author"];
        $authors = $json["authors"] ?? null;
        if (is_string($authors)) $authors = [["name" => $authors]];
        $json["authors"] = $authors ?? [];

        $url = $json["url"] ?? null;
        if (is_string($url)) $url = [$url];
        $json["url"] = $url ?? [];

        foreach (self::LIST_KEYS as $key) {
            $json[$key] = $json[$key] ?? [];
        }

        return $json;
    }
}

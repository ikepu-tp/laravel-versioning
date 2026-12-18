<?php

namespace ikepu_tp\LaravelVersioning\app\Services;

use Carbon\Carbon;
use Throwable;

/**
 * Build the Atom feed of published release notes.
 *
 * Drafts / scheduled versions are never included, keys in `versioning.except` are omitted,
 * and every text is XML-escaped (item bodies are Markdown rendered safely, then escaped as `type="html"`).
 */
class FeedService extends Service
{
    /** Body sections in display order (translation key = config key). */
    public const SECTIONS = [
        "description",
        "newFeatures",
        "changedFeatures",
        "deletedFeatures",
        "notice",
        "security",
        "futurePlans",
        "note",
    ];

    public static function enabled(): bool
    {
        return (bool) config("versioning.feed_enabled", true);
    }

    public static function limit(): int
    {
        return max(1, (int) config("versioning.feed_limit", 20));
    }

    public static function feedUrl(): string
    {
        return route("version.feed");
    }

    public static function title(): string
    {
        $title = config("versioning.feed_title");
        if (is_string($title) && $title !== "") return $title;
        return __("versioning::versioning.history") . " - " . config("app.name", "Laravel");
    }

    public static function render(): string
    {
        $notes = array_slice(VersionFileService::getPublishedVersionsNewestFirst(), 0, self::limit());
        $entries = array_map(fn(array $note) => self::entry(ReleaseNoteFormatter::forApi($note)), $notes);

        $updated = array_reduce($entries, fn(?Carbon $max, array $e) => ($max === null || $e["updated"]->greaterThan($max)) ? $e["updated"] : $max);
        $updated ??= Carbon::now(config("app.timezone", "UTC"));

        $xml = '<?xml version="1.0" encoding="utf-8"?>' . "\n";
        $xml .= '<feed xmlns="http://www.w3.org/2005/Atom" xml:lang="' . self::x(str_replace("_", "-", app()->getLocale())) . '">' . "\n";
        $xml .= "  <title>" . self::x(self::title()) . "</title>\n";
        $subtitle = config("versioning.feed_description");
        if (is_string($subtitle) && $subtitle !== "") $xml .= "  <subtitle>" . self::x($subtitle) . "</subtitle>\n";
        $xml .= '  <id>' . self::x(route("version.index")) . "</id>\n";
        $xml .= '  <link rel="self" type="application/atom+xml" href="' . self::x(self::feedUrl()) . '"/>' . "\n";
        $xml .= '  <link rel="alternate" type="text/html" href="' . self::x(route("version.index")) . '"/>' . "\n";
        $xml .= "  <updated>" . $updated->toAtomString() . "</updated>\n";

        foreach ($entries as $e) {
            $xml .= "  <entry>\n";
            $xml .= "    <title>" . self::x($e["title"]) . "</title>\n";
            $xml .= "    <id>" . self::x($e["link"]) . "</id>\n";
            $xml .= '    <link rel="alternate" type="text/html" href="' . self::x($e["link"]) . '"/>' . "\n";
            $xml .= "    <updated>" . $e["updated"]->toAtomString() . "</updated>\n";
            foreach ($e["authors"] as $author) {
                $xml .= "    <author><name>" . self::x($author) . "</name></author>\n";
            }
            $xml .= '    <content type="html">' . self::x($e["content"]) . "</content>\n";
            $xml .= "  </entry>\n";
        }

        return $xml . "</feed>\n";
    }

    /**
     * @param array<string, mixed> $note normalized by ReleaseNoteFormatter::forApi()
     * @return array{title: string, link: string, updated: Carbon, authors: array<int, string>, content: string}
     */
    private static function entry(array $note): array
    {
        $except = (array) config("versioning.except", []);
        $version = (string) ($note["version"] ?? "");

        $authors = [];
        if (!in_array("author", $except, true)) {
            foreach ((array) $note["authors"] as $author) {
                $name = is_array($author) ? ($author["name"] ?? "") : $author;
                if (is_scalar($name) && (string) $name !== "") $authors[] = (string) $name;
            }
        }

        return [
            "title" => $version,
            "link" => route("version.show", ["version" => $version]),
            "updated" => self::date($note),
            "authors" => $authors,
            "content" => self::content($note, $except),
        ];
    }

    /**
     * @param array<string, mixed> $note
     * @param array<int, string> $except
     */
    private static function content(array $note, array $except): string
    {
        $html = "";
        foreach (self::SECTIONS as $key) {
            if (in_array($key, $except, true)) continue;
            $items = array_filter((array) ($note[$key] ?? []), fn($item) => is_scalar($item) && trim((string) $item) !== "");
            if (!$items) continue;

            if ($key !== "description") $html .= "<h3>" . e(__("versioning::versioning.{$key}")) . "</h3>";
            $html .= "<ul>";
            foreach ($items as $item) {
                $html .= "<li>" . MarkdownService::render($item) . "</li>";
            }
            $html .= "</ul>";
        }
        return $html;
    }

    /** @param array<string, mixed> $note */
    private static function date(array $note): Carbon
    {
        $tz = config("app.timezone", "UTC");
        foreach (["releaseDate", "createdDate"] as $key) {
            if (empty($note[$key])) continue;
            try {
                return Carbon::parse($note[$key], $tz)->startOfDay();
            } catch (Throwable $e) {
                continue;
            }
        }
        return Carbon::createFromTimestamp(0, $tz);
    }

    /** XML-escape, dropping characters that are invalid in XML 1.0. */
    private static function x(string $text): string
    {
        $text = preg_replace('/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u', "", $text) ?? "";
        return htmlspecialchars($text, ENT_QUOTES | ENT_XML1, "UTF-8");
    }
}

<?php

namespace ikepu_tp\LaravelVersioning\Tests\Unit;

use ikepu_tp\LaravelVersioning\app\Services\ReleaseNoteFormatter;
use PHPUnit\Framework\TestCase;

class ReleaseNoteFormatterTest extends TestCase
{
    public function test_dates_are_normalized_for_date_inputs(): void
    {
        $r = ReleaseNoteFormatter::forEdit(["releaseDate" => "2026/01/02", "createdDate" => "2025-12-31"]);

        $this->assertSame("2026-01-02", $r["releaseDate"]);
        $this->assertSame("2025-12-31", $r["createdDate"]);
    }

    public function test_missing_lists_become_empty_arrays(): void
    {
        $r = ReleaseNoteFormatter::forEdit(["version" => "1.0.0"]);

        foreach (ReleaseNoteFormatter::LIST_KEYS as $key) {
            $this->assertSame([], $r[$key]);
        }
        $this->assertSame([], $r["authors"]);
        $this->assertSame([], $r["url"]);
    }

    public function test_string_author_and_url_are_wrapped(): void
    {
        $r = ReleaseNoteFormatter::forEdit(["authors" => "alice", "url" => "https://example.com"]);

        $this->assertSame([["name" => "alice"]], $r["authors"]);
        $this->assertSame(["https://example.com"], $r["url"]);
    }

    public function test_legacy_author_key_is_used(): void
    {
        $r = ReleaseNoteFormatter::forEdit(["Author" => [["name" => "bob"]]]);

        $this->assertSame([["name" => "bob"]], $r["authors"]);
    }

    public function test_blank_inputs_are_appended(): void
    {
        $r = ReleaseNoteFormatter::forEdit(
            ["note" => ["x"]],
            ["note" => 2, "authors" => 1, "url" => 0]
        );

        $this->assertSame(["x", "", ""], $r["note"]);
        $this->assertSame([["name" => "", "homepage" => "", "email" => ""]], $r["authors"]);
        $this->assertSame([], $r["url"]);
    }
}

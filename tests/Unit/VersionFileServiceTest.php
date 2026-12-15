<?php

namespace ikepu_tp\LaravelVersioning\Tests\Unit;

use Exception;
use ikepu_tp\LaravelVersioning\app\Services\VersionFileService;
use ikepu_tp\LaravelVersioning\Tests\TestCase;

class VersionFileServiceTest extends TestCase
{
    public function test_newest_first_reverses_file_order_without_changing_it(): void
    {
        $versions = [["version" => "1.0.0"], ["version" => "1.1.0"]];
        VersionFileService::saveVersions($versions);

        $this->assertSame(array_reverse($versions), VersionFileService::getVersionsNewestFirst());
        $this->assertSame($versions, VersionFileService::getVersions());
    }

    public function test_save_and_get_versions_roundtrip(): void
    {
        $versions = [["version" => "1.0.0", "path" => "versions/1.0.0.json", "note" => ["日本語/slash"]]];
        VersionFileService::saveVersions($versions);

        $this->assertSame($versions, VersionFileService::getVersions());
        $raw = file_get_contents(base_path('version.json'));
        $this->assertStringContainsString('日本語/slash', $raw); // unescaped unicode & slashes
        $this->assertStringEndsWith(PHP_EOL, $raw);
    }

    public function test_get_json_throws_when_file_is_missing(): void
    {
        $this->expectException(Exception::class);
        VersionFileService::getJson(base_path('nope.json'));
    }

    public function test_find_version_prefers_individual_file(): void
    {
        $this->seedVersions([["version" => "1.0.0", "description" => ["from list"]]]);
        mkdir(base_path('versions'));
        VersionFileService::saveJson(base_path('versions/1.0.0.json'), ["version" => "1.0.0", "description" => ["from file"]]);

        $this->assertSame(["from file"], VersionFileService::findVersion("1.0.0")["description"]);
    }

    public function test_find_version_falls_back_to_list_entry(): void
    {
        $this->seedVersions([["version" => "1.0.0", "description" => ["from list"]]]);

        $this->assertSame(["from list"], VersionFileService::findVersion("1.0.0")["description"]);
    }

    public function test_find_version_returns_null_when_unknown(): void
    {
        $this->seedVersions([["version" => "1.0.0"]]);

        $this->assertNull(VersionFileService::findVersion("9.9.9"));
    }

    public function test_list_view_uses_config_and_falls_back_for_invalid_value(): void
    {
        config(["versioning.list_view" => "version-with-detail"]);
        $this->assertSame("version-with-detail", VersionFileService::listView());

        config(["versioning.list_view" => "unknown"]);
        $this->assertSame("version-list", VersionFileService::listView());
    }
}

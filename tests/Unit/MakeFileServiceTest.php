<?php

namespace ikepu_tp\LaravelVersioning\Tests\Unit;

use Exception;
use ikepu_tp\LaravelVersioning\app\Services\MakeFileService;
use ikepu_tp\LaravelVersioning\app\Services\VersionFileService;
use ikepu_tp\LaravelVersioning\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class MakeFileServiceTest extends TestCase
{
    public static function bumpProvider(): array
    {
        return [
            "major" => ["major", "1.2.3", "2.0.0"],
            "minor" => ["minor", "1.2.3", "1.3.0"],
            "patch" => ["patch", "1.2.3", "1.2.4"],
            "v prefix is stripped" => ["patch", "v1.2.3", "1.2.4"],
            "short version is padded" => ["minor", "1.2", "1.3.0"],
            "double digit" => ["patch", "1.9.9", "1.9.10"],
        ];
    }

    #[DataProvider('bumpProvider')]
    public function test_generate_version_increments(string $type, string $prev, string $expected): void
    {
        $this->assertSame($expected, (new MakeFileService)->generateVersion($type, $prev));
    }

    public function test_generate_version_starts_from_zero_without_history(): void
    {
        $this->seedVersions([]);
        $this->assertSame("0.0.1", (new MakeFileService)->generateVersion("patch"));
    }

    public function test_generate_version_uses_last_registered_version(): void
    {
        $this->seedVersions([["version" => "1.0.0"], ["version" => "1.4.2"]]);
        $this->assertSame("1.5.0", (new MakeFileService)->generateVersion("minor"));
    }

    public function test_generate_version_rejects_invalid_type(): void
    {
        $this->expectException(Exception::class);
        (new MakeFileService)->generateVersion("huge", "1.0.0");
    }

    public function test_generate_requires_release_note(): void
    {
        $this->expectException(Exception::class);
        (new MakeFileService)->generate();
    }

    public function test_generate_writes_version_file_and_registers_it(): void
    {
        $this->seedVersions([["version" => "1.0.0", "path" => "versions/1.0.0.json"]]);

        $service = new MakeFileService;
        $service->generateReleaseNote(
            $service->generateVersion("minor"),
            "2026/01/01",
            "2026/01/01",
            [["name" => "tester"]],
            null,
            ["desc"],
        );
        $service->generate();

        $this->assertFileExists(base_path('versions/1.1.0.json'));
        $note = VersionFileService::getJson(base_path('versions/1.1.0.json'));
        $this->assertSame("1.1.0", $note["version"]);
        $this->assertSame(["desc"], $note["description"]);
        $this->assertSame([["name" => "tester"]], $note["authors"]);

        $list = VersionFileService::getVersions();
        $this->assertCount(2, $list);
        $this->assertSame(["version" => "1.1.0", "path" => "versions/1.1.0.json"], $list[1]);
    }

    public function test_update_overwrites_file_without_touching_the_list(): void
    {
        $this->seedVersions([["version" => "1.0.0", "path" => "versions/1.0.0.json"]]);
        mkdir(base_path('versions'));

        $service = new MakeFileService;
        $service->generateReleaseNote("1.0.0", null, null, null, null, ["updated"]);
        $service->update();

        $this->assertSame(["updated"], VersionFileService::getJson(base_path('versions/1.0.0.json'))["description"]);
        $this->assertCount(1, VersionFileService::getVersions());
    }

    public function test_generate_release_note_defaults_dates_to_today(): void
    {
        $note = (new MakeFileService)->generateReleaseNote("1.0.0");

        $this->assertSame(now()->format('Y/m/d'), $note["releaseDate"]);
        $this->assertSame(now()->format('Y/m/d'), $note["createdDate"]);
    }
}

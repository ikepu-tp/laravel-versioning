<?php

namespace ikepu_tp\LaravelVersioning\Tests\Feature;

use ikepu_tp\LaravelVersioning\app\Services\VersionFileService;
use ikepu_tp\LaravelVersioning\Tests\TestCase;

class CommandsTest extends TestCase
{
    public function test_install_creates_files(): void
    {
        $this->artisan('versioning:install')->assertSuccessful();

        $this->assertFileExists(base_path('version.json'));
        $this->assertFileExists(base_path('.github/workflows/release.yml'));
        $this->assertDirectoryExists(base_path('versions'));
    }

    public function test_install_does_not_overwrite_when_declined(): void
    {
        $this->seedVersions([["version" => "5.0.0"]]);

        $this->artisan('versioning:install')
            ->expectsConfirmation($this->existsQuestion('version.json'), 'no')
            ->assertSuccessful();

        $this->assertSame("5.0.0", VersionFileService::getVersions()[0]["version"]);
    }

    public function test_make_with_patch_option_creates_next_version(): void
    {
        config(["versioning.except" => [
            "author", "url", "description", "newFeatures", "changedFeatures",
            "deletedFeatures", "notice", "security", "futurePlans", "note", "draft", "publishAt",
        ]]);
        $this->seedVersions([["version" => "1.2.3", "path" => "versions/1.2.3.json"]]);

        $this->artisan('versioning:make', ['--patch' => true])
            ->expectsQuestion('When will you release?', '2026/05/05')
            ->assertSuccessful();

        $note = VersionFileService::getJson(base_path('versions/1.2.4.json'));
        $this->assertSame("1.2.4", $note["version"]);
        $this->assertSame("2026/05/05", $note["releaseDate"]);
        $this->assertSame("1.2.4", VersionFileService::getVersions()[1]["version"]);
    }

    public function test_make_collects_answers(): void
    {
        config(["versioning.except" => [
            "author", "url", "newFeatures", "changedFeatures",
            "deletedFeatures", "notice", "security", "futurePlans", "note", "draft", "publishAt",
        ]]);
        $this->seedVersions([]);

        $this->artisan('versioning:make', ['--major' => true])
            ->expectsQuestion('When will you release?', '2026/05/05')
            ->expectsQuestion("What's description of changes, etc.? ", 'first change')
            ->expectsConfirmation('Do you have anything else?', 'no')
            ->assertSuccessful();

        $note = VersionFileService::getJson(base_path('versions/1.0.0.json'));
        $this->assertSame(["first change"], $note["description"]);
    }

    public function test_make_asks_draft_and_publish_at(): void
    {
        config(["versioning.except" => [
            "author", "url", "description", "newFeatures", "changedFeatures",
            "deletedFeatures", "notice", "security", "futurePlans", "note",
        ]]);
        $this->seedVersions([]);

        $this->artisan('versioning:make', ['--major' => true])
            ->expectsQuestion('When will you release?', '2026/05/05')
            ->expectsConfirmation('Save as a draft (hidden from users)?', 'yes')
            ->expectsQuestion('When to publish? (e.g. 2026/05/05 10:00, leave empty to publish immediately)', '2026/05/05 10:30')
            ->assertSuccessful();

        $note = VersionFileService::getJson(base_path('versions/1.0.0.json'));
        $this->assertTrue($note["draft"]);
        $this->assertSame("2026/05/05 10:30", $note["publishAt"]);
    }

    private function existsQuestion(string $file): string
    {
        // mirrors InstallCommand::basePath(), which is not normalized
        $path = dirname(__DIR__, 2) . "/src/app/Console/Commands/../../../{$file}";
        return "{$path} exists. Do you want to overwrite?";
    }
}

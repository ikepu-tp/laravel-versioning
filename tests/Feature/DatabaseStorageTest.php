<?php

namespace ikepu_tp\LaravelVersioning\Tests\Feature;

use ikepu_tp\LaravelVersioning\app\Services\ReleaseNoteStore;
use ikepu_tp\LaravelVersioning\app\Services\VersionFileService;
use ikepu_tp\LaravelVersioning\Tests\TestCase;
use Illuminate\Support\Facades\DB;

class DatabaseStorageTest extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']);
    }

    private function migrate(): void
    {
        (require __DIR__ . '/../../src/database/migrations/create_versioning_release_notes_table.php.stub')->up();
    }

    private function seedFiles(): void
    {
        $this->seedVersions([
            ["version" => "1.0.0", "path" => "versions/1.0.0.json"],
            ["version" => "1.1.0", "path" => "versions/1.1.0.json"],
        ]);
        mkdir(base_path('versions'));
        VersionFileService::saveJson(base_path('versions/1.0.0.json'), $this->note("1.0.0", ["description" => ["old"]]));
        VersionFileService::saveJson(base_path('versions/1.1.0.json'), $this->note("1.1.0", ["description" => ["日本語"]]));
    }

    public function test_file_mode_is_default_and_ignores_the_table(): void
    {
        $this->migrate();
        $this->seedFiles();

        $this->get('/version/1.1.0')->assertOk()->assertSee('日本語');
        $this->assertSame(0, DB::table('versioning_release_notes')->count());
    }

    public function test_import_command_fails_without_table(): void
    {
        $this->seedFiles();
        $this->artisan('versioning:import')->assertFailed();
    }

    public function test_import_is_idempotent_and_replaces(): void
    {
        $this->migrate();
        $this->seedFiles();

        $this->artisan('versioning:import')->assertSuccessful();
        $this->artisan('versioning:import')->assertSuccessful();
        $this->assertSame(2, DB::table('versioning_release_notes')->count());

        VersionFileService::saveJson(base_path('versions/1.1.0.json'), $this->note("1.1.0", ["description" => ["changed"]]));
        $this->artisan('versioning:import')->assertSuccessful();
        $this->assertSame(2, DB::table('versioning_release_notes')->count());
        $this->assertSame(["changed"], ReleaseNoteStore::all()[1]["description"]);
    }

    public function test_import_if_empty_skips_when_filled(): void
    {
        $this->migrate();
        $this->seedFiles();
        $this->artisan('versioning:import')->assertSuccessful();
        VersionFileService::saveJson(base_path('versions/1.1.0.json'), $this->note("1.1.0", ["description" => ["changed"]]));

        $this->artisan('versioning:import', ['--if-empty' => true])->assertSuccessful();
        $this->assertSame(["日本語"], ReleaseNoteStore::all()[1]["description"]);
    }

    public function test_database_mode_reads_from_table_and_files_are_not_needed(): void
    {
        config(['versioning.storage' => 'database']);
        $this->migrate();
        $this->seedFiles();
        $this->artisan('versioning:import')->assertSuccessful();
        @unlink(base_path('version.json'));

        $this->get('/version/1.1.0')->assertOk()->assertSee('日本語');
        $this->get('/version/1.0.0')->assertOk()->assertSee('old');
        $this->get('/version')->assertOk()->assertSee('1.1.0');
        $this->get('/version/9.9.9')->assertNotFound();
        $this->assertSame("1.1.0", VersionFileService::getLatestPublishedVersion()["version"]);
    }

    public function test_database_mode_imports_automatically_when_table_is_empty(): void
    {
        config(['versioning.storage' => 'database']);
        $this->migrate();
        $this->seedFiles();

        $this->get('/version/1.1.0')->assertOk()->assertSee('日本語');
        $this->assertSame(2, DB::table('versioning_release_notes')->count());
    }

    public function test_database_mode_falls_back_to_files_when_table_is_missing(): void
    {
        config(['versioning.storage' => 'database']);
        $this->seedFiles();

        $this->get('/version/1.1.0')->assertOk()->assertSee('日本語');
    }

    public function test_database_mode_still_hides_drafts(): void
    {
        config(['versioning.storage' => 'database']);
        $this->migrate();
        $this->seedVersions([["version" => "1.0.0", "path" => "versions/1.0.0.json"]]);
        mkdir(base_path('versions'));
        VersionFileService::saveJson(base_path('versions/1.0.0.json'), $this->note("1.0.0", ["draft" => true]));

        $this->get('/version/1.0.0')->assertNotFound();
    }

    public function test_editor_stays_file_based_and_shows_notice_in_database_mode(): void
    {
        config(['versioning.storage' => 'database']);
        $this->migrate();
        $this->seedFiles();

        $this->get('/versioning/editor')->assertOk()->assertSee('versioning:import');
        $this->get('/versioning/editor/1.0.0/edit')->assertOk();
    }
}

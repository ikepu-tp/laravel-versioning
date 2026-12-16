<?php

namespace ikepu_tp\LaravelVersioning\Tests\Feature;

use ikepu_tp\LaravelVersioning\app\Services\VersionFileService;
use ikepu_tp\LaravelVersioning\Tests\TestCase;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;

class EditorTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Laravel 13 renamed the CSRF middleware to PreventRequestForgery.
        $this->withoutMiddleware(array_filter([
            ValidateCsrfToken::class,
            'Illuminate\\Foundation\\Http\\Middleware\\PreventRequestForgery',
        ], fn (string $class): bool => class_exists($class)));
        $this->seedVersions([["version" => "1.0.0", "path" => "versions/1.0.0.json"]]);
        mkdir(base_path('versions'));
        file_put_contents(base_path('versions/1.0.0.json'), json_encode($this->note("1.0.0")));
    }

    public function test_editor_is_available_in_local(): void
    {
        $this->get('/versioning/editor')->assertOk();
        $this->get('/versioning/editor/create')->assertOk();
        $this->get('/versioning/editor/1.0.0/edit')->assertOk();
        $this->get('/versioning/editor/1.0.0')->assertOk();
    }

    public function test_editor_is_denied_outside_local(): void
    {
        $this->app['env'] = 'production';

        $this->get('/versioning/editor')->assertNotFound();
        $this->post('/versioning/editor', [])->assertNotFound();
        $this->assertCount(1, VersionFileService::getVersions());
    }

    public function test_public_version_page_is_available_outside_local(): void
    {
        $this->app['env'] = 'production';

        $this->get('/version')->assertOk();
    }

    public function test_store_creates_next_version_and_redirects_to_edit(): void
    {
        $response = $this->post('/versioning/editor', [
            "version_type" => "minor",
            "releaseDate" => "2026-03-03",
            "description" => ["added via editor"],
        ]);

        $response->assertRedirect(route('version.editor.edit', ['editor' => '1.1.0']));
        $this->assertSame(["added via editor"], VersionFileService::getJson(base_path('versions/1.1.0.json'))["description"]);
        $this->assertCount(2, VersionFileService::getVersions());
    }

    public function test_update_rewrites_the_version_file(): void
    {
        $this->put('/versioning/editor/1.0.0', ["note" => ["edited"]])->assertRedirect();

        $this->assertSame(["edited"], VersionFileService::getJson(base_path('versions/1.0.0.json'))["note"]);
    }

    public function test_store_rejects_invalid_input(): void
    {
        $this->post('/versioning/editor', [
            "version_type" => "huge",
            "releaseDate" => "not a date",
            "publishAt" => "not a date",
            "url" => ["not a url"],
            "description" => "not an array",
        ])->assertSessionHasErrors(["version_type", "releaseDate", "publishAt", "url.0", "description"]);

        $this->assertCount(1, VersionFileService::getVersions());
    }

    public function test_update_rejects_invalid_input_and_keeps_file(): void
    {
        $this->put('/versioning/editor/1.0.0', ["draft" => "maybe", "authors" => [["email" => "nope"]]])
            ->assertSessionHasErrors(["draft", "authors.0.email"]);
    }

    public function test_edit_unknown_version_is_404(): void
    {
        $this->get('/versioning/editor/9.9.9/edit')->assertNotFound();
    }
}

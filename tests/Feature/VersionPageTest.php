<?php

namespace ikepu_tp\LaravelVersioning\Tests\Feature;

use ikepu_tp\LaravelVersioning\Tests\TestCase;

class VersionPageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->seedVersions([
            $this->note("1.0.0", ["description" => ["first release"]]),
            $this->note("1.1.0", ["description" => ["second release"]]),
        ]);
    }

    public function test_index_lists_versions(): void
    {
        $this->get('/version')
            ->assertOk()
            ->assertSee('1.0.0')
            ->assertSee('1.1.0');
    }

    public function test_index_with_detail_view(): void
    {
        config(["versioning.list_view" => "version-with-detail"]);

        $this->get('/version')->assertOk()->assertSee('first release');
    }

    public function test_show_renders_a_version(): void
    {
        $this->get('/version/1.1.0')->assertOk()->assertSee('second release');
    }

    public function test_show_prefers_individual_file(): void
    {
        mkdir(base_path('versions'));
        file_put_contents(base_path('versions/1.0.0.json'), json_encode(
            $this->note("1.0.0", ["description" => ["from the file"]])
        ));

        $this->get('/version/1.0.0')->assertOk()->assertSee('from the file');
    }

    public function test_show_unknown_version_is_404(): void
    {
        $this->get('/version/9.9.9')->assertNotFound();
    }

    public function test_index_renders_empty_when_version_json_is_missing(): void
    {
        unlink(base_path('version.json'));

        $this->get('/version')->assertOk();
        $this->get('/version/1.0.0')->assertNotFound();
    }

    public function test_page_uses_bundled_stylesheet_not_cdn(): void
    {
        $this->get('/version')
            ->assertOk()
            ->assertDontSee('cdn.tailwindcss.com')
            ->assertSee('/version/assets/versioning.css', false);
    }

    public function test_stylesheet_is_served(): void
    {
        $res = $this->get('/version/assets/versioning.css')->assertOk();
        $this->assertStringContainsString('text/css', $res->headers->get('Content-Type'));
    }
}

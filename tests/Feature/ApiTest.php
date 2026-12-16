<?php

namespace ikepu_tp\LaravelVersioning\Tests\Feature;

use ikepu_tp\LaravelVersioning\Tests\TestCase;

class ApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->seedVersions([
            $this->note("1.0.0", ["description" => ["first"], "authors" => "ikepu"]),
            $this->note("1.1.0", ["description" => ["second"], "security" => ["fix"]]),
            $this->note("1.2.0", ["draft" => true]),
            $this->note("1.3.0", ["description" => ["third"]]),
        ]);
    }

    public function test_index_lists_published_newest_first(): void
    {
        $this->getJson('/api/version')
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonPath('data.0.version', '1.3.0')
            ->assertJsonPath('data.2.version', '1.0.0')
            ->assertJsonPath('meta.total', 3);
    }

    public function test_index_normalizes_keys(): void
    {
        $this->getJson('/api/version')
            ->assertJsonPath('data.2.authors.0.name', 'ikepu')
            ->assertJsonPath('data.2.url', [])
            ->assertJsonPath('data.2.newFeatures', []);
    }

    public function test_pagination(): void
    {
        $this->getJson('/api/version?per_page=2&page=2')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.version', '1.0.0')
            ->assertJsonPath('meta.per_page', 2)
            ->assertJsonPath('meta.last_page', 2);
    }

    public function test_per_page_is_capped(): void
    {
        $this->getJson('/api/version?per_page=9999')->assertJsonPath('meta.per_page', 100);
    }

    public function test_show(): void
    {
        $this->getJson('/api/version/1.1.0')
            ->assertOk()
            ->assertJsonPath('data.version', '1.1.0')
            ->assertJsonPath('data.description.0', 'second');
    }

    public function test_show_prefers_individual_file(): void
    {
        mkdir(base_path('versions'));
        file_put_contents(base_path('versions/1.0.0.json'), json_encode(
            $this->note("1.0.0", ["description" => ["from the file"]])
        ));

        $this->getJson('/api/version/1.0.0')->assertJsonPath('data.description.0', 'from the file');
    }

    public function test_unknown_and_draft_versions_are_404_json(): void
    {
        $this->getJson('/api/version/9.9.9')->assertNotFound()->assertExactJson(['message' => 'Not Found']);
        $this->getJson('/api/version/1.2.0')->assertNotFound();
    }

    public function test_latest(): void
    {
        $this->getJson('/api/version/latest')->assertOk()->assertJsonPath('data.version', '1.3.0');
    }

    public function test_latest_is_404_when_nothing_published(): void
    {
        $this->seedVersions([]);
        $this->getJson('/api/version/latest')->assertNotFound();
    }

    public function test_except_removes_keys(): void
    {
        config(["versioning.except" => ["security", "authors"]]);

        $this->getJson('/api/version/1.1.0')
            ->assertJsonMissingPath('data.security')
            ->assertJsonMissingPath('data.authors')
            ->assertJsonPath('data.version', '1.1.0');
        $this->getJson('/api/version')->assertJsonMissingPath('data.0.security');
    }

    public function test_cache_headers_and_etag(): void
    {
        $response = $this->getJson('/api/version/1.1.0')->assertOk();
        $this->assertStringContainsString('max-age=60', $response->headers->get('Cache-Control'));
        $etag = $response->headers->get('ETag');
        $this->assertNotEmpty($etag);

        $this->getJson('/api/version/1.1.0', ['If-None-Match' => $etag])->assertStatus(304);
    }

    public function test_cache_can_be_disabled(): void
    {
        config(["versioning.api_cache_max_age" => null]);

        $this->assertNull($this->getJson('/api/version')->headers->get('ETag'));
    }
}

<?php

namespace ikepu_tp\LaravelVersioning\Tests\Feature;

use ikepu_tp\LaravelVersioning\Tests\TestCase;

class FeedTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->seedVersions([
            $this->note("1.0.0", ["releaseDate" => "2026/01/01", "description" => ["first"], "authors" => "ikepu"]),
            $this->note("1.1.0", ["releaseDate" => "2026/02/01", "newFeatures" => ["**bold** <script>alert(1)</script> & more"], "security" => ["fix"]]),
            $this->note("1.2.0", ["draft" => true]),
            $this->note("1.3.0", ["publishAt" => "2999-01-01T00:00"]),
            $this->note("1.4.0", ["releaseDate" => "2026/03/01", "description" => ["third"]]),
        ]);
    }

    private function xml(string $body): \SimpleXMLElement
    {
        $xml = simplexml_load_string($body);
        $this->assertNotFalse($xml, 'feed is not well-formed XML');
        return $xml;
    }

    public function test_feed_is_valid_atom_with_headers(): void
    {
        $response = $this->get('/version/feed')->assertOk();
        $this->assertStringContainsString('application/atom+xml', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('utf-8', strtolower($response->headers->get('Content-Type')));
        $response->assertHeader('ETag');
        $this->assertStringContainsString('max-age=60', $response->headers->get('Cache-Control'));

        $xml = $this->xml($response->getContent());
        $this->assertSame('http://www.w3.org/2005/Atom', $xml->getNamespaces()['']);
        $this->assertSame('2026-03-01', substr((string) $xml->updated, 0, 10));
    }

    public function test_entries_newest_first_without_unpublished(): void
    {
        $xml = $this->xml($this->get('/version/feed')->getContent());
        $titles = [];
        foreach ($xml->entry as $entry) $titles[] = (string) $entry->title;

        $this->assertSame(['1.4.0', '1.1.0', '1.0.0'], $titles);
        $this->assertSame(route('version.show', ['version' => '1.4.0']), (string) $xml->entry[0]->link['href']);
    }

    public function test_body_is_escaped_and_sanitized(): void
    {
        $response = $this->get('/version/feed');
        $xml = $this->xml($response->getContent());
        $content = (string) $xml->entry[1]->content; // 1.1.0 (decoded once = HTML)

        $this->assertStringContainsString('<strong>bold</strong>', $content);
        $this->assertStringNotContainsString('<script', $content);
        $this->assertStringContainsString('&amp; more', $content);
        $this->assertStringContainsString('Security', $content);
        $this->assertSame('ikepu', (string) $xml->entry[2]->author->name);
    }

    public function test_limit(): void
    {
        config(['versioning.feed_limit' => 2]);
        $xml = $this->xml($this->get('/version/feed')->getContent());
        $this->assertCount(2, $xml->entry);
    }

    public function test_title_and_description_from_config(): void
    {
        config(['versioning.feed_title' => 'My <App> & Notes', 'versioning.feed_description' => 'Latest changes']);
        $xml = $this->xml($this->get('/version/feed')->getContent());
        $this->assertSame('My <App> & Notes', (string) $xml->title);
        $this->assertSame('Latest changes', (string) $xml->subtitle);
    }

    public function test_except_hides_keys(): void
    {
        config(['versioning.except' => ['security', 'author']]);
        $xml = $this->xml($this->get('/version/feed')->getContent());
        $this->assertStringNotContainsString('Security', (string) $xml->entry[1]->content);
        $this->assertCount(0, $xml->entry[2]->author);
    }

    public function test_conditional_request_returns_304(): void
    {
        $etag = $this->get('/version/feed')->headers->get('ETag');
        $this->get('/version/feed', ['If-None-Match' => $etag])->assertStatus(304);
    }

    public function test_empty_feed_without_version_file(): void
    {
        @unlink(base_path('version.json'));
        $xml = $this->xml($this->get('/version/feed')->assertOk()->getContent());
        $this->assertCount(0, $xml->entry);
    }

    public function test_index_page_links_to_feed(): void
    {
        $this->get('/version')->assertOk()->assertSee('<link rel="alternate" type="application/atom+xml"', false)
            ->assertSee(route('version.feed'), false);
    }

    public function test_disabled_feed_returns_404_and_no_link(): void
    {
        config(['versioning.feed_enabled' => false]);
        $this->get('/version/feed')->assertNotFound();
        $this->get('/version')->assertOk()->assertDontSee('application/atom+xml', false);
    }
}

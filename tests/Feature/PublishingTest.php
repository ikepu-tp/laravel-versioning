<?php

namespace ikepu_tp\LaravelVersioning\Tests\Feature;

use Carbon\Carbon;
use ikepu_tp\LaravelVersioning\Tests\TestCase;

class PublishingTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function seedPublishing(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-06-01 12:00:00', 'UTC'));
        $this->seedVersions([
            $this->note("1.0.0", ["description" => ["legacy public"]]),
            $this->note("1.1.0", ["description" => ["draft one"], "draft" => true]),
            $this->note("1.2.0", ["description" => ["scheduled one"], "publishAt" => "2026/06/02 00:00"]),
            $this->note("1.3.0", ["description" => ["already published"], "publishAt" => "2026/05/01 00:00"]),
        ]);
    }

    public function test_index_hides_drafts_and_scheduled_versions(): void
    {
        $this->seedPublishing();

        $this->get('/version')
            ->assertOk()
            ->assertSee('1.0.0')
            ->assertSee('1.3.0')
            ->assertDontSee('1.1.0')
            ->assertDontSee('1.2.0');
    }

    public function test_detail_of_unpublished_version_is_404(): void
    {
        $this->seedPublishing();

        $this->get('/version/1.0.0')->assertOk();
        $this->get('/version/1.3.0')->assertOk();
        $this->get('/version/1.1.0')->assertNotFound();
        $this->get('/version/1.2.0')->assertNotFound();
    }

    public function test_scheduled_version_appears_once_publish_time_arrives(): void
    {
        $this->seedPublishing();
        $this->get('/version/1.2.0')->assertNotFound();

        Carbon::setTestNow(Carbon::parse('2026-06-02 00:00:00', 'UTC'));

        $this->get('/version/1.2.0')->assertOk()->assertSee('scheduled one');
        $this->get('/version')->assertSee('1.2.0');
    }

    public function test_publish_at_uses_app_timezone(): void
    {
        config(["app.timezone" => "Asia/Tokyo"]);
        // 2026-06-01 12:00 UTC == 21:00 JST
        Carbon::setTestNow(Carbon::parse('2026-06-01 12:00:00', 'UTC'));
        $this->seedVersions([
            $this->note("1.0.0", ["publishAt" => "2026/06/01 20:59"]),
            $this->note("1.1.0", ["publishAt" => "2026/06/01 21:01"]),
        ]);

        $this->get('/version/1.0.0')->assertOk();
        $this->get('/version/1.1.0')->assertNotFound();
    }

    public function test_individual_file_state_is_honored(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-06-01 12:00:00', 'UTC'));
        $this->seedVersions([["version" => "2.0.0", "path" => "versions/2.0.0.json"]]);
        mkdir(base_path('versions'));
        file_put_contents(base_path('versions/2.0.0.json'), json_encode($this->note("2.0.0", ["draft" => true])));

        $this->get('/version')->assertDontSee('2.0.0');
        $this->get('/version/2.0.0')->assertNotFound();
    }

    public function test_editor_can_see_and_preview_drafts(): void
    {
        $this->seedPublishing();

        $this->get('/versioning/editor')
            ->assertOk()
            ->assertSee('1.1.0')
            ->assertSee('1.2.0');
        $this->get('/versioning/editor/1.1.0')->assertOk()->assertSee('draft one');
        $this->get('/versioning/editor/1.2.0')->assertOk()->assertSee('scheduled one');
    }

    public function test_editor_form_shows_publication_inputs(): void
    {
        $this->seedPublishing();

        $this->get('/versioning/editor/1.1.0/edit')
            ->assertOk()
            ->assertSee('name="draft"', false)
            ->assertSee('name="publishAt"', false);
    }

    public function test_publication_keys_are_not_rendered_on_public_pages(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-06-01 12:00:00', 'UTC'));
        $this->seedVersions([$this->note("1.0.0", ["publishAt" => "2026/05/01 00:00", "description" => ["x"]])]);

        $this->get('/version/1.0.0')->assertOk()->assertDontSee('publishAt')->assertDontSee('2026/05/01 00:00');
    }
}

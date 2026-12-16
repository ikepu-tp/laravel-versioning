<?php

namespace ikepu_tp\LaravelVersioning\Tests\Unit;

use Carbon\Carbon;
use ikepu_tp\LaravelVersioning\app\Services\MakeFileService;
use ikepu_tp\LaravelVersioning\app\Services\VersionFileService;
use ikepu_tp\LaravelVersioning\Tests\TestCase;

class PublishStateTest extends TestCase
{
    public function test_keys_absent_means_published(): void
    {
        $this->assertSame("published", VersionFileService::publishState(["version" => "1.0.0"]));
        $this->assertTrue(VersionFileService::isPublished(["draft" => false, "publishAt" => null]));
        $this->assertTrue(VersionFileService::isPublished(["publishAt" => ""]));
    }

    public function test_draft_wins_over_past_publish_at(): void
    {
        $this->assertSame("draft", VersionFileService::publishState(["draft" => true, "publishAt" => "2000/01/01 00:00"]));
    }

    public function test_scheduled_until_publish_at(): void
    {
        $now = Carbon::parse("2026-06-01 12:00", config("app.timezone"));
        $this->assertSame("scheduled", VersionFileService::publishState(["publishAt" => "2026/06/01 12:01"], $now));
        $this->assertSame("published", VersionFileService::publishState(["publishAt" => "2026/06/01 12:00"], $now));
    }

    public function test_invalid_publish_at_is_treated_as_published(): void
    {
        $this->assertTrue(VersionFileService::isPublished(["publishAt" => "not a date"]));
    }

    public function test_latest_published_skips_newer_unpublished(): void
    {
        $this->seedVersions([
            $this->note("1.0.0"),
            $this->note("1.1.0", ["draft" => true]),
        ]);

        $this->assertSame("1.0.0", VersionFileService::getLatestPublishedVersion()["version"]);
        $this->assertNull(VersionFileService::findPublishedVersion("1.1.0"));
        $this->assertNotNull(VersionFileService::findVersion("1.1.0"));
    }

    public function test_generate_release_note_stores_draft_and_publish_at_only_when_given(): void
    {
        $plain = (new MakeFileService)->generateReleaseNote("1.0.0");
        $this->assertArrayNotHasKey("draft", $plain);
        $this->assertArrayNotHasKey("publishAt", $plain);

        $note = (new MakeFileService)->generateReleaseNote("1.0.0", null, null, null, null, null, null, null, null, null, null, null, null, true, "2026-05-05 10:30");
        $this->assertTrue($note["draft"]);
        $this->assertSame("2026/05/05 10:30", $note["publishAt"]);
    }
}

<?php

namespace ikepu_tp\LaravelVersioning\Tests\Feature;

use ikepu_tp\LaravelVersioning\Tests\TestCase;

class MarkdownTest extends TestCase
{
    private function show(array $override): \Illuminate\Testing\TestResponse
    {
        $this->seedVersions([$this->note("1.0.0", $override)]);
        return $this->get('/version/1.0.0')->assertOk();
    }

    public function test_renders_inline_markdown(): void
    {
        $this->show(["newFeatures" => ["**bold** and `code` and [link](https://example.com)"]])
            ->assertSee('<strong>bold</strong>', false)
            ->assertSee('<code>code</code>', false)
            ->assertSee('<a href="https://example.com">link</a>', false);
    }

    public function test_note_renders_block_markdown(): void
    {
        $this->show(["note" => ["para\n\n- a\n- b"]])
            ->assertSee('<p>para</p>', false)
            ->assertSee('<li>a</li>', false);
    }

    public function test_plain_text_is_unchanged(): void
    {
        $this->show(["description" => ["just plain text"]])->assertSee('<li class="versioning-markdown">just plain text</li>', false);
    }

    public function test_script_and_raw_html_are_stripped(): void
    {
        $this->show(["description" => ["<script>alert(1)</script> <img src=x onerror=alert(1)> hi"]])
            ->assertDontSee('<script>', false)
            ->assertDontSee('<img', false)
            ->assertSee('hi');
    }

    public function test_unsafe_links_are_disabled(): void
    {
        $this->show(["description" => ["[x](javascript:alert(1)) [d](data:text/html;base64,AAAA)"]])
            ->assertDontSee('javascript:', false)
            ->assertDontSee('data:text/html', false);
    }

    public function test_can_be_disabled(): void
    {
        config(["versioning.markdown" => false]);
        $this->show(["description" => ["**bold** <b>x</b>"]])
            ->assertSee('**bold**', false)
            ->assertDontSee('<strong>', false)
            ->assertSee('&lt;b&gt;x&lt;/b&gt;', false);
    }

    public function test_editor_shows_markdown_hint(): void
    {
        $this->seedVersions([$this->note("1.0.0")]);
        $this->get('/versioning/editor/1.0.0/edit')->assertOk()->assertSee('Markdown');
    }
}

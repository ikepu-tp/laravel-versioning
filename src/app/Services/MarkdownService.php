<?php

namespace ikepu_tp\LaravelVersioning\app\Services;

use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * Safely render the Markdown written in release note items.
 *
 * Raw HTML is stripped and unsafe links (javascript: etc.) are disabled.
 */
class MarkdownService extends Service
{
    /** @var array<string, mixed> */
    private const OPTIONS = [
        'html_input' => 'strip',
        'allow_unsafe_links' => false,
    ];

    public static function enabled(): bool
    {
        return (bool) config('versioning.markdown', true);
    }

    /**
     * Render one item. Inline by default (no wrapping <p>); block renders paragraphs, lists, code blocks...
     */
    public static function render(mixed $text, bool $block = false): HtmlString
    {
        $text = is_scalar($text) ? (string) $text : '';

        if (!self::enabled()) return new HtmlString(nl2br(e($text)));

        $html = $block
            ? Str::markdown($text, self::OPTIONS)
            : Str::inlineMarkdown($text, self::OPTIONS);

        return new HtmlString(trim($html));
    }
}

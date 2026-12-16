<?php

return [
    /**
     * ----------------------------------------------------------------
     * Web Route Middleware
     * ----------------------------------------------------------------
     */
    "web_middleware" => [
        "web",
    ],
    "editor_web_middleware" => [
        "web",
        \ikepu_tp\LaravelVersioning\app\Http\Middleware\VersioningEditorMiddleware::class,
    ],

    /**
     * ----------------------------------------------------------------
     * API Route Middleware
     * ----------------------------------------------------------------
     */
    "api_middleware" => [
        "api",
    ],
    // Reserved for a future editor API (not provided yet).
    "editor_api_middleware" => [
        "api",
        \ikepu_tp\LaravelVersioning\app\Http\Middleware\VersioningEditorMiddleware::class,
    ],

    /**
     * ----------------------------------------------------------------
     * Read-only JSON API
     * ----------------------------------------------------------------
     * GET {api_prefix}                 list (newest first, ?per_page= & ?page=)
     * GET {api_prefix}/latest          latest published version
     * GET {api_prefix}/{version}       one version
     * Keys listed in "except" are omitted from the responses.
     * "api_cache_max_age": seconds for `Cache-Control: public, max-age` (null disables
     * Cache-Control/ETag). For CORS, add the API path to `paths` in config/cors.php.
     */
    "api_enabled" => true,
    "api_prefix" => "api/version",
    "api_cache_max_age" => 60,

    /**
     * ----------------------------------------------------------------
     * Except keys
     * ----------------------------------------------------------------
     */
    "except" => [
        //"author",
        //"url",
        //"description",
        //"newFeatures",
        //"changedFeatures",
        //"deletedFeatures",
        //"notice",
        //"security",
        //"futurePlans",
        //"note",
        //"draft",
        //"publishAt",
    ],

    /**
     * ----------------------------------------------------------------
     * List View
     * ----------------------------------------------------------------
     * Please set "version-list" or "version-with-detail".
     */
    "list_view" => "version-list",
    //"list_view"=>"version-with-detail",

    /**
     * ----------------------------------------------------------------
     * Markdown
     * ----------------------------------------------------------------
     * Render Markdown in each item (raw HTML is always stripped and
     * unsafe links such as "javascript:" are disabled).
     * Set false to show items as plain text.
     */
    "markdown" => true,

    /**
     * ----------------------------------------------------------------
     * Prefix on Editor Pages
     * ----------------------------------------------------------------
     */
    "editor_prefix" => "versioning",
];
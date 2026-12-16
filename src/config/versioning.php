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
    "editor_api_middleware" => [
        "api",
        \ikepu_tp\LaravelVersioning\app\Http\Middleware\VersioningEditorMiddleware::class,
    ],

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
     * Storage (read side of the public pages)
     * ----------------------------------------------------------------
     * "file"     : read version.json / versions/*.json (default).
     * "database" : read a DB table as a read-only cache for faster loading.
     *              version.json is still the source of truth (edit it locally and
     *              commit it); fill the table with `php artisan versioning:import`.
     *              If the table is not migrated yet, files are used instead.
     * The editor always writes to the files only.
     */
    "storage" => env("VERSIONING_STORAGE", "file"),
    "database" => [
        "connection" => env("VERSIONING_DB_CONNECTION"), // null = default connection
        "table" => "versioning_release_notes",
    ],

    /**
     * ----------------------------------------------------------------
     * Prefix on Editor Pages
     * ----------------------------------------------------------------
     */
    "editor_prefix" => "versioning",
];
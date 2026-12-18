<?php

namespace ikepu_tp\LaravelVersioning\app\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller as BaseController;
use ikepu_tp\LaravelVersioning\app\Services\FeedService;
use ikepu_tp\LaravelVersioning\app\Services\VersionFileService;

class VersionController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return response()->view("LaravelVersioning::version", [
            "versions" => VersionFileService::getPublishedVersionsNewestFirst(),
            "type" => VersionFileService::listView(),
        ]);
    }

    /** Atom feed of the published release notes. */
    public function feed(Request $request)
    {
        if (!FeedService::enabled()) abort(404, "Not Found");
        return response(FeedService::render(), 200, [
            "Content-Type" => "application/atom+xml; charset=utf-8",
        ]);
    }

    public function show(Request $request, $version)
    {
        $json = VersionFileService::findPublishedVersion($version);
        if (is_null($json)) abort(404, "Not Found");
        return response()->view("LaravelVersioning::version-show", [
            "version" => $json,
        ]);
    }

    /**
     * Precompiled stylesheet shipped with the package.
     * Served from the same origin so it works under a strict Content-Security-Policy
     * (the Tailwind Play CDN script is blocked by `script-src 'self'`).
     */
    public function styles()
    {
        return response()->file(self::stylesPath(), [
            "Content-Type" => "text/css; charset=utf-8",
            "Cache-Control" => "public, max-age=31536000, immutable",
        ]);
    }

    public static function stylesPath(): string
    {
        return __DIR__ . "/../../../resources/css/versioning.css";
    }

    /** Stylesheet URL with a content hash for cache busting. */
    public static function stylesUrl(): string
    {
        return route("version.styles", ["v" => substr((string) md5_file(self::stylesPath()), 0, 8)]);
    }
}

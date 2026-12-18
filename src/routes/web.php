<?php

use ikepu_tp\LaravelVersioning\app\Http\Controllers\EditorController;
use ikepu_tp\LaravelVersioning\app\Http\Controllers\VersionController;
use ikepu_tp\LaravelVersioning\app\Http\Middleware\VersioningApiCacheMiddleware;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

Route::group([
    "middleware" => config("versioning.web_middleware", []),
], function () {
    Route::get("version/assets/versioning.css", [VersionController::class, "styles"])->name("version.styles");
    Route::get("version/feed", [VersionController::class, "feed"])
        ->middleware(VersioningApiCacheMiddleware::class . ":feed_cache_max_age")
        ->name("version.feed");
    Route::get("version", [VersionController::class, "index"])->name("version.index");
    Route::get("version/{version}", [VersionController::class, "show"])->name("version.show");
});

Route::group([
    "middleware" => config("versioning.editor_web_middleware", []),
    "prefix" => config("versioning.editor_prefix", "versioning"),
], function () {
    if (!App::isLocal()) return;
    Route::resource("editor", EditorController::class)->names("version.editor");
});

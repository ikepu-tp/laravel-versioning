<?php

use ikepu_tp\LaravelVersioning\app\Http\Controllers\Api\VersionApiController;
use ikepu_tp\LaravelVersioning\app\Http\Middleware\VersioningApiCacheMiddleware;
use Illuminate\Support\Facades\Route;

// Read-only API. The editor API (`editor_api_middleware`) is reserved and not provided yet.
Route::group([
    "middleware" => array_merge(config("versioning.api_middleware", []), [VersioningApiCacheMiddleware::class]),
    "prefix" => config("versioning.api_prefix", "api/version"),
], function () {
    Route::get("/", [VersionApiController::class, "index"])->name("version.api.index");
    Route::get("latest", [VersionApiController::class, "latest"])->name("version.api.latest");
    Route::get("{version}", [VersionApiController::class, "show"])->name("version.api.show");
});

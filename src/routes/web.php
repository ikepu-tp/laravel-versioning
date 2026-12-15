<?php

use ikepu_tp\LaravelVersioning\app\Http\Controllers\EditorController;
use ikepu_tp\LaravelVersioning\app\Http\Controllers\VersionController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

Route::group([
    "middleware" => config("versioning.web_middleware", []),
], function () {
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

// NOTE: API routes are not provided yet.
// `api_middleware` / `editor_api_middleware` in config are reserved for future use.
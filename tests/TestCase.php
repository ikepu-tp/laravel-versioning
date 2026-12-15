<?php

namespace ikepu_tp\LaravelVersioning\Tests;

use ikepu_tp\LaravelVersioning\LaravelVersioningServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        // The package controllers extend the host application's base controller.
        if (!class_exists(\App\Http\Controllers\Controller::class)) {
            class_alias(\Illuminate\Routing\Controller::class, \App\Http\Controllers\Controller::class);
        }

        parent::setUp();

        $this->app['env'] = 'local'; // the editor is only reachable locally
        $this->cleanFiles();
    }

    protected function tearDown(): void
    {
        $this->cleanFiles();
        parent::tearDown();
    }

    protected function getPackageProviders($app): array
    {
        return [LaravelVersioningServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:' . base64_encode(str_repeat('a', 32)));
        $app['env'] = 'local'; // editor routes are only registered locally (at boot)
    }

    /** Remove files the package writes into the (shared) skeleton base path. */
    protected function cleanFiles(): void
    {
        @unlink(base_path('version.json'));
        @unlink(base_path('.github/workflows/release.yml'));
        if (is_dir(base_path('versions'))) {
            foreach (glob(base_path('versions/*')) as $f) @unlink($f);
            @rmdir(base_path('versions'));
        }
    }

    protected function seedVersions(array $versions): void
    {
        file_put_contents(base_path('version.json'), json_encode($versions));
    }

    /** A release note with every key, as the package itself generates it. */
    protected function note(string $version, array $override = []): array
    {
        return array_merge([
            "version" => $version,
            "releaseDate" => "2026/01/01",
            "createdDate" => "2026/01/01",
            "authors" => null,
            "url" => null,
            "description" => null,
            "newFeatures" => null,
            "changedFeatures" => null,
            "deletedFeatures" => null,
            "notice" => null,
            "security" => null,
            "futurePlans" => null,
            "note" => null,
        ], $override);
    }
}

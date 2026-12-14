<?php

namespace Workbench\App\Providers;

use Illuminate\Support\ServiceProvider;

class WorkbenchServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // `App\Http\Controllers\Controller` is provided by workbench/app (see composer.json autoload-dev).
    }

    public function boot(): void
    {
        // Serve release notes from ./workbench (version.json, versions/) instead of the Testbench
        // skeleton under vendor/, which is recreated by `composer install` and may not be writable.
        // Only for web requests: the `serve` command itself needs the skeleton's base path.
        if (!$this->app->runningInConsole()) {
            $storage = $this->app->storagePath();
            $this->app->setBasePath(dirname(__DIR__, 2));
            $this->app->useStoragePath($storage);
        }
    }
}

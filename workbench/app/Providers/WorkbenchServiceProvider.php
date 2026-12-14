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
        // base_path() of the Testbench skeleton lives under vendor/, which is recreated by
        // `composer install`. Link the data kept in ./workbench so release notes survive reinstalls.
        $workbench = dirname(__DIR__, 2);
        foreach (['version.json', 'versions'] as $name) {
            $link = base_path($name);
            if (!file_exists($link) && !is_link($link) && file_exists("{$workbench}/{$name}")) {
                @symlink("{$workbench}/{$name}", $link);
            }
        }
    }
}

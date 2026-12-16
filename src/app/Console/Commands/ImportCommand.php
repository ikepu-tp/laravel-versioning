<?php

namespace ikepu_tp\LaravelVersioning\app\Console\Commands;

use ikepu_tp\LaravelVersioning\app\Services\ReleaseNoteStore;
use Illuminate\Console\Command;

class ImportCommand extends Command
{
    protected $signature = 'versioning:import {--if-empty : Only import when the table has no rows}';

    protected $description = 'Import release notes from version.json into the database (read-only cache).';

    public function handle(): int
    {
        if (!ReleaseNoteStore::tableExists()) {
            $this->error("Table `" . ReleaseNoteStore::table() . "` does not exist. Publish and run the migration first:");
            $this->line("  php artisan vendor:publish --tag=LaravelVersioning-migrations && php artisan migrate");
            return self::FAILURE;
        }

        if ($this->option("if-empty") && ReleaseNoteStore::hasRows()) {
            $this->info("Table is not empty. Skipped.");
            return self::SUCCESS;
        }

        try {
            $count = ReleaseNoteStore::import();
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
            return self::FAILURE;
        }
        $this->info("Imported {$count} release note(s) into `" . ReleaseNoteStore::table() . "`.");
        return self::SUCCESS;
    }
}

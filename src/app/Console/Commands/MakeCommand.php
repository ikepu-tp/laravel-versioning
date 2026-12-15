<?php

namespace ikepu_tp\LaravelVersioning\app\Console\Commands;

use ikepu_tp\LaravelVersioning\app\Services\MakeFileService;
use Illuminate\Console\Command;

class MakeCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'versioning:make
                            {--VT|version_type= : version type (major, minor, patch)}
                            {--J|major : version type is major}
                            {--M|minor : version type is minor}
                            {--P|patch : version type is patch}
                            ';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate release note.';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $makeFileService = new MakeFileService;
        $makeFileService->generateReleaseNote(
            $makeFileService->generateVersion($this->getVersionType()),
            $this->getReleaseDate(),
            now()->format('Y/m/d'),
            $this->getAuthors(),
            $this->getUrl(),
            $this->getDescriptions(),
            $this->getNewFeatures(),
            $this->getChangedFeatures(),
            $this->getDeletedFeatures(),
            $this->getNotice(),
            $this->getSecurity(),
            $this->getFuture(),
            $this->getNote(),
            $this->getDraft(),
            $this->getPublishAt(),
        );
        $makeFileService->generate();
        dump($makeFileService->getNewVersion());
        $this->info("Generated release note.");
    }

    protected function getVersionType(): string|null
    {
        $version_type = $this->option("version_type");
        if ($this->option("patch")) $version_type = "patch";
        if ($this->option("minor")) $version_type = "minor";
        if ($this->option("major")) $version_type = "major";
        if (is_null($version_type)) {
            foreach (["major", "minor", "patch"] as $vt) {
                if (!$this->confirm("Do you want to increase `{$vt}`?")) continue;
                $version_type = $vt;
                break;
            }
        }
        return $version_type;
    }

    protected function getReleaseDate(): string
    {
        return $this->ask("When will you release?", now()->format('Y/m/d'));
    }

    protected function getDraft(): bool
    {
        if (in_array("draft", config("versioning.except", []))) return false;
        return $this->confirm("Save as a draft (hidden from users)?", false);
    }

    protected function getPublishAt(): ?string
    {
        if (in_array("publishAt", config("versioning.except", []))) return null;
        $answer = $this->ask("When to publish? (e.g. 2026/05/05 10:00, leave empty to publish immediately)", null);
        return $answer ?: null;
    }

    protected function getAskArray(string|array $ask): array|null
    {
        $answers = is_string($ask) ? $this->getAskArrayByStr($ask) : $this->getAskArrayByAry($ask);
        return count($answers) ? $answers : null;
    }

    protected function getAskArrayByAry(array $asks): array
    {
        $answers = [];
        $continue = true;
        do {
            $answer = [];
            foreach ($asks as $key => $ask) {
                $res = $this->ask($ask, null);
                if ($res) $answer[$key] = $res;
            }
            if (empty($answer)) {
                $continue = false;
                break;
            }
            $answers[] = $answer;
            if (!$this->confirm("Do you have anything else?")) $continue = false;
        } while ($continue);
        return $answers;
    }
    protected function getAskArrayByStr(string $ask): array
    {
        $answers = [];
        $continue = true;
        do {
            $answer = $this->ask($ask, null);
            if (!is_null($answer)) {
                $answers[] = $answer;
            } else {
                $continue = false;
                break;
            }
            if (!$this->confirm("Do you have anything else?")) $continue = false;
        } while ($continue);
        return $answers;
    }

    protected function getAuthors(): array|null
    {
        return $this->askUnlessExcepted("author", [
            "name" => "What's author name?",
            "homepage" => "What's author homepage?",
            "email" => "What's author email?",
        ]);
    }

    protected function getUrl(): array|null
    {
        return $this->askUnlessExcepted("url", "What's links for release notes?");
    }

    protected function getDescriptions(): array|null
    {
        return $this->askUnlessExcepted("description", "What's description of changes, etc.? ");
    }

    protected function getNewFeatures(): array|null
    {
        return $this->askUnlessExcepted("newFeatures", "What's description of new features?");
    }

    protected function getChangedFeatures(): array|null
    {
        return $this->askUnlessExcepted("changedFeatures", "What's description of changed features?");
    }

    protected function getDeletedFeatures(): array|null
    {
        return $this->askUnlessExcepted("deletedFeatures", "What's description of deleted features?");
    }

    protected function getNotice(): array|null
    {
        return $this->askUnlessExcepted("notice", "What's notices and important information for users?");
    }

    protected function getSecurity(): array|null
    {
        return $this->askUnlessExcepted("security", "What's security-related information for users?");
    }

    protected function getFuture(): array|null
    {
        return $this->askUnlessExcepted("futurePlans", "What's future plans and changes?");
    }

    protected function getNote(): array|null
    {
        return $this->askUnlessExcepted("note", "What's notes?");
    }

    /**
     * Ask the question unless the key is listed in `versioning.except`.
     */
    protected function askUnlessExcepted(string $key, string|array $ask): array|null
    {
        if (in_array($key, config("versioning.except", []))) return null;
        return $this->getAskArray($ask);
    }
}

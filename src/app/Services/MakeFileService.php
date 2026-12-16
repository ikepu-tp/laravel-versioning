<?php

namespace ikepu_tp\LaravelVersioning\app\Services;

use Carbon\Carbon;
use Exception;

class MakeFileService extends Service
{
    protected ?array $versions = null;
    protected ?array $newVersion = null;

    /**
     * generate version file
     *
     * @return void
     */
    public function generate(): void
    {
        if (!$this->newVersion) throw new Exception("Undefined new version");
        if (!file_exists(base_path("versions"))) mkdir(base_path("versions"));
        $versions = $this->getVersions();
        $this->saveNewVersion();
        $versions[] = [
            "version" => $this->newVersion["version"],
            "path" => $this->version_path("{$this->newVersion['version']}.json"),
        ];
        VersionFileService::saveVersions($versions);
    }

    public function update(): void
    {
        if (!$this->newVersion) throw new Exception("Undefined new version");
        $this->saveNewVersion();
    }

    protected function saveNewVersion(): void
    {
        VersionFileService::saveJson(
            base_path($this->version_path("{$this->newVersion['version']}.json")),
            $this->newVersion
        );
    }

    public function getNewVersion(): array
    {
        return $this->newVersion ?? [];
    }

    protected function version_path(string $path): string
    {
        return "versions/{$path}";
    }

    protected function getVersions(): array
    {
        if ($this->versions) return $this->versions;

        $this->versions = VersionFileService::getVersions();
        return $this->versions;
    }

    /**
     * generate release notes
     *
     * @param string $version
     * @param string|null $releaseDate
     * @param string|null $createdDate
     * @param array<int, {?name:string;?homepage:string;?email:string;}> $authors
     * @param array<int, string>|null $url
     * @param array<int, string>|null $description
     * @param array<int, string>|null $newFeatures
     * @param array<int, string>|null $changedFeatures
     * @param array<int, string>|null $deletedFeatures
     * @param array<int, string>|null $notice
     * @param array<int, string>|null $security
     * @param array<int, string>|null $futurePlans
     * @param array<int, string>|null $note
     * @param bool|null $draft save as a draft (hidden from general users)
     * @param string|null $publishAt publish date/time (app.timezone); hidden until then
     * @return array<string, mixed>
     */
    public function generateReleaseNote(
        string $version,
        ?string $releaseDate = null,
        ?string $createdDate = null,
        ?array $authors = null,
        ?array $url = null,
        ?array $description = null,
        ?array $newFeatures = null,
        ?array $changedFeatures = null,
        ?array $deletedFeatures = null,
        ?array $notice = null,
        ?array $security = null,
        ?array $futurePlans = null,
        ?array $note = null,
        ?bool $draft = null,
        ?string $publishAt = null,
    ): array {
        $rd = new Carbon($releaseDate ?? now()->format('Y/m/d'));
        $cd = new Carbon($createdDate ?? now()->format('Y/m/d'));

        $this->newVersion = [
            "version" => $version,
            "releaseDate" => $rd->format('Y/m/d'),
            "createdDate" => $cd->format('Y/m/d'),
            "authors" => $authors,
            "url" => $url,
            "description" => $description,
            "newFeatures" => $newFeatures,
            "changedFeatures" => $changedFeatures,
            "deletedFeatures" => $deletedFeatures,
            "notice" => $notice,
            "security" => $security,
            "futurePlans" => $futurePlans,
            "note" => $note,
        ];
        if ($draft) $this->newVersion["draft"] = true;
        if (!empty($publishAt)) {
            $this->newVersion["publishAt"] = Carbon::parse($publishAt, config("app.timezone"))->format('Y/m/d H:i');
        }

        return $this->newVersion;
    }

    /**
     * generate a new version
     *
     * @param "major"|"minor"|"patch" $version_type
     * @param string|null $prev_version
     * @return string
     */
    public function generateVersion(string $version_type, ?string $prev_version = null): string
    {
        if (!in_array($version_type, ["major", "minor", "patch"])) throw new Exception("Invalid version type");

        if (is_null($prev_version)) {
            if ($this->newVersion && isset($this->newVersion["version"])) {
                $prev_version = $this->newVersion["version"];
            }
            if (empty($prev_version)) {
                $versions = $this->getVersions();
                $prev_version = count($versions) ? $versions[count($versions) - 1]["version"] :  "0.0.0";
            }
        }

        $parts = array_map(
            "intval",
            array_pad(explode('.', preg_replace("/[^0-9\.]/", "", $prev_version)), 3, 0)
        );

        switch ($version_type) {
            case 'major':
                $parts = [$parts[0] + 1, 0, 0];
                break;
            case 'minor':
                $parts = [$parts[0], $parts[1] + 1, 0];
                break;
            case 'patch':
                $parts[2] += 1;
                break;
        }

        $this->newVersion["version"] = implode(".", array_slice($parts, 0, 3));
        return $this->newVersion["version"];
    }
}
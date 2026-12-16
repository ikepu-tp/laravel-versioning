<?php

namespace ikepu_tp\LaravelVersioning\app\Http\Controllers\Api;

use App\Http\Controllers\Controller as BaseController;
use ikepu_tp\LaravelVersioning\app\Http\Resources\ReleaseNoteResource;
use ikepu_tp\LaravelVersioning\app\Services\VersionFileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Read-only JSON API for release notes.
 * Shares `VersionFileService` with the web pages so both show the same notes.
 */
class VersionApiController extends BaseController
{
    public const DEFAULT_PER_PAGE = 15;
    public const MAX_PER_PAGE = 100;

    public function index(Request $request)
    {
        $perPage = (int) $request->query("per_page", self::DEFAULT_PER_PAGE);
        $perPage = max(1, min($perPage ?: self::DEFAULT_PER_PAGE, self::MAX_PER_PAGE));
        $page = max(1, (int) $request->query("page", 1));

        $notes = VersionFileService::getPublishedVersionsNewestFirst();
        $paginator = new LengthAwarePaginator(
            array_slice($notes, ($page - 1) * $perPage, $perPage),
            count($notes),
            $perPage,
            $page,
            ["path" => $request->url()]
        );
        $paginator->appends(array_filter(["per_page" => $request->query("per_page")]));

        return ReleaseNoteResource::collection($paginator);
    }

    public function latest(): ReleaseNoteResource|JsonResponse
    {
        $note = VersionFileService::getLatestPublishedVersion();
        return is_null($note) ? $this->notFound() : new ReleaseNoteResource($note);
    }

    public function show(string $version): ReleaseNoteResource|JsonResponse
    {
        $note = VersionFileService::findPublishedVersion($version);
        return is_null($note) ? $this->notFound() : new ReleaseNoteResource($note);
    }

    private function notFound(): JsonResponse
    {
        return response()->json(["message" => "Not Found"], 404);
    }
}

<?php

namespace ikepu_tp\LaravelVersioning\app\Http\Controllers;

use Illuminate\Http\Request;
use ikepu_tp\LaravelVersioning\app\Http\Requests\ReleaseNoteRequest;
use App\Http\Controllers\Controller as BaseController;
use ikepu_tp\LaravelVersioning\app\Services\MakeFileService;
use ikepu_tp\LaravelVersioning\app\Services\ReleaseNoteFormatter;
use ikepu_tp\LaravelVersioning\app\Services\VersionFileService;

class EditorController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return response()->view("LaravelVersioning::editor.index", [
            "versions" => VersionFileService::getVersionsNewestFirst(),
            "type" => VersionFileService::listView(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return response()->view("LaravelVersioning::editor.edit");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ReleaseNoteRequest $request)
    {
        $makeFileService = $this->buildReleaseNote($request, $request->input("version", ""));
        $makeFileService->generateVersion($request->input("version_type", "patch"));
        $makeFileService->generate();
        return redirect(route("version.editor.edit", ["editor" => $makeFileService->getNewVersion()["version"]]))
            ->with("add", $request->input("add", []));
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $version)
    {
        $json = VersionFileService::findVersion($version);
        if (is_null($json)) abort(404, "Not Found");
        return response()->view("LaravelVersioning::version-show", [
            "version" => $json,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $version)
    {
        $json = VersionFileService::findVersion($version);
        if (is_null($json)) abort(404, "Not Found");

        return response()->view("LaravelVersioning::editor.edit", [
            "version" => ReleaseNoteFormatter::forEdit($json, $request->session()->get("add", [])),
        ]);
    }

    public function convertNullToArray(null|array $value): array
    {
        return is_null($value) ? [] : $value;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ReleaseNoteRequest $request, string $version)
    {
        $this->buildReleaseNote($request, $version)->update();
        return back()->with("add", $request->input("add", []));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        //
    }

    protected function buildReleaseNote(Request $request, string $version): MakeFileService
    {
        $makeFileService = new MakeFileService;
        $makeFileService->generateReleaseNote(
            $version,
            $request->input("releaseDate"),
            $request->input("createdDate"),
            $request->input("authors"),
            $request->input("url"),
            $request->input("description"),
            $request->input("newFeatures"),
            $request->input("changedFeatures"),
            $request->input("deletedFeatures"),
            $request->input("notice"),
            $request->input("security"),
            $request->input("futurePlans", $request->input("future")),
            $request->input("note"),
            $request->boolean("draft"),
            $request->input("publishAt"),
        );
        return $makeFileService;
    }
}

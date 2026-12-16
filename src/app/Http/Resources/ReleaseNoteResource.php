<?php

namespace ikepu_tp\LaravelVersioning\app\Http\Resources;

use ikepu_tp\LaravelVersioning\app\Services\ReleaseNoteFormatter;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A release note as returned by the API.
 * Keys match `version.json`; keys listed in `versioning.except` are omitted.
 */
class ReleaseNoteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $note = ReleaseNoteFormatter::forApi($this->resource);
        return array_diff_key($note, array_flip(config("versioning.except", [])));
    }
}

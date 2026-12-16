<?php

namespace ikepu_tp\LaravelVersioning\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates the editor form (create / update).
 * Access is controlled by the editor middleware, so this always authorizes.
 */
class ReleaseNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = [
            "version_type" => ["sometimes", "in:major,minor,patch"],
            "releaseDate" => ["nullable", "date"],
            "createdDate" => ["nullable", "date"],
            "draft" => ["nullable", "boolean"],
            "publishAt" => ["nullable", "date"],
            "authors" => ["nullable", "array"],
            "authors.*" => ["array"],
            "authors.*.name" => ["nullable", "string", "max:255"],
            "authors.*.homepage" => ["nullable", "url", "max:2048"],
            "authors.*.email" => ["nullable", "email", "max:255"],
            "url" => ["nullable", "array"],
            "url.*" => ["nullable", "url", "max:2048"],
        ];

        foreach (["description", "newFeatures", "changedFeatures", "deletedFeatures", "notice", "security", "futurePlans", "future", "note"] as $key) {
            $rules[$key] = ["nullable", "array"];
            $rules["{$key}.*"] = ["nullable", "string"];
        }

        return $rules;
    }
}

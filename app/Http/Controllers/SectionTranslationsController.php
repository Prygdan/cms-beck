<?php

namespace App\Http\Controllers;

use App\Http\Requests\SectionTranslations\Store;
use App\Http\Requests\SectionTranslations\Update;
use App\Models\SectionTranslation;

class SectionTranslationsController extends Controller
{
    public function store(Store $request)
    {
        $section = SectionTranslation::create($request->validated());

        return response()->json($section);
    }

    public function update(Update $request, SectionTranslation $section_translation)
    {
        $section_translation->update($request->validated());

        return response()->json($section_translation);
    }

    public function destroy(SectionTranslation $section_translations)
    {
        $section_translations->delete();

        return response()->noContent();
    }
}

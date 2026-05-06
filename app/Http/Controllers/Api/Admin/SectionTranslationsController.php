<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SectionTranslations\Store;
use App\Http\Requests\SectionTranslations\Update;
use App\Services\NextRevalidateService;
use Illuminate\Http\JsonResponse;
use App\Models\SectionTranslation;

class SectionTranslationsController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Store $request): JsonResponse
    {
        $translation = SectionTranslation::create($request->validated());
        $slug = $translation->section->page->slug;

        app(NextRevalidateService::class)->page($slug);

        return response()->json($translation, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Update $request, SectionTranslation $sectionTranslation): JsonResponse
    {
        $sectionTranslation->update($request->validated());
        $slug = $sectionTranslation->section->page->slug;

        app(NextRevalidateService::class)->page($slug);

        return response()->json($sectionTranslation);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SectionTranslation $sectionTranslation): JsonResponse
    {
        $sectionTranslation->delete();
        $slug = $sectionTranslation->section->page->slug;

        app(NextRevalidateService::class)->page($slug);

        return response()->json([
            'message' => 'Section translation deleted successfully.',
        ]);
    }
}

<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PageTranslation\Store;
use App\Http\Requests\PageTranslation\Update;
use App\Services\NextRevalidateService;
use Illuminate\Http\JsonResponse;
use App\Models\PageTranslation;

class PageTranslationController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Store $request): JsonResponse
    {
        $translation = PageTranslation::create($request->validated());
        $slug = $translation->page->slug;

        app(NextRevalidateService::class)->page($slug);

        return response()->json($translation, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Update $request, PageTranslation $pageTranslation): JsonResponse
    {
        $pageTranslation->update(
            collect($request->validated())
                ->except(['page_id', 'locale'])
                ->toArray()
        );

        $slug = $pageTranslation->page->slug;

        app(NextRevalidateService::class)->page($slug);

        return response()->json($pageTranslation);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PageTranslation $pageTranslation)
    {
        $pageTranslation->delete();
        $slug = $pageTranslation->page->slug;

        app(NextRevalidateService::class)->page($slug);

        return response()->noContent();
    }
}

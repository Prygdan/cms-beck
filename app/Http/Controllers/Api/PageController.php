<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\PageTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $locale = $request->query('locale', 'ua');

        return response()->json(
            Page::query()
                ->where('is_published', true)
                ->with(['translations' => function ($query) use ($locale) {
                    $query->where('locale', $locale);
                }])
                ->get()
        );
    }

    public function show(
        Request $request,
        string $slug,
        PageTransformer $transformer
    ): JsonResponse {
        $locale = $request->query('locale', 'ua');

        $page = Page::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->with([
                'translations' => function ($query) use ($locale) {
                    $query->where('locale', $locale);
                },
                'sections' => function ($query) {
                    $query
                        ->where('is_active', true)
                        ->orderBy('order');
                },
                'sections.translations' => function ($query) use ($locale) {
                    $query->where('locale', $locale);
                },
            ])
            ->firstOrFail();

        return response()->json(
            $transformer->transform($page)
        );
    }
}
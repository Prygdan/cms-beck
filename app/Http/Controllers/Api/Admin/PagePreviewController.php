<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\PageTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PagePreviewController extends Controller
{
    public function show(
        Request $request,
        Page $page,
        PageTransformer $transformer
    ): JsonResponse {
        $locale = $request->query('locale', 'ua');

        $page->load([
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
        ]);

        return response()->json(
            $transformer->transform($page)
        );
    }
}
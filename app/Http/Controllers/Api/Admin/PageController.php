<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Page\Store;
use App\Http\Requests\Page\Update;
use Illuminate\Http\JsonResponse;
use App\Models\Page;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pages = Page::query()
            ->with('translations')
            ->latest('created_at')
            ->get();

        return response()->json($pages);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Store $request)
    {
        $page = Page::create($request->validated());

        return response()->json($page, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Page $page): JsonResponse
    {
        $page->load([
            'translations',
            'sections' => function ($query) {
                $query->orderBy('order');
            },
            'sections.translations',
        ]);

        return response()->json($page);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Update $request, Page $page): JsonResponse
    {
        $page->update($request->validated());

        return response()->json($page);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Page $page)
    {
        $page->delete();

        return response()->noContent();
    }
}

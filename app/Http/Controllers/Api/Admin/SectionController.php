<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Section\Store;
use App\Http\Requests\Section\Update;
use Illuminate\Http\JsonResponse;
use App\Services\NextRevalidateService;
use App\Models\Section;

class SectionController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Store $request): JsonResponse
    {
        $data = $request->validated();

        if (!isset($data['order'])) {
            $data['order'] = Section::where('page_id', $data['page_id'])->max('order') + 1;
        }

        $section = Section::create($data);
        $slug = $section->page->slug;

        app(NextRevalidateService::class)->page($slug);

        return response()->json($section, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Section $section): JsonResponse
    {
        $section->load('translations');

        return response()->json($section);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Update $request, Section $section): JsonResponse
    {
        $section->update($request->validated());
        $slug = $section->page->slug;

        app(NextRevalidateService::class)->page($slug);

        return response()->json($section);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Section $section)
    {
        $section->delete();
        $slug = $section->page->slug;

        app(NextRevalidateService::class)->page($slug);

        return response()->noContent();
    }
}

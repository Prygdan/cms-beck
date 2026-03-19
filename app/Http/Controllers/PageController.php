<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Http\Requests\Page\Store;
use App\Http\Requests\Page\Update;

class PageController extends Controller
{
    public function index()
    {
        return Page::orderBy('id', 'asc')->get();
    }

    public function show(Page $page)
    {
        $page->load('sections.translations');

        return response()->json($page);
    }

    public function store(Store $request)
    {
        $page = Page::create($request->validated());

        return response()->json($page);
    }

    public function update(Update $request, Page $page)
    {
        $page->update($request->validated());

        return response()->json($page);
    }

    public function destroy(Page $page)
    {
        $page->delete();

        return response()->noContent();
    }
}

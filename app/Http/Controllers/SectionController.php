<?php

namespace App\Http\Controllers;

use App\Models\Section;
use App\Http\Requests\Section\Store;
use App\Http\Requests\Section\Update;

class SectionController extends Controller
{
    public function show(Section $section)
    {
        $section->load('translations');
        
        return response()->json($section);
    }

    public function store(Store $request)
    {
        $section = Section::create($request->validated());

        return response()->json($section);
    }

    public function update(Update $request, Section $section)
    {
        $section->update($request->validated());

        return response()->json($section);
    }

    public function destroy(Section $section)
    {
        $section->delete();

        return response()->noContent();
    }
}

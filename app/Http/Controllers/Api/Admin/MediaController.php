<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'file'      => ['required', 'file', 'image', 'max:5120'],
            'folder'    => ['nullable', 'string', 'max:100'],
        ]);

        $folder = $data['folder'] ?? 'media';

        $path = $request->file('file')->store($folder, 'public');

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        return response()->json([
            'path' => $path,
            'url' => $disk->url($path),
        ], 201);
    }
}
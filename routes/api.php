<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\PageController;


Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware(['auth:sanctum','admin'])->prefix('admin')->group(function () {
    Route::get('/admin', function (Request $request) {
        return $request->user();
    });
});

Route::get('pages',         [PageController::class, 'index']);
Route::get('pages/{slug}',  [PageController::class, 'show']);

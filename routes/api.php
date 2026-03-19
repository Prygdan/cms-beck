<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\SectionTranslationsController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::/* middleware(['auth:sanctum','admin'])-> */prefix('admin')->group(function () {
    Route::get('/admin', function (Request $request) {
        return $request->user();
    });

    Route::apiResource('pages',     PageController::class)->only('index', 'show', 'store', 'update', 'destroy');
    Route::apiResource('sections',  SectionController::class)->only('show', 'store', 'update', 'destroy');
    Route::apiResource('section-translations',  SectionTranslationsController::class)->only('store', 'update', 'destroy');
});

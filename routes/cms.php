<?php

use App\Http\Controllers\Api\Admin\MediaController;
use App\Http\Controllers\Api\Admin\PageController;
use App\Http\Controllers\Api\Admin\PagePreviewController;
use App\Http\Controllers\Api\Admin\PageTranslationController;
use App\Http\Controllers\Api\Admin\SectionTranslationsController;
use App\Http\Controllers\Api\Admin\SectionController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')
    ->middleware(['auth:sanctum', 'admin']) 
    ->group(function () {
    
        Route::apiResource('pages', PageController::class);
        
        Route::apiResource('page-translations', PageTranslationController::class)
            ->only(['store', 'update', 'destroy']);

        Route::apiResource('sections', SectionController::class)
            ->only(['store', 'show', 'update', 'destroy']);

        Route::apiResource('section-translations', SectionTranslationsController::class)
            ->only(['store', 'update', 'destroy']);

        Route::get('pages/{page}/preview', [PagePreviewController::class, 'show']);
        Route::post('media', [MediaController::class, 'store']);
    }
);

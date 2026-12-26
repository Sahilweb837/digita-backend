<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ContentController;
use App\Http\Controllers\Api\DeityController;
use App\Http\Controllers\Api\TempleController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\JwtAuthMiddleware;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('throttle:60,1')->group(function () {
    // Auth (rate-limited against brute force)
    Route::post('/auth/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

    // Public read-only content
    Route::get('/home', [ContentController::class, 'home']);
    Route::get('/deities', [DeityController::class, 'index']);
    Route::get('/temples', [TempleController::class, 'index']);
    Route::get('/temples/{idOrSlug}', [TempleController::class, 'show']);
    Route::get('/mantras', [ContentController::class, 'mantras']);
    Route::get('/festivals', [ContentController::class, 'festivals']);
    Route::get('/stories', [ContentController::class, 'stories']);
    Route::get('/puja-guides', [ContentController::class, 'pujaGuides']);

    // Protected multi-user endpoints (requires valid JWT Bearer token)
    Route::middleware(JwtAuthMiddleware::class)->group(function () {
        Route::get('/auth/me', [AuthController::class, 'me']);

        // Admin-only upload & CMS endpoints (requires JWT + role === 'admin')
        Route::prefix('admin')->middleware(AdminMiddleware::class)->group(function () {
            Route::post('/temples', [TempleController::class, 'store']);
            Route::post('/temples/bulk-import', [TempleController::class, 'bulkImport']);
            Route::post('/deities/{slug}/image', [DeityController::class, 'uploadImage']);
            Route::post('/mantras', [ContentController::class, 'storeMantra']);
        });
    });
});

<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('admin.login'));

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/temples', [DashboardController::class, 'temples'])->name('temples');
        Route::get('/temples/create', [DashboardController::class, 'createTemple'])->name('temples.create');
        Route::post('/temples', [DashboardController::class, 'storeTemple'])->name('temples.store');
        Route::delete('/temples/{id}', [DashboardController::class, 'deleteTemple'])->name('temples.delete');

        Route::get('/deities', [DashboardController::class, 'deities'])->name('deities');
        Route::post('/deities/{id}/image', [DashboardController::class, 'uploadDeityImage'])->name('deities.image');

        Route::get('/mantras', [DashboardController::class, 'mantras'])->name('mantras');
        Route::post('/mantras', [DashboardController::class, 'storeMantra'])->name('mantras.store');
    });
});

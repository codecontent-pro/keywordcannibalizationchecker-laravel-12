<?php

use Illuminate\Support\Facades\Route;
use Modules\Keycan\Http\Controllers\KeycanController;
use Modules\Keycan\Http\Controllers\SearchConsoleController;


Route::middleware(['auth', 'verified'])->group(function () {
    Route::prefix('/')->group(function () {
        Route::get('/dashboard', [KeycanController::class, 'index'])->name('dashboard');

        Route::get('/search-console/{siteUrl}/keywords', [SearchConsoleController::class, 'keywords'])
            ->where('siteUrl', '.*') // <-- this is important for URLs with slashes/https://;
            ->name('search-console.keywords');
    });
});

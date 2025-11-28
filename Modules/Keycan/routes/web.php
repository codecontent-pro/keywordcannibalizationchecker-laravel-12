<?php

use Illuminate\Support\Facades\Route;
use Modules\Keycan\Http\Controllers\KeycanController;

Route::middleware(['auth', 'verified'])->group(function () {
    // Route::resource('keycans', KeycanController::class)->names('keycan');
    Route::prefix('/')->group(function () {
        Route::get('/dashboard', [KeycanController::class, 'index'])->name('dashboard');
        // Route::post('/store', [PostTagController::class, 'store'])->name('tag.store');
        // Route::post('/delete/{id}', [PostTagController::class, 'delete'])->name('tag.delete');
    });
});

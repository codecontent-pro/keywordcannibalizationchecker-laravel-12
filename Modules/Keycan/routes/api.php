<?php

use Illuminate\Support\Facades\Route;
use Modules\Keycan\Http\Controllers\KeycanController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('keycans', KeycanController::class)->names('keycan');
});

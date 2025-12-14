<?php

use Illuminate\Support\Facades\Route;
use Modules\Synchronous\Http\Controllers\SynchronousController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('synchronouses', SynchronousController::class)->names('synchronous');
});

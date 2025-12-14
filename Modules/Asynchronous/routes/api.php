<?php

use Illuminate\Support\Facades\Route;
use Modules\Asynchronous\Http\Controllers\AsynchronousController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('asynchronouses', AsynchronousController::class)->names('asynchronous');
});

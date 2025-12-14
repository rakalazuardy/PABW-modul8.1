<?php

use Illuminate\Support\Facades\Route;
use Modules\Synchronous\Http\Controllers\SynchronousController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::group([], function () {
    Route::get('synchronous', [SynchronousController::class, 'index'])->name('synchronous.index');
    Route::get('synchronous/data', [SynchronousController::class, 'getData'])->name('synchronous.data');
    Route::post('synchronous', [SynchronousController::class, 'store'])->name('synchronous.store');
    Route::get('synchronous/{id}/edit', [SynchronousController::class, 'edit'])->name('synchronous.edit');
    Route::delete('synchronous/{id}', [SynchronousController::class, 'destroy'])->name('synchronous.destroy');
});
    // Route::resource('synchronous', SynchronousController::class)->names('synchronous');
});

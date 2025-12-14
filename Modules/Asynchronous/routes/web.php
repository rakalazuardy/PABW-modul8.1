<?php

use Illuminate\Support\Facades\Route;
use Modules\Asynchronous\Http\Controllers\AsynchronousController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::group([], function () {

        Route::resource('async', AsynchronousController::class);

    // Route::get('asynchronous', [AsynchronousController::class, 'index'])->name('asynchronous.index');
    // Route::get('asynchronous/data', [AsynchronousController::class, 'getData'])->name('asynchronous.data');
    // Route::post('asynchronous', [AsynchronousController::class, 'store'])->name('asynchronous.store');
    // Route::get('asynchronous/{id}/edit', [AsynchronousController::class, 'edit'])->name('asynchronous.edit');
    // Route::delete('asynchronous/{id}', [AsynchronousController::class, 'destroy'])->name('asynchronous.destroy');
    // Route::resource('asynchronouses', AsynchronousController::class)->names('asynchronous');
});

});

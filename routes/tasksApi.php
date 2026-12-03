<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;


// Task routes

Route::middleware(['guest.mode'])->group(function () {

    Route::get('/tasks/bin', [TaskController::class, 'bin'])
        ->name('tasks.bin');

    Route::get('/tasks/bin/{task}', [TaskController::class, 'show'])
        ->withTrashed()
        ->name('tasks.bin.show');

    Route::resource('tasks', TaskController::class);

    Route::patch('/tasks/{task}/restore', [TaskController::class, 'restore'])
        ->withTrashed()
        ->name('tasks.restore');

    Route::delete('/tasks/{task}/force-delete', [TaskController::class, 'forceDelete'])
        ->withTrashed()
        ->name('tasks.forceDelete');
});


// Authenticated routes

Route::middleware('auth')->group(function () {

    // API routes

    Route::prefix('api')->group(function () {

        Route::get('/tasks/bin', [\App\Http\Controllers\Api\TaskController::class, 'bin'])
            ->name('api.tasks.bin');

        Route::get('/tasks', [\App\Http\Controllers\Api\TaskController::class, 'index'])
            ->name('api.tasks.index');

        Route::get('/tasks/{task}', [\App\Http\Controllers\Api\TaskController::class, 'show'])
            ->name('api.tasks.show');

        Route::post('/tasks', [\App\Http\Controllers\Api\TaskController::class, 'store'])
            ->name('api.tasks.store');

        Route::put('/tasks/{task}', [\App\Http\Controllers\Api\TaskController::class, 'update'])
            ->name('api.tasks.update');

        Route::delete('/tasks/{task}', [\App\Http\Controllers\Api\TaskController::class, 'destroy'])
            ->name('api.tasks.destroy');

        Route::patch('/tasks/{task}/restore', [\App\Http\Controllers\Api\TaskController::class, 'restore'])
            ->name('api.tasks.restore');

        Route::delete('/tasks/{task}/force-delete', [\App\Http\Controllers\Api\TaskController::class, 'forceDelete'])
            ->name('api.tasks.forceDelete');
    });
});

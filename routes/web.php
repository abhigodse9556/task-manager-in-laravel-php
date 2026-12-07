<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $taskUrl = auth()->check() ? route('tasks.index') : route('guest.tasks');

    return view('welcome', [
        'isHomepage' => true,
        'title' => 'TaskFlow — Plan smarter. Accomplish more.',
        'taskUrl' => $taskUrl,
    ]);
})->name('home');

require __DIR__ . '/auth.php';

require __DIR__ . '/guest.php';

require __DIR__ . '/tasksApi.php';

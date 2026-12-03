<?php

use Illuminate\Support\Facades\Route;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;


Route::get('/guest/tasks/bin', function () {

    return view('tasks.bin', [
        'tasks' => collect(),
        'guestMode' => true,
    ]);
})->name('guest.tasks.bin');

Route::post('/guest/tasks/bin/render', function (Request $request) {

    $validated = $request->validate([
        'tasks' => ['array'],

        'tasks.*.id' => ['required'],
        'tasks.*.title' => ['required', 'string'],
        'tasks.*.description' => ['nullable', 'string'],
        'tasks.*.status' => ['required', 'string'],
        'tasks.*.priority' => ['required', 'string'],
        'tasks.*.due_date_time' => ['nullable'],
        'tasks.*.completed_at' => ['nullable'],
        'tasks.*.created_at' => ['nullable'],
        'tasks.*.updated_at' => ['nullable'],
        'tasks.*.deleted_at' => ['nullable'],
    ]);

    $tasks = collect($validated['tasks'] ?? [])
        ->map(function ($data) {

            $task = new Task();

            $task->setRawAttributes([
                'id' => $data['id'],
                'title' => $data['title'],
                'description' => $data['description'] ?? '',
                'status' => $data['status'],
                'priority' => $data['priority'],
                'due_date_time' => $data['due_date_time'] ?? null,
                'completed_at' => $data['completed_at'] ?? null,
                'created_at' => $data['created_at'] ?? null,
                'updated_at' => $data['updated_at'] ?? null,
                'deleted_at' => $data['deleted_at'] ?? null,
            ]);

            if ($task->due_date_time) {
                $task->due_date_time = Carbon::parse(
                    $task->due_date_time
                );
            }

            if ($task->completed_at) {
                $task->completed_at = Carbon::parse(
                    $task->completed_at
                );
            }

            if ($task->created_at) {
                $task->created_at = Carbon::parse(
                    $task->created_at
                );
            }

            if ($task->updated_at) {
                $task->updated_at = Carbon::parse(
                    $task->updated_at
                );
            }

            if ($task->deleted_at) {
                $task->deleted_at = Carbon::parse(
                    $task->deleted_at
                );
            }

            return $task;
        });

    return view('tasks.partials.task-list', [
        'tasks' => $tasks,
        'guestMode' => true,
        'bin' => true,
    ]);
})->name('guest.tasks.bin.render');

Route::get('/guest/tasks', function () {

    session(['guest_mode' => true]);

    return response()
        ->view('tasks.index', [
            'tasks' => collect(),
            'guestMode' => true,
        ])
        ->cookie(
            'guest_mode',
            '1',
            525600
        );
})->name('guest.tasks');

Route::get('/guest/tasks/create', function () {
    return view('tasks.create', [
        'guestMode' => true,
    ]);
})->name('guest.tasks.create');

Route::post('/guest/tasks/render', function (Request $request) {

    $validated = $request->validate([
        'tasks' => ['array'],

        'tasks.*.id' => ['required'],
        'tasks.*.title' => ['required', 'string'],
        'tasks.*.description' => ['nullable', 'string'],
        'tasks.*.status' => ['required', 'string'],
        'tasks.*.priority' => ['required', 'string'],
        'tasks.*.due_date_time' => ['nullable'],
        'tasks.*.completed_at' => ['nullable'],
        'tasks.*.created_at' => ['nullable'],
        'tasks.*.updated_at' => ['nullable'],
        'tasks.*.deleted_at' => ['nullable'],
    ]);

    $tasks = collect($validated['tasks'] ?? [])
        ->map(function ($data) {

            $task = new Task();

            $task->setRawAttributes([
                'id' => $data['id'],
                'title' => $data['title'],
                'description' => $data['description'] ?? '',
                'status' => $data['status'],
                'priority' => $data['priority'],
                'due_date_time' => $data['due_date_time'] ?? null,
                'completed_at' => $data['completed_at'] ?? null,
                'created_at' => $data['created_at'] ?? null,
                'updated_at' => $data['updated_at'] ?? null,
                'deleted_at' => $data['deleted_at'] ?? null,
            ]);

            if ($task->due_date_time) {
                $task->due_date_time = Carbon::parse(
                    $task->due_date_time
                );
            }

            return $task;
        });

    return view('tasks.partials.task-list', [
        'tasks' => $tasks,
        'guestMode' => true,
    ]);
})->name('guest.tasks.render');

Route::get('/guest/tasks/{task}', function ($task) {

    return view('tasks.show', [
        'taskId' => $task,
        'guestMode' => true,
        'task' => null,
    ]);
})->name('guest.tasks.show');

Route::post('/guest/tasks/{task}/render', function (
    Request $request,
    $task
) {

    $data = $request->validate([
        'id' => ['required'],
        'title' => ['required', 'string'],
        'description' => ['nullable', 'string'],
        'status' => ['required', 'string'],
        'priority' => ['required', 'string'],
        'due_date_time' => ['nullable'],
        'completed_at' => ['nullable'],
        'created_at' => ['nullable'],
        'updated_at' => ['nullable'],
        'deleted_at' => ['nullable'],
    ]);

    $guestTask = new Task();

    $guestTask->setRawAttributes([
        'id' => $data['id'],
        'title' => $data['title'],
        'description' => $data['description'] ?? '',
        'status' => $data['status'],
        'priority' => $data['priority'],
        'due_date_time' => $data['due_date_time'] ?? null,
        'completed_at' => $data['completed_at'] ?? null,
        'created_at' => $data['created_at'] ?? null,
        'updated_at' => $data['updated_at'] ?? null,
        'deleted_at' => $data['deleted_at'] ?? null,
    ]);

    if ($guestTask->due_date_time) {
        $guestTask->due_date_time = Carbon::parse(
            $guestTask->due_date_time
        );
    }

    if ($guestTask->completed_at) {
        $guestTask->completed_at = Carbon::parse(
            $guestTask->completed_at
        );
    }

    if ($guestTask->created_at) {
        $guestTask->created_at = Carbon::parse(
            $guestTask->created_at
        );
    }

    if ($guestTask->updated_at) {
        $guestTask->updated_at = Carbon::parse(
            $guestTask->updated_at
        );
    }

    if ($guestTask->deleted_at) {
        $guestTask->deleted_at = Carbon::parse(
            $guestTask->deleted_at
        );
    }

    return view('tasks.partials.task-details', [
        'task' => $guestTask,
        'guestMode' => true,
    ]);
})->name('guest.tasks.render-show');

Route::get('/guest/tasks/{task}/edit', function ($task) {

    return view('tasks.edit', [
        'taskId' => $task,
        'guestMode' => true,
        'task' => null,
    ]);
})->name('guest.tasks.edit');

@extends('layouts.app')

@section('content')

<div class="container task-details-container">

    @if ($guestMode ?? false)

    <div
        id="guest-task-details"
        data-task-id="{{ $taskId }}">
        <p>Loading task...</p>
    </div>

    @else

    @include('tasks.partials.task-details', [
    'task' => $task,
    'guestMode' => false,
    ])

    @endif

</div>

@endsection
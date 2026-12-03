@extends('layouts.app')

@section('content')

<div class="container task-container" data-page="tasks-index">

    <div class="header">

        @if (auth()->check())
        <div class="flex flex-col gap-0 md:flex-row md:gap-4">
            <h1>
                Tasks for
            </h1>
            <h1 class="gradient-text">{{ auth()->user()->name }}</h1>
        </div>
        @else
        <h1>Tasks</h1>
        @endif

        <a href="{{ route('tasks.create') }}" class="button">
            + Create
        </a>

    </div>
    @if (auth()->check())
    <div id="tasks-filter-block" class="tasks-filter-block">
        <x-tasks.filter-bar />
    </div>
    <span id="apply-filter-btn" class="visible text-sm text-right underline md:hidden">Apply filters</span>
    @endif

    @include('tasks.partials.task-list', [
    'tasks' => $tasks,
    'guestMode' => $guestMode ?? false,
    ])

</div>

@endsection
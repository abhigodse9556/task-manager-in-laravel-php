@extends('layouts.app')

@section('content')

<div class="container task-container">

    <div class="header">
        <h1>Bin</h1>
    </div>

    @include('tasks.partials.task-list', [
    'tasks' => $tasks,
    'guestMode' => $guestMode ?? false,
    'bin' => true
    ])

</div>

@endsection
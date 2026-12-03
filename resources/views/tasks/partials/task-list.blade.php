<div class="task-list">

    @if ($tasks->isEmpty())

    <div class="no-tasks-container">
        @if ($bin ?? false)
        <p>Your bin is empty.</p>
        @else
        <p>No tasks available.</p>
        <a
            href="{{ route('tasks.create') }}"
            class="button">
            + Create Task
        </a>
        @endif

    </div>

    @endif


    @foreach ($tasks as $task)

    <x-tasks.task-card
        :task="$task"
        :guestMode="$guestMode ?? false"
        :bin="$bin ?? false" />

    @endforeach

</div>
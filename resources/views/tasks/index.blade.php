@extends('layouts.public', ['title' => 'Task List'])

@section('content')
<div class="task-toolbar">
    <div>
        <h1>Tasks for Today</h1>
        <p class="page-intro">Your plans, all in one place.</p>
    </div>

    @auth
    <a class="button" href="{{ route('tasks.create') }}">+ Create Task</a>
    @else
    <a class="button" href="{{ route('login') }}">Log in to Manage Tasks</a>
    @endauth
</div>

<div class="task-list">
    @forelse ($tasks as $task)
    <article>
        <h2>
            <a href="{{ route('tasks.show', $task) }}">{{ $task->title }}</a>
        </h2>

        <p>
            Status:
            <strong>{{ ucfirst($task->status) }}</strong>
            @if ($task->due_date)
            · Due {{ $task->due_date->format('M j, Y') }}
            @endif
        </p>

        @auth
        <a href="{{ route('tasks.edit', $task) }}">Edit</a>

        <form method="POST" action="{{ route('tasks.destroy', $task) }}">
            @csrf
            @method('DELETE')
            <button class="button-danger button-small" type="submit">
                Archive
            </button>
        </form>
        @endauth
    </article>
    @empty
    <div class="empty-state">
        <h2>No tasks yet</h2>
        <p>Create a task to get started.</p>
    </div>
    @endforelse
</div>
@endsection
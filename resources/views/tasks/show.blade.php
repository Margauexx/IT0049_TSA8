@extends('layouts.public', ['title' => $task->title])

@section('content')
<h1>{{ $task->title }}</h1>
<p>Status: {{ ucfirst($task->status) }}</p>

@if ($task->description)
<p>{{ $task->description }}</p>
@endif

@if ($task->due_date)
<p>Due: {{ $task->due_date->format('Y-m-d') }}</p>
@endif

@auth
<a href="{{ route('tasks.edit', $task) }}">Edit</a>
@endauth
@endsection
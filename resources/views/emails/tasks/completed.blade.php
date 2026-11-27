<h1>Task completed</h1>

<p>The following task was marked as done:</p>

<p><strong>{{ $task->title }}</strong></p>

@if ($task->description)
<p>{{ $task->description }}</p>
@endif

@if ($task->due_date)
<p>Due date: {{ $task->due_date->format('Y-m-d') }}</p>
@endif
@extends('layouts.public', ['title' => 'Edit Task'])

@section('content')
<h1>Edit Task</h1>
<form method="POST" action="{{ route('tasks.update', $task) }}">
    @method('PUT')
    @include('tasks._form')
</form>
@endsection
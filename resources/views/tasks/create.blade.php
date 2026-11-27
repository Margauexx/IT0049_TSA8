@extends('layouts.public', ['title' => 'Create Task'])

@section('content')
<h1>Create Task</h1>

<div class="form-card">
    <form method="POST" action="{{ route('tasks.store') }}">
        @include('tasks._form')
    </form>
</div>
@endsection
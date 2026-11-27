@extends('layouts.public', ['title' => 'Welcome'])

@section('content')
<section class="hero">
    <h1>Make today count, one task at a time.</h1>
    <p>
        Keep your tasks organized, track what’s pending, and celebrate
        what you’ve completed.
    </p>
    <a class="button" href="{{ route('tasks.index') }}">View Task List</a>
</section>
@endsection
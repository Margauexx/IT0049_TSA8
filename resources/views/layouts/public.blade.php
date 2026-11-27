<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Tasks for Today' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <header class="site-header">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand-mark">✓</span>
            <span>Tasks for Today</span>
        </a>

        <nav class="site-nav">
            <a href="{{ route('home') }}">Welcome</a>
            <a href="{{ route('tasks.index') }}">Task List</a>
            <a href="{{ route('public.profile') }}">Profile</a>
            <a href="{{ route('about') }}">About</a>
        </nav>

        <div class="account-links">
            @auth
            <a href="{{ route('profile.edit') }}">Account Settings</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="button button-small" type="submit">Log out</button>
            </form>
            @else
            <a href="{{ route('login') }}">Log in</a>
            <a class="button button-small" href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </header>

    <main class="container">
        @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <p>Stay focused. Finish one task at a time.</p>
    </footer>
</body>

</html>
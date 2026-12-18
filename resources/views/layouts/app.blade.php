<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tasks') | Task Manager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="masthead">
        <div class="shell">
            <a class="brand" href="{{ route('tasks.index') }}">
                <span class="brand-mark"><x-icon name="list" /></span>
                Task Manager
            </a>
        </div>
    </header>

    <main class="shell workspace">
        @if (session('status'))
            <div class="flash" role="status"><x-icon name="check" /> {{ session('status') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>

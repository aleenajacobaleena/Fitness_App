<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Iron Pulse') }}</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23ff3b3b'%3E%3Cpath d='M13 2L3 14h9l-1 8 10-12h-9l1-8z'/%3E%3C/svg%3E">
    <!-- Boxicons CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css">
    @vite([
        'resources/css/app.css',
        'resources/css/navbar.css',
        'resources/js/app.js',
        'resources/js/navbar.js',
    ])
</head>
<body>
    <div class="layout">
        @include('layouts.sidebar')
        <div class="content">
            @include('layouts.navbar')
            <main class="main">
                @if(session('error'))
                    <div class="card" style="margin-bottom:16px; border-color:#FF7A7A; color:#FFB3B3;">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>

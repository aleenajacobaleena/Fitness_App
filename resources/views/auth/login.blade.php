<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Iron Pulse Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css">
    @vite('resources/css/login.css')
</head>
<body>
    <div class="card">
        <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:1rem;">
            <i class='bx bxs-bolt' style='font-size: 28px; color: #FF3B30;'></i>
            <h1 style="margin:0;">Iron Pulse Panel</h1>
        </div>
        <p>Sign in to continue</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                @error('email') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password">
                @error('password') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="remember-me">
                <label>
                    <input type="checkbox" name="remember">
                    <span>Remember me</span>
                </label>
            </div>

            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>

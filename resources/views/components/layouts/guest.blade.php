@props(['title' => 'WBK Ticketing'])
<!doctype html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'WBK Ticketing' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&amp;family=Instrument+Serif:ital@0;1&amp;display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-bengkot.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/ticketing-theme.css') }}">
</head>
<body class="ticketing-guest min-h-screen flex flex-col {{ request()->routeIs('login', 'register') ? 'ticketing-auth' : '' }}">
    <header class="navbar ticketing-navbar px-4 sm:px-8 justify-between gap-3">
        <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-lg"><img class="w-11 h-11 rounded-xl object-contain" src="{{ asset('images/logo-bengkot.png') }}" alt="Logo Bengkot"><span class="ticketing-brand-name hidden sm:inline">WBK Ticketing</span></a>
        <div class="flex gap-2">
            @auth <a class="btn btn-primary btn-sm" href="{{ route('dashboard') }}">Dashboard</a>
            @else <a class="btn btn-ghost btn-sm" href="{{ route('login') }}">Login</a><a class="btn btn-primary btn-sm" href="{{ route('register') }}">Register</a> @endauth
        </div>
    </header>
    <main class="flex-1">{{ $slot }}</main>
    <footer class="ticketing-footer text-center py-5 text-xs">© {{ date('Y') }} WBK Ticketing. All rights reserved.</footer>
    @stack('scripts')
</body>
</html>

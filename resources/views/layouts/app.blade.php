<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - FPK Mentoring</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        (function () {
            const saved = localStorage.getItem('fpk-theme');
            const dark = saved ? saved === 'dark' : true;
            document.documentElement.classList.toggle('dark', dark);
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="font-sans bg-slate-100 dark:bg-[#090D16] text-slate-700 dark:text-slate-200 min-h-screen antialiased">

<div x-data="{ open: false }" class="flex min-h-screen">
    @include('layouts.partials.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('layouts.partials.navbar')

        <main class="flex-1 p-4 md:p-6 lg:p-8 space-y-6">
            @include('layouts.partials.flash')
            @yield('content')
        </main>

        <footer class="px-6 py-4 text-xs text-slate-400 dark:text-slate-600 border-t border-slate-200 dark:border-slate-800/60">
            <div class="flex items-center gap-2">
                <img src="{{ asset('images/logo-fpk.svg') }}" alt="Logo FPK" class="w-4 h-4 object-contain opacity-70">
                <span>FPK Mentoring &mdash; UKM Forum Programmer Kaputama, STMIK Kaputama &middot; #fromzerotohero</span>
            </div>
        </footer>
    </div>
</div>

<script>
    function toggleTheme() {
        const root = document.documentElement;
        const dark = !root.classList.contains('dark');
        root.classList.toggle('dark', dark);
        localStorage.setItem('fpk-theme', dark ? 'dark' : 'light');
    }
</script>
@stack('scripts')
</body>
</html>

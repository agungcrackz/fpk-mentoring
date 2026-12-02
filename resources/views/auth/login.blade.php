<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - FPK Mentoring</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        (function () {
            const saved = localStorage.getItem('fpk-theme');
            document.documentElement.classList.toggle('dark', saved ? saved === 'dark' : true);
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans min-h-screen grid place-items-center p-4
             bg-gradient-to-br from-slate-100 to-slate-200
             dark:from-[#090D16] dark:via-[#0b1120] dark:to-[#090D16] text-slate-700 dark:text-slate-200">

<div class="w-full max-w-md">
    <div class="text-center mb-6">
        <div class="inline-grid place-items-center w-16 h-16 rounded-2xl bg-white dark:bg-white/5 border border-slate-200 dark:border-[#1E293B] shadow-lg shadow-blue-500/10">
            <img src="{{ asset('images/logo-fpk.svg') }}" alt="Logo FPK" class="w-10 h-10 object-contain">
        </div>
        <h1 class="mt-4 text-2xl font-extrabold text-slate-800 dark:text-white">FPK Mentoring</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">UKM Forum Programmer Kaputama</p>
        <p class="text-xs text-slate-400 mt-0.5">#fromzerotohero</p>
    </div>

    <div class="rounded-2xl p-6 md:p-8 bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] shadow-xl shadow-slate-900/5 dark:shadow-black/30">
        @if (session('success'))
            <div class="mb-4 rounded-xl px-4 py-3 text-sm bg-emerald-500/10 border border-emerald-500/30 text-emerald-600 dark:text-emerald-400">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-xl px-4 py-3 text-sm bg-rose-500/10 border border-rose-500/30 text-rose-600 dark:text-rose-400">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">NPM / Email</label>
                <input type="text" name="identity" value="{{ old('identity') }}" required autofocus autocomplete="username"
                       placeholder="25440000 / nama@gmail.com"
                       class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B]
                              focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500">
            </div>

            <div x-data="{ show: false }">
                <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Password</label>
                <div class="relative">
                    <input :type="show ? 'text' : 'password'" name="password" required autocomplete="current-password"
                           placeholder="••••••••"
                           class="w-full rounded-xl px-4 py-2.5 pr-11 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B]
                                  focus:outline-none focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500">
                    <button type="button" @click="show = !show"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400 select-none">
                <input type="checkbox" name="remember" class="rounded border-slate-300 dark:border-slate-600 dark:bg-[#090D16] text-blue-500 focus:ring-blue-500/50">
                Ingat saya
            </label>

            <button type="submit"
                    class="w-full py-2.5 rounded-xl font-bold text-sm text-white
                           bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700
                           shadow-lg shadow-blue-500/20 transition">
                Masuk
            </button>
        </form>

        <p class="mt-5 text-center text-xs text-slate-400">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-blue-500 hover:underline">Daftar sebagai anggota</a>
        </p>
    </div>
</div>
</body>
</html>

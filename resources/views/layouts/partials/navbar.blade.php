<header class="sticky top-0 z-20 h-16 flex items-center gap-3 px-4 md:px-6
               bg-white/80 dark:bg-[#0f1622]/80 backdrop-blur
               border-b border-slate-200 dark:border-[#1E293B]">

    <button @click="open = true" class="lg:hidden p-2 -ml-1 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>

    <div class="flex-1 min-w-0">
        <h1 class="text-base md:text-lg font-bold text-slate-800 dark:text-white truncate">@yield('heading', 'Dashboard')</h1>
        <p class="text-[11px] text-slate-400 truncate hidden sm:block">@yield('subheading', 'Sistem Absensi Mentoring FPK')</p>
    </div>

    <button onclick="toggleTheme()" title="Ganti tema"
            class="p-2 rounded-lg text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800">
        <svg class="w-5 h-5 dark:hidden" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
        </svg>
        <svg class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.36 6.36l-1.42-1.42M7.05 7.05L5.64 5.64m12.72 0l-1.42 1.42M7.05 16.95l-1.42 1.42M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
        </svg>
    </button>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="px-3 py-2 text-sm font-semibold rounded-lg text-rose-500 hover:bg-rose-500/10">
            Keluar
        </button>
    </form>
</header>

    <div class="h-16 flex items-center gap-3 px-5 border-b border-slate-200 dark:border-[#1E293B]">
        <div class="w-9 h-9 rounded-xl grid place-items-center shrink-0 bg-slate-900/5 dark:bg-white/5">
            <img src="{{ asset('images/logo-fpk.svg') }}" alt="Logo FPK" class="w-7 h-7 object-contain">
        </div>
        <div class="leading-tight">
            <p class="font-bold text-slate-800 dark:text-white text-sm">FPK Mentoring</p>
            <p class="text-[11px] text-slate-400">#fromzerotohero</p>
        </div>
    </div>

    <nav class="flex-1 overflow-y-auto p-3 space-y-1">
        @foreach ($nav as $item)
            @php $active = request()->routeIs($item['route']) || request()->routeIs(str_replace(['.index', '.dashboard'], '', $item['route']).'.*'); @endphp
            <a href="{{ route($item['route']) }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition
                      {{ $active
                            ? 'bg-blue-500/10 text-blue-600 dark:text-blue-400'
                            : 'text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800/60 hover:text-slate-800 dark:hover:text-slate-200' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                </svg>
                <span class="flex-1">{{ $item['label'] }}</span>
                @if (! empty($item['badge']))
                    <span class="shrink-0 min-w-5 h-5 px-1.5 grid place-items-center rounded-full text-[11px] font-bold text-white bg-rose-500">{{ $item['badge'] }}</span>
                @endif
            </a>
        @endforeach
    </nav>

    <div class="p-3 border-t border-slate-200 dark:border-[#1E293B]">
        <a href="{{ route('profile.edit') }}"
           class="flex items-center gap-3 px-2 py-2 rounded-xl transition
                  {{ request()->routeIs('profile.*') ? 'bg-blue-500/10' : 'hover:bg-slate-100 dark:hover:bg-slate-800/60' }}">
            <img src="{{ $u->avatarUrl() }}" alt="{{ $u->name }}"
                 class="w-9 h-9 rounded-full object-cover bg-white shrink-0">
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-slate-700 dark:text-slate-200 truncate">{{ $u->name }}</p>
                <p class="text-[11px] text-slate-400">{{ ['admin' => 'Admin', 'mentor' => 'Mentor', 'mentee' => 'Anggota'][$u->role] ?? $u->role }} &middot; Ubah password</p>
            </div>
            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>

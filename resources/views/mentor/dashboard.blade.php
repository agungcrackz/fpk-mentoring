@extends('layouts.app')

@section('title', 'Dashboard Mentor')
@section('heading', 'Dashboard Mentor')
@section('subheading', 'Kelola kelompok binaan dan sesi pertemuan')

@section('content')
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat label="Kelompok Diampu" :value="$stats['groups']" accent="blue" icon="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87M12 12a4 4 0 100-8 4 4 0 000 8z" />
        <x-stat label="Total Anggota" :value="$stats['mentees']" accent="emerald" icon="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0z" />
        <x-stat label="Total Sesi" :value="$stats['sessions']" accent="violet" icon="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        <x-stat label="Sesi Aktif" :value="$stats['open']" accent="amber" icon="M13 10V3L4 14h7v7l9-11h-7z" />
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B]">
            <div class="px-5 py-4 border-b border-slate-200 dark:border-[#1E293B]">
                <h2 class="font-bold text-slate-800 dark:text-white">Kelompok Binaan</h2>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-slate-800/60">
                @forelse ($groups as $g)
                    <a href="{{ route('mentor.groups.show', $g) }}" class="flex items-center gap-4 px-5 py-3.5 hover:bg-slate-50 dark:hover:bg-slate-800/40">
                        <div class="w-10 h-10 rounded-xl grid place-items-center text-xs font-bold text-white bg-gradient-to-br from-blue-500 to-indigo-600">
                            {{ $g->members_count }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-slate-700 dark:text-slate-200 truncate">{{ $g->name }}</p>
                            <p class="text-xs text-slate-400 truncate">{{ $g->program->name ?? '-' }} &middot; {{ $g->schedule_info ?: 'Jadwal belum diatur' }}</p>
                        </div>
                        @if ($g->activeSession())
                            <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-bold bg-emerald-500/15 text-emerald-500 animate-pulse">LIVE</span>
                        @endif
                    </a>
                @empty
                    <p class="px-5 py-8 text-center text-sm text-slate-400">Belum ada kelompok yang diampu.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B]">
            <div class="px-5 py-4 border-b border-slate-200 dark:border-[#1E293B]">
                <h2 class="font-bold text-slate-800 dark:text-white">Sesi Terbaru</h2>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-slate-800/60">
                @forelse ($recent as $s)
                    <a href="{{ route('mentor.sessions.show', $s) }}" class="flex items-center gap-4 px-5 py-3.5 hover:bg-slate-50 dark:hover:bg-slate-800/40">
                        <div class="w-10 h-10 rounded-xl grid place-items-center text-xs font-bold text-white bg-gradient-to-br from-violet-500 to-fuchsia-600">
                            P{{ $s->meeting_number }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-slate-700 dark:text-slate-200 truncate">{{ $s->title }}</p>
                            <p class="text-xs text-slate-400 truncate">{{ $s->group->name ?? '-' }} &middot; {{ optional($s->opened_at)->format('d M Y') }}</p>
                        </div>
                        <span class="shrink-0 inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-bold
                            {{ $s->status === 'open' ? 'bg-emerald-500/15 text-emerald-500' : 'bg-slate-500/15 text-slate-400' }}">
                            {{ strtoupper($s->status) }}
                        </span>
                    </a>
                @empty
                    <p class="px-5 py-8 text-center text-sm text-slate-400">Belum ada sesi.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

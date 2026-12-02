@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('heading', 'Dashboard Admin')
@section('subheading', 'Ringkasan kegiatan mentoring Forum Programmer Kaputama')

@section('content')
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4">
        <x-stat label="Divisi" :value="$stats['programs']" accent="blue" icon="M4 6h16M4 12h16M4 18h10" />
        <x-stat label="Kelompok" :value="$stats['groups']" accent="indigo" icon="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87M12 12a4 4 0 100-8 4 4 0 000 8z" />
        <x-stat label="Mentor" :value="$stats['mentors']" accent="violet" icon="M12 14l9-5-9-5-9 5 9 5z" />
        <x-stat label="Anggota" :value="$stats['mentees']" accent="emerald" icon="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0z" />
        <x-stat label="Sesi" :value="$stats['sessions']" accent="amber" icon="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
        <x-stat label="Absensi" :value="$stats['attendances']" accent="rose" icon="M9 17v-6h6v6m-9 4h12a2 2 0 002-2V5a2 2 0 00-2-2H6a2 2 0 00-2 2v14a2 2 0 002 2z" />
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B]">
            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-200 dark:border-[#1E293B]">
                <h2 class="font-bold text-slate-800 dark:text-white">Sesi Terbaru</h2>
                <a href="{{ route('admin.reports.index') }}" class="text-xs font-semibold text-blue-500 hover:underline">Lihat rekap</a>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-slate-800/60">
                @forelse ($recentSessions as $s)
                    <div class="flex items-center gap-4 px-5 py-3.5">
                        <div class="w-10 h-10 rounded-xl grid place-items-center text-xs font-bold text-white bg-gradient-to-br from-blue-500 to-indigo-600">
                            P{{ $s->meeting_number }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-slate-700 dark:text-slate-200 truncate">{{ $s->title }}</p>
                            <p class="text-xs text-slate-400 truncate">
                                {{ $s->group->name ?? '-' }} &middot; {{ $s->group->program->name ?? '-' }} &middot; {{ $s->group->mentor->name ?? '-' }}
                            </p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-bold
                                {{ $s->status === 'open' ? 'bg-emerald-500/15 text-emerald-500' : 'bg-slate-500/15 text-slate-400' }}">
                                {{ strtoupper($s->status) }}
                            </span>
                            <p class="text-[11px] text-slate-400 mt-1">{{ optional($s->opened_at)->format('d M Y') }}</p>
                        </div>
                    </div>
                @empty
                    <p class="px-5 py-8 text-center text-sm text-slate-400">Belum ada sesi pertemuan.</p>
                @endforelse
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] p-5">
                <h2 class="font-bold text-slate-800 dark:text-white mb-4">Rekap Kehadiran</h2>
                @php
                    $total = max(1, $attendanceSummary->sum());
                @endphp
                <div class="space-y-3">
                    @foreach (config('mentoring.attendance_status') as $key => $cfg)
                        @php $count = $attendanceSummary->get($key, 0); @endphp
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="font-semibold text-slate-600 dark:text-slate-300">{{ $cfg['label'] }}</span>
                                <span class="text-slate-400">{{ $count }} ({{ round($count / $total * 100) }}%)</span>
                            </div>
                            <div class="h-2 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                                <div class="h-full rounded-full {{ explode(' ', $cfg['classes'])[0] }}"
                                     style="width: {{ round($count / $total * 100) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] p-5">
                <h2 class="font-bold text-slate-800 dark:text-white mb-4">Divisi Aktif</h2>
                <div class="flex flex-wrap gap-2">
                    @forelse ($programs as $p)
                        <x-badge :color="$p->color_badge" :label="$p->name.' ('.$p->groups_count.')'" />
                    @empty
                        <p class="text-sm text-slate-400">Belum ada divisi.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

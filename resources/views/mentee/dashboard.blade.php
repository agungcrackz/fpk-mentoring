@extends('layouts.app')

@section('title', 'Dashboard Anggota')
@section('heading', 'Halo, '.auth()->user()->name)
@section('subheading', 'Pantau kehadiran dan materi mentoring kamu')

@section('content')
<div class="grid md:grid-cols-3 gap-6" x-data="{ join: false }">
    <div class="md:col-span-2 space-y-6">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat label="Kelompok" :value="$stats['groups']" accent="blue" icon="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87M12 12a4 4 0 100-8 4 4 0 000 8z" />
            <x-stat label="Hadir" :value="$stats['hadir']" accent="emerald" icon="M20 6L9 17l-5-5" />
            <x-stat label="Terlambat" :value="$stats['terlambat']" accent="amber" icon="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            <x-stat label="Alfa" :value="$stats['alfa']" accent="rose" icon="M6 18L18 6M6 6l12 12" />
        </div>

        @if ($openSessions->count())
            <div class="rounded-2xl bg-emerald-500/10 border border-emerald-500/30 p-5">
                <p class="font-bold text-emerald-600 dark:text-emerald-400 mb-3">Sesi sedang berlangsung</p>
                <div class="space-y-2">
                    @foreach ($openSessions as $s)
                        <a href="{{ route('mentee.scan', ['s' => $s->id]) }}"
                           class="flex items-center justify-between gap-3 rounded-xl px-4 py-3 bg-white dark:bg-[#111827] border border-emerald-500/20 hover:border-emerald-500/50">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-700 dark:text-slate-200 truncate">P{{ $s->meeting_number }} - {{ $s->title }}</p>
                                <p class="text-xs text-slate-400 truncate">{{ $s->group->name }} &middot; {{ $s->group->program->name ?? '-' }}</p>
                            </div>
                            <span class="shrink-0 px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-emerald-500">Scan</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B]">
            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-200 dark:border-[#1E293B]">
                <h2 class="font-bold text-slate-800 dark:text-white">Kelompok Saya</h2>
                <button @click="join = true" class="text-xs font-bold text-blue-500 hover:underline">+ Gabung Kelompok</button>
            </div>
            <div class="grid sm:grid-cols-2 gap-4 p-5">
                @forelse ($groups as $g)
                    <a href="{{ route('mentee.groups.show', $g) }}"
                       class="rounded-xl p-4 border border-slate-200 dark:border-[#1E293B] hover:border-blue-500/50 transition">
                        @if ($g->program)
                            <x-badge :color="$g->program->color_badge" :label="$g->program->name" />
                        @endif
                        <p class="mt-2 font-bold text-slate-800 dark:text-white truncate">{{ $g->name }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $g->members_count }} anggota &middot; Mentor {{ $g->mentor->name ?? '-' }}</p>
                    </a>
                @empty
                    <div class="sm:col-span-2 rounded-xl border border-dashed border-slate-300 dark:border-slate-700 p-8 text-center text-sm text-slate-400">
                        Belum ikut kelompok. Gabung pakai kode dari mentor.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B]">
        <div class="px-5 py-4 border-b border-slate-200 dark:border-[#1E293B]">
            <h2 class="font-bold text-slate-800 dark:text-white">Aktivitas Terbaru</h2>
        </div>
        <div class="divide-y divide-slate-100 dark:divide-slate-800/60">
            @forelse ($recent as $att)
                <div class="flex items-center gap-3 px-5 py-3">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-200 truncate">
                            P{{ $att->session->meeting_number }} - {{ $att->session->title }}
                        </p>
                        <p class="text-xs text-slate-400 truncate">{{ $att->session->group->name ?? '-' }}</p>
                    </div>
                    <x-status :status="$att->status" />
                </div>
            @empty
                <p class="px-5 py-8 text-center text-sm text-slate-400">Belum ada aktivitas.</p>
            @endforelse
        </div>
    </div>

    <div x-show="join" x-cloak x-transition.opacity class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm" @click.self="join = false">
        <div class="absolute inset-0 grid place-items-center p-4">
            <div class="w-full max-w-md rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] shadow-2xl">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-[#1E293B]">
                    <h3 class="font-bold text-slate-800 dark:text-white">Gabung Kelompok</h3>
                </div>
                <form method="POST" action="{{ route('mentee.groups.join') }}" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Kode Join</label>
                        <input type="text" name="join_code" required placeholder="Contoh: A1B2C3"
                               class="w-full rounded-xl px-4 py-2.5 text-sm font-mono tracking-widest uppercase bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                        <p class="text-[11px] text-slate-400 mt-1.5">Minta kode ini ke mentor kelompok kamu.</p>
                    </div>
                    <div class="flex gap-3 pt-2">
                        <button type="button" @click="join = false"
                                class="flex-1 py-2.5 rounded-xl text-sm font-bold text-slate-500 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700">Batal</button>
                        <button type="submit"
                                class="flex-1 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700">Gabung</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

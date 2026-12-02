@extends('layouts.app')

@section('title', $group->name)
@section('heading', $group->name)
@section('subheading', ($group->program->name ?? '-').' · Mentor: '.($group->mentor->name ?? '-'))

@section('content')
@php $active = $group->activeSession(); @endphp

<div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('mentee.dashboard') }}" class="text-xs font-semibold text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">← Dashboard</a>
    @if (! $active)
        <form method="POST" action="{{ route('mentee.groups.leave', $group) }}" onsubmit="return confirm('Keluar dari kelompok ini?')">
            @csrf
            <button class="text-xs font-semibold text-rose-500 hover:underline">Keluar Kelompok</button>
        </form>
    @endif
</div>

@if ($active)
    <div class="rounded-2xl p-5 bg-emerald-500/10 border border-emerald-500/30 flex flex-col sm:flex-row sm:items-center gap-4">
        <div class="flex-1">
            <p class="font-bold text-emerald-600 dark:text-emerald-400">Pertemuan {{ $active->meeting_number }} sedang dibuka</p>
            <p class="text-xs text-emerald-600/80 dark:text-emerald-400/70 mt-0.5">{{ $active->title }}</p>
        </div>
        <a href="{{ route('mentee.scan', ['s' => $active->id]) }}"
           class="px-4 py-2.5 rounded-xl text-sm font-bold text-white bg-emerald-500 hover:bg-emerald-600 text-center">Scan / Isi PIN</a>
    </div>
@endif

<div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B]" x-data="{ izin: null }">
    <div class="px-5 py-4 border-b border-slate-200 dark:border-[#1E293B]">
        <h2 class="font-bold text-slate-800 dark:text-white">Riwayat Pertemuan</h2>
    </div>

    <div class="divide-y divide-slate-100 dark:divide-slate-800/60">
        @forelse ($sessions as $s)
            @php $mine = $myAttendances->get($s->id); @endphp
            <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-center gap-3">
                <div class="w-10 h-10 rounded-xl grid place-items-center text-xs font-bold text-white bg-gradient-to-br from-blue-500 to-indigo-600 shrink-0">
                    P{{ $s->meeting_number }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-slate-700 dark:text-slate-200 truncate">{{ $s->title }}</p>
                    <p class="text-xs text-slate-400">
                        {{ optional($s->opened_at)->format('d M Y') }}
                        @if ($s->status === 'open')
                            &middot; <span class="text-emerald-500 font-semibold">Sesi dibuka</span>
                        @endif
                    </p>
                    @if ($s->summary)
                        <p class="text-xs text-slate-400 mt-1 line-clamp-1">{{ $s->summary }}</p>
                    @endif
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    @if ($mine)
                        <x-status :status="$mine->status" />
                    @elseif ($s->status === 'open')
                        <a href="{{ route('mentee.scan', ['s' => $s->id]) }}"
                           class="px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-emerald-500 hover:bg-emerald-600">Absen</a>
                        <button @click="izin = { action: '{{ route('mentee.permission', $s) }}', title: @js($s->title) }"
                                class="px-3 py-1.5 rounded-lg text-xs font-bold text-blue-500 bg-blue-500/10 hover:bg-blue-500/20">Izin</button>
                    @else
                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold bg-slate-500/15 text-slate-400 border border-slate-500/30">Tidak absen</span>
                    @endif
                </div>
            </div>
        @empty
            <p class="px-5 py-8 text-center text-sm text-slate-400">Belum ada pertemuan.</p>
        @endforelse
    </div>

    <div x-show="izin" x-cloak x-transition.opacity class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm" @click.self="izin = null">
        <div class="absolute inset-0 grid place-items-center p-4">
            <div class="w-full max-w-md rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] shadow-2xl">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-[#1E293B]">
                    <h3 class="font-bold text-slate-800 dark:text-white">Ajukan Izin</h3>
                    <p class="text-xs text-slate-400 mt-0.5" x-text="izin?.title"></p>
                </div>
                <form method="POST" :action="izin?.action" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Alasan Izin</label>
                        <textarea name="note" rows="3" required placeholder="Contoh: sakit, ada kegiatan akademik, dll."
                                  class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50"></textarea>
                    </div>
                    <div class="flex gap-3 pt-2">
                        <button type="button" @click="izin = null"
                                class="flex-1 py-2.5 rounded-xl text-sm font-bold text-slate-500 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700">Batal</button>
                        <button type="submit"
                                class="flex-1 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700">Kirim</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

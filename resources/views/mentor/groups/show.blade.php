@extends('layouts.app')

@section('title', $group->name)
@section('heading', $group->name)
@section('subheading', ($group->program->name ?? '-').' · Kode join: '.$group->join_code)

@section('content')
@php $active = $group->activeSession(); @endphp

<div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('mentor.dashboard') }}" class="text-xs font-semibold text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">← Dashboard</a>
</div>

@if ($active)
    <div class="rounded-2xl p-5 bg-emerald-500/10 border border-emerald-500/30 flex flex-col sm:flex-row sm:items-center gap-4">
        <div class="flex-1">
            <p class="font-bold text-emerald-600 dark:text-emerald-400">Sesi aktif: Pertemuan {{ $active->meeting_number }} - {{ $active->title }}</p>
            <p class="text-xs text-emerald-600/80 dark:text-emerald-400/70 mt-0.5">Dibuka {{ $active->opened_at?->diffForHumans() }}</p>
        </div>
        <a href="{{ route('mentor.sessions.show', $active) }}"
           class="px-4 py-2.5 rounded-xl text-sm font-bold text-white bg-emerald-500 hover:bg-emerald-600 text-center">Buka Layar QR</a>
    </div>
@endif

<div class="grid lg:grid-cols-3 gap-6" x-data="{ openSession: false }">
    <div class="lg:col-span-2 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B]">
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-200 dark:border-[#1E293B]">
            <h2 class="font-bold text-slate-800 dark:text-white">Anggota ({{ $members->count() }})</h2>
        </div>
        <div class="divide-y divide-slate-100 dark:divide-slate-800/60 max-h-[500px] overflow-y-auto">
            @forelse ($members as $m)
                <div class="flex items-center gap-4 px-5 py-3">
                    <img src="{{ $m->avatarUrl() }}" alt="{{ $m->name }}" class="w-9 h-9 rounded-full object-cover bg-white shrink-0">

                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-200 truncate">{{ $m->name }}</p>
                        <p class="text-xs text-slate-400 truncate">{{ $m->npm }} &middot; {{ $m->prodi ?: '-' }}</p>
                    </div>
                    <form method="POST" action="{{ route('mentor.groups.members.remove', [$group, $m]) }}"
                          onsubmit="return confirm('Keluarkan {{ $m->name }}?')">
                        @csrf @method('DELETE')
                        <button class="text-xs font-semibold px-3 py-2 rounded-lg text-rose-500 hover:bg-rose-500/10">Keluarkan</button>
                    </form>
                </div>
            @empty
                <p class="px-5 py-8 text-center text-sm text-slate-400">Belum ada anggota.</p>
            @endforelse
        </div>
    </div>

    <div class="space-y-6">
        <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] p-5">
            <h2 class="font-bold text-slate-800 dark:text-white mb-3">Buka Sesi Pertemuan</h2>
            <button @click="openSession = true" @disabled($active)
                    class="w-full py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 disabled:opacity-40 disabled:cursor-not-allowed">
                {{ $active ? 'Tutup sesi aktif dulu' : 'Buka Sesi Baru' }}
            </button>
        </div>

        <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] p-5 space-y-3">
            <h2 class="font-bold text-slate-800 dark:text-white">Tambah Anggota</h2>
            <form method="POST" action="{{ route('mentor.groups.members.add', $group) }}" class="space-y-3">
                @csrf
                <input type="text" name="npm" placeholder="NPM (8 digit)" required
                       inputmode="numeric" maxlength="8" pattern="[0-9]{8}"
                       class="w-full rounded-xl px-4 py-2.5 text-sm font-mono tracking-wider bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                <input type="text" name="name" placeholder="Nama lengkap" required
                       class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                <input type="email" name="email" placeholder="nama@gmail.com"
                       class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                <select name="prodi"
                        class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                    <option value="">Pilih prodi (opsional)</option>
                    @foreach (config('mentoring.prodi_list') as $p)
                        <option value="{{ $p }}" @selected(old('prodi') === $p)>{{ $p }}</option>
                    @endforeach
                </select>
                <input type="text" name="phone" placeholder="No. WA (opsional)"
                       class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                <button class="w-full py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700">Tambah</button>
            </form>
        </div>
    </div>

    <div x-show="openSession" x-cloak x-transition.opacity class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm" @click.self="openSession = false">
        <div class="absolute inset-0 grid place-items-center p-4">
            <div class="w-full max-w-lg rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] shadow-2xl">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-[#1E293B]">
                    <h3 class="font-bold text-slate-800 dark:text-white">Buka Sesi Pertemuan</h3>
                </div>
                <form method="POST" action="{{ route('mentor.sessions.open', $group) }}" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Pertemuan Ke-</label>
                        <input type="number" name="meeting_number" min="1" max="99" value="{{ ($group->sessions()->max('meeting_number') ?? 0) + 1 }}" required
                               class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Judul Materi</label>
                        <input type="text" name="title" required placeholder="Contoh: Dasar Laravel & MVC"
                               class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Toleransi Telat (menit)</label>
                        <input type="number" name="late_after_minutes" min="0" max="180" value="15" required
                               class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                    </div>
                    <div class="flex gap-3 pt-2">
                        <button type="button" @click="openSession = false"
                                class="flex-1 py-2.5 rounded-xl text-sm font-bold text-slate-500 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700">Batal</button>
                        <button type="submit"
                                class="flex-1 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700">Buka Sesi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

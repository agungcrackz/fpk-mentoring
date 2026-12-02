@extends('layouts.app')

@section('title', $mentor->name)
@section('heading', $mentor->name)
@section('subheading', 'Mentor · '.$mentor->npm)

@section('content')
<div class="flex flex-wrap items-center gap-2">
    <a href="{{ route('admin.mentors.index') }}" class="text-xs font-semibold text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">← Kembali ke daftar mentor</a>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B]">
            <div class="px-5 py-4 border-b border-slate-200 dark:border-[#1E293B]">
                <h2 class="font-bold text-slate-800 dark:text-white">Kelompok Dibimbing ({{ $groups->count() }})</h2>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-slate-800/60">
                @forelse ($groups as $g)
                    <a href="{{ route('admin.groups.show', $g) }}" class="flex items-center gap-4 px-5 py-3.5 hover:bg-slate-50 dark:hover:bg-slate-800/40">
                        <div class="w-10 h-10 rounded-xl grid place-items-center text-xs font-bold text-white bg-gradient-to-br from-blue-500 to-indigo-600 shrink-0">
                            {{ $g->members_count }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-slate-700 dark:text-slate-200 truncate">{{ $g->name }}</p>
                            <p class="text-xs text-slate-400 truncate">{{ $g->program->name ?? '-' }} &middot; {{ $g->schedule_info ?: 'Jadwal belum diatur' }}</p>
                        </div>
                        <span class="shrink-0 text-[11px] font-mono font-bold px-2 py-1 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-300">{{ $g->join_code }}</span>
                    </a>
                @empty
                    <p class="px-5 py-8 text-center text-sm text-slate-400">Belum membimbing kelompok apa pun.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] p-5" x-data="{ edit: false }">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-slate-800 dark:text-white">Data Mentor</h2>
                <button @click="edit = !edit" class="text-xs font-semibold text-blue-500 hover:underline" x-text="edit ? 'Batal' : 'Edit'"></button>
            </div>

            <div x-show="!edit" class="space-y-2 text-sm">
                <div class="flex justify-between gap-4">
                    <span class="text-slate-400">NPM / ID</span>
                    <span class="font-mono font-semibold text-slate-700 dark:text-slate-200">{{ $mentor->npm }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-slate-400">Email</span>
                    <span class="font-semibold text-slate-700 dark:text-slate-200 truncate">{{ $mentor->email }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-slate-400">Prodi</span>
                    <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $mentor->prodi ?: '-' }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-slate-400">No. WA</span>
                    <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $mentor->phone ?: '-' }}</span>
                </div>
            </div>

            <form x-show="edit" x-cloak method="POST" action="{{ route('admin.mentors.update', $mentor) }}" class="space-y-3">
                @csrf @method('PUT')
                <input type="text" name="npm" value="{{ $mentor->npm }}" required placeholder="NPM / ID"
                       class="w-full rounded-xl px-4 py-2.5 text-sm font-mono bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                <input type="text" name="name" value="{{ $mentor->name }}" required placeholder="Nama"
                       class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                <input type="text" name="email" value="{{ $mentor->email }}" required placeholder="Email"
                       class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                <select name="prodi" required
                        class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                    <option value="">Pilih prodi</option>
                    @foreach (config('mentoring.prodi_list') as $p)
                        <option value="{{ $p }}" @selected($mentor->prodi === $p)>{{ $p }}</option>
                    @endforeach
                </select>
                <input type="text" name="phone" value="{{ $mentor->phone }}" placeholder="No. WhatsApp"
                       class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                <button class="w-full py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700">Simpan</button>
            </form>
        </div>

        <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] p-5" x-data="{ open: false }">
            <h2 class="font-bold text-slate-800 dark:text-white mb-3">Reset Password</h2>
            <button @click="open = !open" x-show="!open"
                    class="w-full py-2.5 rounded-xl text-sm font-bold text-amber-500 bg-amber-500/10 hover:bg-amber-500/20">
                Set Password Baru
            </button>
            <form x-show="open" x-cloak method="POST" action="{{ route('admin.mentors.reset', $mentor) }}" class="space-y-3">
                @csrf
                <input type="text" name="password" required placeholder="Password baru (min 6)"
                       class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                <input type="text" name="password_confirmation" required placeholder="Ulangi password baru"
                       class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                <button class="w-full py-2.5 rounded-xl text-sm font-bold text-white bg-amber-500 hover:bg-amber-600">Simpan Password</button>
            </form>
        </div>

        <form method="POST" action="{{ route('admin.mentors.destroy', $mentor) }}" onsubmit="return confirm('Hapus mentor {{ $mentor->name }}?')">
            @csrf @method('DELETE')
            <button class="w-full py-2.5 rounded-xl text-sm font-bold text-rose-500 bg-rose-500/10 hover:bg-rose-500/20">Hapus Mentor</button>
        </form>
    </div>
</div>
@endsection

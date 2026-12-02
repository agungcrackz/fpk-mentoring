@extends('layouts.app')

@section('title', $user->name)
@section('heading', $user->name)
@section('subheading', $user->npm.' · '.($user->prodi ?: '-'))

@section('content')
<div class="flex flex-wrap items-center gap-2">
    <a href="{{ route('admin.members.index') }}" class="text-xs font-semibold text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">← Kembali ke daftar anggota</a>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat label="Hadir" :value="$summary->get('hadir', 0)" accent="emerald" icon="M20 6L9 17l-5-5" />
            <x-stat label="Terlambat" :value="$summary->get('terlambat', 0)" accent="amber" icon="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            <x-stat label="Izin" :value="$summary->get('izin', 0)" accent="blue" icon="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            <x-stat label="Alfa" :value="$summary->get('alfa', 0)" accent="rose" icon="M6 18L18 6M6 6l12 12" />
        </div>

        <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B]">
            <div class="px-5 py-4 border-b border-slate-200 dark:border-[#1E293B]">
                <h2 class="font-bold text-slate-800 dark:text-white">Riwayat Kehadiran Terbaru</h2>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-slate-800/60 max-h-[460px] overflow-y-auto">
                @forelse ($attendances as $a)
                    <div class="flex items-center gap-4 px-5 py-3">
                        <div class="w-10 h-10 rounded-xl grid place-items-center text-xs font-bold text-white bg-gradient-to-br from-blue-500 to-indigo-600 shrink-0">
                            P{{ $a->session->meeting_number ?? '-' }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-slate-700 dark:text-slate-200 truncate">{{ $a->session->title ?? '-' }}</p>
                            <p class="text-xs text-slate-400 truncate">
                                {{ $a->session->group->name ?? '-' }}
                                @if ($a->checked_in_at) &middot; {{ $a->checked_in_at->format('d M Y H:i') }} @endif
                            </p>
                        </div>
                        <x-status :status="$a->status" />
                    </div>
                @empty
                    <p class="px-5 py-10 text-center text-sm text-slate-400">Belum ada riwayat kehadiran.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] p-5" x-data="{ edit: false }">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-slate-800 dark:text-white">Data Anggota</h2>
                <button @click="edit = !edit" class="text-xs font-semibold text-blue-500 hover:underline" x-text="edit ? 'Batal' : 'Edit'"></button>
            </div>

            <div x-show="!edit" class="space-y-2 text-sm">
                <div class="flex justify-between gap-4">
                    <span class="text-slate-400">NPM</span>
                    <span class="font-mono font-semibold text-slate-700 dark:text-slate-200">{{ $user->npm }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-slate-400">Email</span>
                    <span class="font-semibold text-slate-700 dark:text-slate-200 truncate">{{ $user->email }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-slate-400">Prodi</span>
                    <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $user->prodi ?: '-' }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-slate-400">No. WA</span>
                    <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $user->phone ?: '-' }}</span>
                </div>
                <div class="flex justify-between gap-4">
                    <span class="text-slate-400">Status</span>
                    <span class="font-semibold text-slate-700 dark:text-slate-200 capitalize">{{ $user->status }}</span>
                </div>
            </div>

            <form x-show="edit" x-cloak method="POST" action="{{ route('admin.members.update', $user) }}" class="space-y-3">
                @csrf @method('PUT')
                <input type="text" name="name" value="{{ $user->name }}" required placeholder="Nama"
                       class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                <input type="email" name="email" value="{{ $user->email }}" required placeholder="nama@gmail.com"
                       class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                <select name="prodi"
                        class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                    <option value="">Pilih prodi</option>
                    @foreach (config('mentoring.prodi_list') as $p)
                        <option value="{{ $p }}" @selected($user->prodi === $p)>{{ $p }}</option>
                    @endforeach
                </select>
                <input type="text" name="phone" value="{{ $user->phone }}" placeholder="No. WhatsApp"
                       class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                <button class="w-full py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700">Simpan</button>
            </form>

            <form method="POST" action="{{ route('admin.members.reset', $user) }}" class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-800/60"
                  onsubmit="return confirm('Reset password {{ $user->name }} ke NPM?')">
                @csrf
                <button class="w-full py-2.5 rounded-xl text-sm font-bold text-amber-500 bg-amber-500/10 hover:bg-amber-500/20">Reset Password ke NPM</button>
            </form>
        </div>

        <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] p-5">
            <h2 class="font-bold text-slate-800 dark:text-white mb-3">Kelompok Diikuti</h2>
            @forelse ($user->groups as $g)
                <a href="{{ route('admin.groups.show', $g) }}" class="block rounded-xl p-3 border border-slate-200 dark:border-[#1E293B] hover:border-blue-500/50 mb-2">
                    @if ($g->program)
                        <x-badge :color="$g->program->color_badge" :label="$g->program->name" />
                    @endif
                    <p class="mt-1.5 font-semibold text-sm text-slate-700 dark:text-slate-200">{{ $g->name }}</p>
                    <p class="text-xs text-slate-400">Mentor {{ $g->mentor->name ?? '-' }}</p>
                </a>
            @empty
                <p class="text-sm text-slate-400">Belum bergabung ke kelompok mana pun.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Anggota')
@section('heading', 'Anggota')
@section('subheading', 'Daftar semua anggota mentoring di seluruh kelompok')

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="rounded-2xl p-4 bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B]">
        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Total Anggota</p>
        <p class="text-2xl font-extrabold text-slate-700 dark:text-slate-200">{{ $stats['total'] }}</p>
    </div>
    <div class="rounded-2xl p-4 bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B]">
        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Aktif</p>
        <p class="text-2xl font-extrabold text-emerald-500">{{ $stats['approved'] }}</p>
    </div>
    <div class="rounded-2xl p-4 bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B]">
        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Menunggu</p>
        <p class="text-2xl font-extrabold text-amber-500">{{ $stats['pending'] }}</p>
    </div>
    <div class="rounded-2xl p-4 bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B]">
        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Ditolak</p>
        <p class="text-2xl font-extrabold text-rose-500">{{ $stats['rejected'] }}</p>
    </div>
</div>

<div class="mt-6 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B]">
    <form method="GET" class="flex flex-wrap gap-3 items-center px-5 py-4 border-b border-slate-200 dark:border-[#1E293B]">
        <div class="relative flex-1 min-w-[200px]">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / NPM / email"
                   class="w-full rounded-xl pl-10 pr-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
            <svg class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
            </svg>
        </div>

        <select name="prodi" onchange="this.form.submit()"
                class="rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
            <option value="">Semua Prodi</option>
            @foreach ($prodiList as $p)
                <option value="{{ $p }}" @selected(request('prodi') === $p)>{{ $p }}</option>
            @endforeach
        </select>

        <select name="group" onchange="this.form.submit()"
                class="rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
            <option value="">Semua Kelompok</option>
            @foreach ($groups as $g)
                <option value="{{ $g->id }}" @selected(request('group') == $g->id)>{{ $g->name }}</option>
            @endforeach
        </select>

        <select name="status" onchange="this.form.submit()"
                class="rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
            <option value="">Semua Status</option>
            @foreach (['approved' => 'Aktif', 'pending' => 'Menunggu', 'rejected' => 'Ditolak'] as $key => $label)
                <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
            @endforeach
        </select>

        <button class="px-4 py-2.5 rounded-xl text-sm font-bold text-blue-500 bg-blue-500/10 hover:bg-blue-500/20">Terapkan</button>

        @if (request()->hasAny(['search', 'prodi', 'group', 'status']))
            <a href="{{ route('admin.members.index') }}" class="text-sm font-semibold text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs text-slate-400 border-b border-slate-200 dark:border-[#1E293B]">
                    <th class="px-5 py-3 font-semibold">Anggota</th>
                    <th class="px-5 py-3 font-semibold">Prodi</th>
                    <th class="px-5 py-3 font-semibold">Kontak</th>
                    <th class="px-5 py-3 font-semibold">Kelompok</th>
                    <th class="px-5 py-3 font-semibold">Status</th>
                    <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
                @forelse ($members as $m)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/30">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $m->avatarUrl() }}" alt="{{ $m->name }}" class="w-9 h-9 rounded-full object-cover bg-white shrink-0">
                                <div class="min-w-0">
                                    <p class="font-semibold text-slate-700 dark:text-slate-200 truncate">{{ $m->name }}</p>
                                    <p class="text-xs text-slate-400 font-mono">{{ $m->npm }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-slate-500 dark:text-slate-400">{{ $m->prodi ?: '-' }}</td>
                        <td class="px-5 py-3">
                            <p class="text-xs text-slate-500 dark:text-slate-400 truncate max-w-[200px]">{{ $m->email }}</p>
                            @if ($m->phone)
                                <p class="text-xs text-slate-400">{{ $m->phone }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex flex-wrap gap-1 max-w-[240px]">
                                @forelse ($m->groups as $g)
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-semibold bg-blue-500/10 text-blue-500 border border-blue-500/20">
                                        {{ $g->name }}
                                    </span>
                                @empty
                                    <span class="text-xs text-slate-400">Belum ada kelompok</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-5 py-3">
                            <x-account-status :status="$m->status" />
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('admin.members.show', $m) }}"
                                   class="text-xs font-semibold px-3 py-2 rounded-lg text-blue-500 hover:bg-blue-500/10">Detail</a>
                                <form method="POST" action="{{ route('admin.members.destroy', $m) }}"
                                      onsubmit="return confirm('Hapus anggota {{ $m->name }}?')">
                                    @csrf @method('DELETE')
                                    <button class="text-xs font-semibold px-3 py-2 rounded-lg text-rose-500 hover:bg-rose-500/10">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-400">Tidak ada anggota yang cocok dengan filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-5 py-4">{{ $members->links() }}</div>
</div>
@endsection

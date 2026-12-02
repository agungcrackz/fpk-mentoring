@extends('layouts.app')

@section('title', 'Pendaftaran Anggota')
@section('heading', 'Pendaftaran Anggota')
@section('subheading', 'Setujui atau tolak pendaftaran akun anggota baru')

@section('content')
<div x-data="{ tolak: null }">
    <div class="grid grid-cols-3 gap-4">
        <a href="{{ route('admin.registrations.index', ['status' => 'pending']) }}"
           class="rounded-2xl p-4 border transition {{ $status === 'pending' ? 'bg-amber-500/10 border-amber-500/40' : 'bg-white dark:bg-[#111827] border-slate-200 dark:border-[#1E293B]' }}">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Menunggu</p>
            <p class="text-2xl font-extrabold {{ $status === 'pending' ? 'text-amber-500' : 'text-slate-700 dark:text-slate-200' }}">{{ $counts['pending'] }}</p>
        </a>
        <a href="{{ route('admin.registrations.index', ['status' => 'approved']) }}"
           class="rounded-2xl p-4 border transition {{ $status === 'approved' ? 'bg-emerald-500/10 border-emerald-500/40' : 'bg-white dark:bg-[#111827] border-slate-200 dark:border-[#1E293B]' }}">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Disetujui</p>
            <p class="text-2xl font-extrabold {{ $status === 'approved' ? 'text-emerald-500' : 'text-slate-700 dark:text-slate-200' }}">{{ $counts['approved'] }}</p>
        </a>
        <a href="{{ route('admin.registrations.index', ['status' => 'rejected']) }}"
           class="rounded-2xl p-4 border transition {{ $status === 'rejected' ? 'bg-rose-500/10 border-rose-500/40' : 'bg-white dark:bg-[#111827] border-slate-200 dark:border-[#1E293B]' }}">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Ditolak</p>
            <p class="text-2xl font-extrabold {{ $status === 'rejected' ? 'text-rose-500' : 'text-slate-700 dark:text-slate-200' }}">{{ $counts['rejected'] }}</p>
        </a>
    </div>

    <div class="mt-6 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B]">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-5 py-4 border-b border-slate-200 dark:border-[#1E293B]">
            <h2 class="font-bold text-slate-800 dark:text-white capitalize">Daftar {{ $status === 'pending' ? 'Menunggu Persetujuan' : ($status === 'approved' ? 'Disetujui' : 'Ditolak') }}</h2>
            <form method="GET" class="flex gap-2">
                <input type="hidden" name="status" value="{{ $status }}">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / NPM"
                       class="rounded-xl px-4 py-2 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                <button class="px-4 py-2 rounded-xl text-sm font-bold text-blue-500 bg-blue-500/10 hover:bg-blue-500/20">Cari</button>
            </form>
        </div>

        <div class="divide-y divide-slate-100 dark:divide-slate-800/60">
            @forelse ($registrations as $r)
                <div class="flex flex-col sm:flex-row sm:items-center gap-3 px-5 py-4">
                    <img src="{{ $r->avatarUrl() }}" alt="{{ $r->name }}" class="w-10 h-10 rounded-full object-cover bg-white shrink-0">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-200 truncate">{{ $r->name }}</p>
                        <p class="text-xs text-slate-400 truncate">
                            {{ $r->npm }} &middot; {{ $r->email }}
                            @if ($r->prodi) &middot; {{ $r->prodi }} @endif
                            @if ($r->phone) &middot; {{ $r->phone }} @endif
                        </p>
                        <p class="text-[11px] text-slate-400 mt-0.5">
                            Daftar {{ $r->created_at->diffForHumans() }}
                            @if ($r->reviewed_at)
                                &middot; ditinjau {{ $r->reviewed_at->diffForHumans() }}
                                @if ($r->reviewer) oleh {{ $r->reviewer->name }} @endif
                            @endif
                        </p>
                        @if ($r->status === 'rejected' && $r->reject_reason)
                            <p class="text-[11px] text-rose-500 mt-0.5">Alasan: {{ $r->reject_reason }}</p>
                        @endif
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        @if ($r->status === 'pending')
                            <form method="POST" action="{{ route('admin.registrations.approve', $r) }}">
                                @csrf
                                <button class="px-3 py-2 rounded-lg text-xs font-bold text-emerald-500 bg-emerald-500/10 hover:bg-emerald-500/20">Terima</button>
                            </form>
                            <button @click="tolak = { action: '{{ route('admin.registrations.reject', $r) }}', name: @js($r->name) }"
                                    class="px-3 py-2 rounded-lg text-xs font-bold text-rose-500 bg-rose-500/10 hover:bg-rose-500/20">Tolak</button>
                        @elseif ($r->status === 'approved')
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold bg-emerald-500/15 text-emerald-500 border border-emerald-500/30">Disetujui</span>
                        @else
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold bg-rose-500/15 text-rose-500 border border-rose-500/30">Ditolak</span>
                            <form method="POST" action="{{ route('admin.registrations.approve', $r) }}">
                                @csrf
                                <button class="px-3 py-2 rounded-lg text-xs font-bold text-emerald-500 bg-emerald-500/10 hover:bg-emerald-500/20">Terima</button>
                            </form>
                        @endif

                        @if ($r->status !== 'approved')
                            <form method="POST" action="{{ route('admin.registrations.destroy', $r) }}" onsubmit="return confirm('Hapus data pendaftaran {{ $r->name }}?')">
                                @csrf @method('DELETE')
                                <button class="px-3 py-2 rounded-lg text-xs font-bold text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800">Hapus</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p class="px-5 py-10 text-center text-sm text-slate-400">Tidak ada data pendaftaran di kategori ini.</p>
            @endforelse
        </div>

        <div class="px-5 py-4">{{ $registrations->links() }}</div>
    </div>

    <div x-show="tolak" x-cloak x-transition.opacity class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm" @click.self="tolak = null">
        <div class="absolute inset-0 grid place-items-center p-4">
            <div class="w-full max-w-md rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] shadow-2xl">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-[#1E293B]">
                    <h3 class="font-bold text-slate-800 dark:text-white">Tolak Pendaftaran</h3>
                    <p class="text-xs text-slate-400 mt-0.5" x-text="tolak?.name"></p>
                </div>
                <form method="POST" :action="tolak?.action" class="p-6 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Alasan Penolakan (opsional)</label>
                        <textarea name="reject_reason" rows="3" placeholder="Contoh: data tidak valid, bukan mahasiswa aktif, dll."
                                  class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50"></textarea>
                    </div>
                    <div class="flex gap-3 pt-2">
                        <button type="button" @click="tolak = null"
                                class="flex-1 py-2.5 rounded-xl text-sm font-bold text-slate-500 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700">Batal</button>
                        <button type="submit"
                                class="flex-1 py-2.5 rounded-xl text-sm font-bold text-white bg-rose-500 hover:bg-rose-600">Tolak</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

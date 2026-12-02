@extends('layouts.app')

@section('title', 'Sesi P'.$session->meeting_number)
@section('heading', 'Pertemuan '.$session->meeting_number.' - '.$session->title)
@section('subheading', ($session->group->name ?? '-').' · '.($session->group->program->name ?? '-'))

@push('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
@php
    $isOpen = $session->isOpen();
    $pending = $session->attendances->filter(fn ($a) => $a->status === 'izin' && str_contains((string) $a->note, 'menunggu konfirmasi mentor'));
@endphp

<div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('mentor.groups.show', $session->group) }}" class="text-xs font-semibold text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">← Kembali ke kelompok</a>
    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold
        {{ $isOpen ? 'bg-emerald-500/15 text-emerald-500' : 'bg-slate-500/15 text-slate-400' }}">
        <span class="w-1.5 h-1.5 rounded-full {{ $isOpen ? 'bg-emerald-500 animate-pulse' : 'bg-slate-400' }}"></span>
        {{ $isOpen ? 'SESI AKTIF' : 'SESI DITUTUP' }}
    </span>
</div>

<div class="grid lg:grid-cols-5 gap-6">
    @if ($isOpen)
        <div class="lg:col-span-2 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] p-6 text-center"
             x-data="qrPanel({{ $session->id }})" x-init="start()">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Scan QR Absensi</p>

            <div class="mt-4 mx-auto w-72 h-72 max-w-full rounded-2xl bg-white grid place-items-center p-3 border border-slate-200 dark:border-[#1E293B]">
                <img :src="qrUrl" alt="QR Code" class="w-full h-full object-contain" x-show="!loading">
                <div x-show="loading" class="text-slate-400 text-sm">Memuat QR...</div>
            </div>

            <div class="mt-4 inline-flex items-center gap-2 text-xs text-slate-400">
                <svg class="w-4 h-4 animate-spin" :class="!loading && 'hidden'" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
                </svg>
                <span>Refresh otomatis tiap <span x-text="ttl"></span> detik</span>
            </div>

            <div class="mt-5 pt-5 border-t border-slate-100 dark:border-slate-800/60">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">PIN Cadangan</p>
                <p class="mt-1 text-4xl font-mono font-extrabold tracking-[0.35em] text-blue-500" x-text="pin"></p>
            </div>

            <div class="mt-5 text-left text-xs text-slate-400 bg-slate-50 dark:bg-[#090D16] rounded-xl p-3">
                Link scan: <span class="font-mono break-all text-slate-500 dark:text-slate-300">{{ $scanUrl }}</span>
            </div>
        </div>
    @else
        <div class="lg:col-span-2 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] p-6 text-center">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Sesi Sudah Ditutup</p>
            <a href="{{ route('mentor.sessions.summary', $session) }}"
               class="mt-4 inline-block px-4 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700">
                Lihat Ringkasan
            </a>
        </div>
    @endif

    <div class="lg:col-span-3 space-y-6">
        @if ($pending->count() && $isOpen)
            <div class="rounded-2xl bg-white dark:bg-[#111827] border border-amber-500/40">
                <div class="px-5 py-4 border-b border-slate-200 dark:border-[#1E293B]">
                    <h2 class="font-bold text-amber-500">Pengajuan Izin ({{ $pending->count() }})</h2>
                </div>
                <div class="divide-y divide-slate-100 dark:divide-slate-800/60">
                    @foreach ($pending as $att)
                        <div class="flex flex-col sm:flex-row sm:items-center gap-3 px-5 py-3.5">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">{{ $att->mentee->name }}</p>
                                <p class="text-xs text-slate-400">{{ $att->mentee->npm }} &middot; {{ explode(' | ', (string) $att->note)[0] }}</p>
                            </div>
                            <div class="flex gap-2">
                                <form method="POST" action="{{ route('mentor.sessions.attendance.decide', [$session, $att]) }}">
                                    @csrf
                                    <input type="hidden" name="decision" value="approve">
                                    <button class="px-3 py-2 rounded-lg text-xs font-bold text-emerald-500 bg-emerald-500/10 hover:bg-emerald-500/20">Setujui</button>
                                </form>
                                <form method="POST" action="{{ route('mentor.sessions.attendance.decide', [$session, $att]) }}">
                                    @csrf
                                    <input type="hidden" name="decision" value="reject">
                                    <button class="px-3 py-2 rounded-lg text-xs font-bold text-rose-500 bg-rose-500/10 hover:bg-rose-500/20">Tolak</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B]">
            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-200 dark:border-[#1E293B]">
                <h2 class="font-bold text-slate-800 dark:text-white">Daftar Kehadiran</h2>
                <span class="text-xs text-slate-400" x-data="{ n: {{ $session->attendances->count() }} }">{{ $session->group->members->count() }} anggota</span>
            </div>

            <div class="divide-y divide-slate-100 dark:divide-slate-800/60 max-h-[560px] overflow-y-auto" id="attendanceList">
                @forelse ($session->group->members as $member)
                    @php $att = $attended->get($member->id); @endphp
                    <div class="flex items-center gap-4 px-5 py-3">
                        <img src="{{ $member->avatarUrl() }}" alt="{{ $member->name }}" class="w-9 h-9 rounded-full object-cover bg-white shrink-0">

                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-slate-700 dark:text-slate-200 truncate">{{ $member->name }}</p>
                            <p class="text-xs text-slate-400">
                                {{ $member->npm }}
                                @if ($att?->checked_in_at) &middot; {{ $att->checked_in_at->format('H:i:s') }} @endif
                            </p>
                        </div>
                        @if ($att)
                            <x-status :status="$att->status" />
                        @else
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold bg-slate-500/15 text-slate-400 border border-slate-500/30">Belum</span>
                        @endif
                    </div>
                @empty
                    <p class="px-5 py-8 text-center text-sm text-slate-400">Belum ada anggota di kelompok ini.</p>
                @endforelse
            </div>
        </div>

        @if ($isOpen)
            <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] p-5" x-data="{ close: false }">
                <button @click="close = true"
                        class="w-full py-2.5 rounded-xl text-sm font-bold text-white bg-rose-500 hover:bg-rose-600">
                    Tutup Sesi & Isi Ringkasan
                </button>

                <div x-show="close" x-cloak x-transition.opacity class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm" @click.self="close = false">
                    <div class="absolute inset-0 grid place-items-center p-4 overflow-y-auto">
                        <div class="w-full max-w-lg my-8 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] shadow-2xl">
                            <div class="px-6 py-4 border-b border-slate-200 dark:border-[#1E293B]">
                                <h3 class="font-bold text-slate-800 dark:text-white">Tutup Sesi Pertemuan</h3>
                            </div>
                            <form method="POST" action="{{ route('mentor.sessions.close', $session) }}" enctype="multipart/form-data" class="p-6 space-y-4">
                                @csrf
                                <div>
                                    <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Ringkasan Materi</label>
                                    <textarea name="summary" rows="4" required placeholder="Tulis ringkasan materi pertemuan..."
                                              class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50"></textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Foto Dokumentasi (opsional)</label>
                                    <input type="file" name="documentation_photo" accept="image/*"
                                           class="w-full text-sm text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-500/10 file:text-blue-500 hover:file:bg-blue-500/20">
                                </div>
                                <p class="text-xs text-slate-400">Anggota yang belum absen akan otomatis berstatus <span class="font-semibold">alfa</span>.</p>
                                <div class="flex gap-3 pt-2">
                                    <button type="button" @click="close = false"
                                            class="flex-1 py-2.5 rounded-xl text-sm font-bold text-slate-500 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700">Batal</button>
                                    <button type="submit"
                                            class="flex-1 py-2.5 rounded-xl text-sm font-bold text-white bg-rose-500 hover:bg-rose-600">Tutup Sesi</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    function qrPanel(sessionId) {
        return {
            loading: true,
            ttl: {{ config('mentoring.qr_ttl') }},
            pin: '-',
            qrUrl: '',
            timer: null,
            async refresh() {
                try {
                    const res = await fetch(`/mentor/sessions/${sessionId}/token`, {
                        headers: { 'Accept': 'application/json' }
                    });

                    if (res.status === 409) {
                        clearInterval(this.timer);
                        location.reload();
                        return;
                    }

                    const data = await res.json();
                    this.pin = data.pin;
                    this.ttl = data.ttl;
                    this.qrUrl = `/mentor/sessions/${sessionId}/qr?t=${Date.now()}`;
                    this.loading = false;
                } catch (e) {
                    this.loading = false;
                }
            },
            start() {
                this.refresh();
                this.timer = setInterval(() => this.refresh(), this.ttl * 1000);
            }
        };
    }
</script>
@endpush

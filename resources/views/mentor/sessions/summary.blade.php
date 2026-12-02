@extends('layouts.app')

@section('title', 'Ringkasan P'.$session->meeting_number)
@section('heading', 'Ringkasan Pertemuan '.$session->meeting_number)
@section('subheading', $session->title)

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('mentor.groups.show', $session->group) }}" class="text-xs font-semibold text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">← Kembali ke kelompok</a>
    <a href="{{ route('mentor.dashboard') }}" class="text-xs font-semibold text-blue-500 hover:underline">Dashboard</a>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <x-stat label="Hadir" :value="$counts->get('hadir', 0)" accent="emerald" icon="M20 6L9 17l-5-5" />
    <x-stat label="Terlambat" :value="$counts->get('terlambat', 0)" accent="amber" icon="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
    <x-stat label="Izin" :value="$counts->get('izin', 0)" accent="blue" icon="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
    <x-stat label="Alfa" :value="$counts->get('alfa', 0)" accent="rose" icon="M6 18L18 6M6 6l12 12" />
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] p-5">
            <h2 class="font-bold text-slate-800 dark:text-white mb-2">Jurnal Materi</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400 whitespace-pre-line">{{ $session->summary ?: 'Tidak ada ringkasan.' }}</p>
            <p class="mt-3 text-xs text-slate-400">
                Dibuka {{ optional($session->opened_at)->format('d M Y H:i') }}
                @if ($session->closed_at) &middot; Ditutup {{ $session->closed_at->format('d M Y H:i') }} @endif
            </p>
        </div>

        @if ($session->documentation_photo)
            <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] p-5">
                <h2 class="font-bold text-slate-800 dark:text-white mb-3">Foto Dokumentasi</h2>
                <img src="{{ Storage::url($session->documentation_photo) }}" alt="Dokumentasi" class="rounded-xl w-full object-cover">
            </div>
        @endif
    </div>

    <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B]">
        <div class="px-5 py-4 border-b border-slate-200 dark:border-[#1E293B]">
            <h2 class="font-bold text-slate-800 dark:text-white">Detail Kehadiran</h2>
        </div>
        <div class="divide-y divide-slate-100 dark:divide-slate-800/60 max-h-[560px] overflow-y-auto">
            @forelse ($session->attendances->sortBy('mentee.name') as $att)
                <div class="flex items-center gap-3 px-5 py-3">
                    <img src="{{ $att->mentee->avatarUrl() }}" alt="{{ $att->mentee->name }}" class="w-9 h-9 rounded-full object-cover bg-white shrink-0">

                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-200 truncate">{{ $att->mentee->name }}</p>
                        <p class="text-xs text-slate-400">
                            {{ $att->mentee->npm }}
                            @if ($att->checked_in_at) &middot; {{ $att->checked_in_at->format('H:i') }} @endif
                        </p>
                    </div>
                    <x-status :status="$att->status" />
                </div>
            @empty
                <p class="px-5 py-8 text-center text-sm text-slate-400">Tidak ada data kehadiran.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

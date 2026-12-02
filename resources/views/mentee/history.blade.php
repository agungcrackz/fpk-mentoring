@extends('layouts.app')

@section('title', 'Riwayat Kehadiran')
@section('heading', 'Riwayat Kehadiran')
@section('subheading', 'Catatan absensi dan materi dari seluruh kelompok')

@section('content')
<div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs uppercase tracking-wide text-slate-400 border-b border-slate-200 dark:border-[#1E293B]">
                    <th class="px-4 py-3">Pertemuan</th>
                    <th class="px-4 py-3">Kelompok</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Materi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
                @forelse ($attendances as $att)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40 align-top">
                        <td class="px-4 py-3">
                            <p class="font-semibold text-slate-700 dark:text-slate-200">P{{ $att->session->meeting_number }}</p>
                            <p class="text-xs text-slate-400">{{ $att->session->title }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-slate-600 dark:text-slate-300">{{ $att->session->group->name }}</p>
                            <p class="text-xs text-slate-400">{{ $att->session->group->program->name ?? '-' }}</p>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-500">
                            {{ optional($att->session->opened_at)->format('d M Y') }}
                            @if ($att->checked_in_at)
                                <br><span class="text-slate-400">Masuk {{ $att->checked_in_at->format('H:i') }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3"><x-status :status="$att->status" /></td>
                        <td class="px-4 py-3 text-xs text-slate-500 max-w-xs">
                            {{ Str::limit($att->session->summary, 90) ?: '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-sm text-slate-400">Belum ada riwayat kehadiran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">{{ $attendances->links() }}</div>
@endsection

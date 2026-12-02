@extends('layouts.app')

@section('title', 'Rekap & LPJ')
@section('heading', 'Rekap & LPJ')
@section('subheading', 'Laporan absensi dan jurnal materi mentoring')

@section('content')
<div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] p-5">
    <form method="GET" class="grid sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
        <div>
            <label class="block text-xs font-semibold mb-1.5 text-slate-500 dark:text-slate-400">Divisi</label>
            <select name="program" class="w-full rounded-xl px-3 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                <option value="">Semua</option>
                @foreach ($programs as $p)
                    <option value="{{ $p->id }}" @selected(request('program') == $p->id)>{{ $p->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1.5 text-slate-500 dark:text-slate-400">Pertemuan Ke-</label>
            <input type="number" name="meeting" value="{{ request('meeting') }}" min="1"
                   class="w-full rounded-xl px-3 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1.5 text-slate-500 dark:text-slate-400">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}"
                   class="w-full rounded-xl px-3 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1.5 text-slate-500 dark:text-slate-400">Sampai Tanggal</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}"
                   class="w-full rounded-xl px-3 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
        </div>
        <div class="flex gap-2">
            <button class="flex-1 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700">Filter</button>
            <a href="{{ route('admin.reports.index') }}" class="px-3 py-2.5 rounded-xl text-sm font-bold text-slate-500 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700">Reset</a>
        </div>
    </form>

    <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-800/60">
        <a href="{{ route('admin.reports.export', request()->query()) }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold text-emerald-600 dark:text-emerald-400 bg-emerald-500/10 hover:bg-emerald-500/20">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/>
            </svg>
            Export CSV / Excel
        </a>
    </div>
</div>

<div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs uppercase tracking-wide text-slate-400 border-b border-slate-200 dark:border-[#1E293B]">
                    <th class="px-4 py-3">Divisi</th>
                    <th class="px-4 py-3">Kelompok</th>
                    <th class="px-4 py-3">Pertemuan</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3 text-center">Hadir</th>
                    <th class="px-4 py-3 text-center">Telat</th>
                    <th class="px-4 py-3 text-center">Izin</th>
                    <th class="px-4 py-3 text-center">Alfa</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800/60">
                @forelse ($data as $s)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                        <td class="px-4 py-3">
                            @if ($s->group->program)
                                <x-badge :color="$s->group->program->color_badge" :label="$s->group->program->name" />
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-slate-600 dark:text-slate-300">{{ $s->group->name }}</td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-slate-700 dark:text-slate-200">P{{ $s->meeting_number }}</p>
                            <p class="text-xs text-slate-400 truncate max-w-[200px]">{{ $s->title }}</p>
                        </td>
                        <td class="px-4 py-3 text-slate-500 text-xs">{{ optional($s->opened_at)->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3 text-center font-bold text-emerald-500">{{ $s->attendances->where('status', 'hadir')->count() }}</td>
                        <td class="px-4 py-3 text-center font-bold text-amber-500">{{ $s->attendances->where('status', 'terlambat')->count() }}</td>
                        <td class="px-4 py-3 text-center font-bold text-blue-500">{{ $s->attendances->where('status', 'izin')->count() }}</td>
                        <td class="px-4 py-3 text-center font-bold text-rose-500">{{ $s->attendances->where('status', 'alfa')->count() }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-10 text-center text-sm text-slate-400">Tidak ada data sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div>{{ $data->links() }}</div>
@endsection

@extends('layouts.app')

@section('title', 'Kelompok Mentoring')
@section('heading', 'Kelompok Mentoring')
@section('subheading', 'Kelola kelompok, mentor penanggung jawab, dan anggota')

@section('content')
<div x-data="{ form: null, open: false }">
    <div class="flex flex-col lg:flex-row gap-3 lg:items-center justify-between">
        <form method="GET" class="flex flex-1 gap-3 flex-wrap">
            <div class="relative flex-1 min-w-[180px] max-w-xs">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / kode join"
                       class="w-full rounded-xl pl-10 pr-4 py-2.5 text-sm bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                <svg class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                </svg>
            </div>
            <select name="program" onchange="this.form.submit()"
                    class="rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                <option value="">Semua Divisi</option>
                @foreach ($programs as $p)
                    <option value="{{ $p->id }}" @selected(request('program') == $p->id)>{{ $p->name }}</option>
                @endforeach
            </select>
        </form>

        <button @click="form = { mode: 'create', program_id: '', name: '', mentor_id: '', schedule_info: '' }; open = true"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 shadow-lg shadow-blue-500/20">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
            Buat Kelompok
        </button>
    </div>

    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-4 mt-6">
        @forelse ($groups as $g)
            <div class="rounded-2xl p-5 bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] flex flex-col gap-3">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        @if ($g->program)
                            <x-badge :color="$g->program->color_badge" :label="$g->program->name" />
                        @endif
                        <h3 class="mt-2 font-bold text-slate-800 dark:text-white truncate">{{ $g->name }}</h3>
                    </div>
                    <span class="shrink-0 rounded-lg px-2 py-1 text-[11px] font-mono font-bold bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-300">
                        {{ $g->join_code }}
                    </span>
                </div>

                <div class="text-xs text-slate-400 space-y-1">
                    <p>Mentor: <span class="font-semibold text-slate-600 dark:text-slate-300">{{ $g->mentor->name ?? '-' }}</span></p>
                    <p>Jadwal: {{ $g->schedule_info ?: '-' }}</p>
                    <p>Anggota: <span class="font-semibold text-slate-600 dark:text-slate-300">{{ $g->members_count }}</span></p>
                </div>

                <div class="flex items-center gap-2 pt-2 border-t border-slate-100 dark:border-slate-800/60 mt-auto">
                    <a href="{{ route('admin.groups.show', $g) }}"
                       class="flex-1 text-center text-xs font-semibold py-2 rounded-lg text-blue-500 hover:bg-blue-500/10">Kelola</a>
                    <button @click="form = { mode: 'edit', action: '{{ route('admin.groups.update', $g) }}', program_id: '{{ $g->program_id }}', name: @js($g->name), mentor_id: '{{ $g->mentor_id }}', schedule_info: @js($g->schedule_info) }; open = true"
                            class="text-xs font-semibold px-3 py-2 rounded-lg text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800">Edit</button>
                    <form method="POST" action="{{ route('admin.groups.destroy', $g) }}" onsubmit="return confirm('Hapus kelompok {{ $g->name }}?')">
                        @csrf @method('DELETE')
                        <button class="text-xs font-semibold px-3 py-2 rounded-lg text-rose-500 hover:bg-rose-500/10">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 xl:col-span-3 rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-10 text-center text-sm text-slate-400">
                Belum ada kelompok mentoring.
            </div>
        @endforelse
    </div>

    <div class="mt-6">{{ $groups->links() }}</div>

    <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm" @click.self="open = false">
        <div class="absolute inset-0 grid place-items-center p-4">
            <div class="w-full max-w-lg rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] shadow-2xl">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-[#1E293B]">
                    <h3 class="font-bold text-slate-800 dark:text-white" x-text="form?.mode === 'edit' ? 'Edit Kelompok' : 'Buat Kelompok'"></h3>
                </div>

                <form method="POST" :action="form?.mode === 'edit' ? form.action : '{{ route('admin.groups.store') }}'" class="p-6 space-y-4">
                    @csrf
                    <template x-if="form?.mode === 'edit'"><input type="hidden" name="_method" value="PUT"></template>

                    <div>
                        <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Divisi</label>
                        <select name="program_id" x-model="form.program_id" required
                                class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                            <option value="">Pilih divisi</option>
                            @foreach ($programs as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Nama Kelompok</label>
                        <input type="text" name="name" x-model="form.name" required
                               class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Mentor</label>
                        <select name="mentor_id" x-model="form.mentor_id" required
                                class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                            <option value="">Pilih mentor</option>
                            @foreach ($mentors as $m)
                                <option value="{{ $m->id }}">{{ $m->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Info Jadwal</label>
                        <input type="text" name="schedule_info" x-model="form.schedule_info" placeholder="Sabtu 09.00 - 11.00"
                               class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="button" @click="open = false"
                                class="flex-1 py-2.5 rounded-xl text-sm font-bold text-slate-500 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700">Batal</button>
                        <button type="submit"
                                class="flex-1 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

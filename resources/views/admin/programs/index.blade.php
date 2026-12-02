@extends('layouts.app')

@section('title', 'Divisi Mentoring')
@section('heading', 'Divisi Mentoring')
@section('subheading', 'Kelola divisi/bidang mentoring FPK')

@section('content')
<div x-data="{ form: null, open: false }">
    <div class="flex flex-col sm:flex-row sm:items-center gap-3 justify-between">
        <form method="GET" class="relative flex-1 max-w-sm">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama divisi"
                   class="w-full rounded-xl pl-10 pr-4 py-2.5 text-sm bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
            <svg class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
            </svg>
        </form>

        <button @click="form = { mode: 'create', code: '', name: '', description: '', color_badge: 'blue', is_active: 1 }; open = true"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 shadow-lg shadow-blue-500/20">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
            Tambah Divisi
        </button>
    </div>

    <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-4 mt-6">
        @forelse ($programs as $p)
            <div class="rounded-2xl p-5 bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] flex flex-col gap-3">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <x-badge :color="$p->color_badge" :label="$p->code" />
                        <h3 class="mt-2 font-bold text-slate-800 dark:text-white truncate">{{ $p->name }}</h3>
                        <p class="text-xs text-slate-400 mt-px">{{ $p->groups_count }} kelompok</p>
                    </div>
                    <form method="POST" action="{{ route('admin.programs.toggle', $p) }}">
                        @csrf @method('PATCH')
                        <button class="text-[11px] font-bold rounded-full px-2.5 py-1
                            {{ $p->is_active ? 'bg-emerald-500/15 text-emerald-500' : 'bg-slate-500/15 text-slate-400' }}">
                            {{ $p->is_active ? 'AKTIF' : 'NONAKTIF' }}
                        </button>
                    </form>
                </div>

                <p class="text-sm text-slate-500 dark:text-slate-400 line-clamp-2 flex-1">{{ $p->description ?: 'Tanpa deskripsi.' }}</p>

                <div class="flex items-center gap-2 pt-2 border-t border-slate-100 dark:border-slate-800/60">
                    <button @click="form = { mode: 'edit', action: '{{ route('admin.programs.update', $p) }}', code: '{{ $p->code }}', name: @js($p->name), description: @js($p->description), color_badge: '{{ $p->color_badge }}', is_active: {{ $p->is_active ? 1 : 0 }} }; open = true"
                            class="flex-1 text-xs font-semibold py-2 rounded-lg text-blue-500 hover:bg-blue-500/10">Edit</button>
                    <form method="POST" action="{{ route('admin.programs.destroy', $p) }}"
                          onsubmit="return confirm('Hapus divisi {{ $p->name }}?')">
                        @csrf @method('DELETE')
                        <button class="text-xs font-semibold px-3 py-2 rounded-lg text-rose-500 hover:bg-rose-500/10">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="sm:col-span-2 xl:col-span-3 rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-10 text-center text-sm text-slate-400">
                Belum ada divisi mentoring.
            </div>
        @endforelse
    </div>

    <div class="mt-6">{{ $programs->links() }}</div>

    <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm"
         @click.self="open = false">
        <div class="absolute inset-0 grid place-items-center p-4">
            <div class="w-full max-w-lg rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] shadow-2xl"
                 x-transition>
                <div class="px-6 py-4 border-b border-slate-200 dark:border-[#1E293B]">
                    <h3 class="font-bold text-slate-800 dark:text-white" x-text="form?.mode === 'edit' ? 'Edit Divisi' : 'Tambah Divisi'"></h3>
                </div>

                <form method="POST" :action="form?.mode === 'edit' ? form.action : '{{ route('admin.programs.store') }}'" class="p-6 space-y-4">
                    @csrf
                    <template x-if="form?.mode === 'edit'"><input type="hidden" name="_method" value="PUT"></template>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Kode</label>
                            <input type="text" name="code" x-model="form.code" required
                                   class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Warna Badge</label>
                            <select name="color_badge" x-model="form.color_badge"
                                    class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                                @foreach (config('mentoring.badge_colors') as $key => $cfg)
                                    <option value="{{ $key }}">{{ $cfg['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Nama Divisi</label>
                        <input type="text" name="name" x-model="form.name" required
                               class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Deskripsi</label>
                        <textarea name="description" x-model="form.description" rows="3"
                                  class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50"></textarea>
                    </div>

                    <label class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
                        <input type="checkbox" name="is_active" value="1" x-model="form.is_active"
                               class="rounded border-slate-300 dark:border-slate-600 dark:bg-[#090D16] text-blue-500 focus:ring-blue-500/50">
                        Divisi aktif
                    </label>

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

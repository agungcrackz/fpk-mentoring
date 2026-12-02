@extends('layouts.app')

@section('title', $group->name)
@section('heading', $group->name)
@section('subheading', ($group->program->name ?? '-').' · Mentor: '.($group->mentor->name ?? '-'))

@section('content')
<div class="flex flex-wrap items-center gap-2">
    <a href="{{ route('admin.groups.index') }}" class="text-xs font-semibold text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">← Kembali ke daftar</a>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B]">
            <div class="flex items-center justify-between px-5 py-4 border-b border-slate-200 dark:border-[#1E293B]">
                <h2 class="font-bold text-slate-800 dark:text-white">Anggota Kelompok ({{ $members->count() }})</h2>
            </div>

            <div class="divide-y divide-slate-100 dark:divide-slate-800/60 max-h-[520px] overflow-y-auto">
                @forelse ($members as $m)
                    <div class="flex items-center gap-4 px-5 py-3">
                        <img src="{{ $m->avatarUrl() }}" alt="{{ $m->name }}" class="w-9 h-9 rounded-full object-cover bg-white shrink-0">

                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-slate-700 dark:text-slate-200 truncate">{{ $m->name }}</p>
                            <p class="text-xs text-slate-400 truncate">{{ $m->npm }} &middot; {{ $m->prodi ?: '-' }}</p>
                        </div>
                        <form method="POST" action="{{ route('admin.groups.members.remove', [$group, $m]) }}"
                              onsubmit="return confirm('Keluarkan {{ $m->name }} dari kelompok?')">
                            @csrf @method('DELETE')
                            <button class="text-xs font-semibold px-3 py-2 rounded-lg text-rose-500 hover:bg-rose-500/10">Keluarkan</button>
                        </form>
                    </div>
                @empty
                    <p class="px-5 py-8 text-center text-sm text-slate-400">Belum ada anggota.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="space-y-6" x-data="{ tab: 'single' }">
        <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] p-5">
            <p class="text-xs text-slate-400">Kode Join</p>
            <p class="text-2xl font-mono font-extrabold text-blue-500 tracking-widest">{{ $group->join_code }}</p>
            <p class="text-xs text-slate-400 mt-2">Bagikan kode ini ke anggota untuk gabung ke kelompok.</p>
        </div>

        <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B]">
            <div class="flex border-b border-slate-200 dark:border-[#1E293B]">
                <button @click="tab = 'single'" :class="tab === 'single' ? 'text-blue-500 border-blue-500' : 'text-slate-400 border-transparent'"
                        class="flex-1 py-3 text-xs font-bold border-b-2">Tambah Satuan</button>
                <button @click="tab = 'import'" :class="tab === 'import' ? 'text-blue-500 border-blue-500' : 'text-slate-400 border-transparent'"
                        class="flex-1 py-3 text-xs font-bold border-b-2">Import CSV</button>
            </div>

            <div x-show="tab === 'single'" class="p-5 space-y-3">
                <form method="POST" action="{{ route('admin.groups.members.add', $group) }}" class="space-y-3">
                    @csrf
                    <input type="text" name="npm" placeholder="NPM (8 digit)" required
                           inputmode="numeric" maxlength="8" pattern="[0-9]{8}"
                           class="w-full rounded-xl px-4 py-2.5 text-sm font-mono tracking-wider bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                    <input type="text" name="name" placeholder="Nama lengkap" required
                           class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                    <input type="email" name="email" placeholder="nama@gmail.com"
                           class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                    <select name="prodi"
                            class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                        <option value="">Pilih prodi (opsional)</option>
                        @foreach (config('mentoring.prodi_list') as $p)
                            <option value="{{ $p }}" @selected(old('prodi') === $p)>{{ $p }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="phone" placeholder="No. WhatsApp (opsional)"
                           class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                    <button class="w-full py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700">
                        Tambah Anggota
                    </button>
                    <p class="text-[11px] text-slate-400">Jika NPM belum terdaftar, akun anggota dibuat otomatis dengan password default = NPM.</p>
                </form>
            </div>

            <div x-show="tab === 'import'" x-cloak class="p-5 space-y-3">
                <form method="POST" action="{{ route('admin.groups.import', $group) }}" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <input type="file" name="file" accept=".csv,.txt" required
                           class="w-full text-sm text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-500/10 file:text-blue-500 hover:file:bg-blue-500/20">
                    <button class="w-full py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700">
                        Upload & Import
                    </button>
                </form>
                <a href="{{ route('admin.groups.template') }}" class="block text-center text-xs font-semibold text-blue-500 hover:underline">
                    Download template CSV
                </a>
                <p class="text-[11px] text-slate-400">Header wajib: <span class="font-mono">npm, name</span>. Opsional: <span class="font-mono">email, prodi, phone</span>. NPM 8 digit.</p>
            </div>
        </div>
    </div>
</div>
@endsection

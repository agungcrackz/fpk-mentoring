@extends('layouts.app')

@section('title', 'Mentor')
@section('heading', 'Mentor')
@section('subheading', 'Kelola akun mentor pembimbing kelompok mentoring')

@section('content')
<div x-data="mentorForm()">
    <div class="flex flex-col lg:flex-row gap-3 lg:items-center justify-between">
        <form method="GET" class="flex flex-1 gap-3 flex-wrap">
            <div class="relative flex-1 min-w-[200px] max-w-xs">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / NPM / email"
                       class="w-full rounded-xl pl-10 pr-4 py-2.5 text-sm bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                <svg class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                </svg>
            </div>
            <select name="prodi" onchange="this.form.submit()"
                    class="rounded-xl px-4 py-2.5 text-sm bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                <option value="">Semua Prodi</option>
                @foreach ($prodiList as $p)
                    <option value="{{ $p }}" @selected(request('prodi') === $p)>{{ $p }}</option>
                @endforeach
            </select>
        </form>

        <button @click="openCreate()"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 shadow-lg shadow-blue-500/20">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
            Tambah Mentor
        </button>
    </div>

    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-4 mt-6">
        @forelse ($mentors as $mentor)
            <div class="rounded-2xl p-5 bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] flex flex-col gap-3">
                <div class="flex items-center gap-3">
                    <img src="{{ $mentor->avatarUrl() }}" alt="{{ $mentor->name }}" class="w-11 h-11 rounded-full object-cover bg-white shrink-0">
                    <div class="min-w-0 flex-1">
                        <p class="font-bold text-slate-800 dark:text-white truncate">{{ $mentor->name }}</p>
                        <p class="text-xs text-slate-400 font-mono">{{ $mentor->npm }}</p>
                    </div>
                </div>

                <div class="text-xs text-slate-400 space-y-1">
                    <p>Email: <span class="text-slate-600 dark:text-slate-300">{{ $mentor->email }}</span></p>
                    <p>Prodi: <span class="text-slate-600 dark:text-slate-300">{{ $mentor->prodi ?: '-' }}</span></p>
                    <p>Kelompok dibimbing: <span class="font-semibold text-slate-600 dark:text-slate-300">{{ $mentor->mentored_groups_count }}</span></p>
                </div>

                <div class="flex items-center gap-2 pt-2 border-t border-slate-100 dark:border-slate-800/60 mt-auto">
                    <a href="{{ route('admin.mentors.show', $mentor) }}"
                       class="flex-1 text-center text-xs font-semibold py-2 rounded-lg text-blue-500 hover:bg-blue-500/10">Detail</a>
                    <button @click="openEdit({
                                id: {{ $mentor->id }},
                                npm: @js($mentor->npm),
                                name: @js($mentor->name),
                                email: @js($mentor->email),
                                prodi: @js($mentor->prodi),
                                phone: @js($mentor->phone)
                            })"
                            class="text-xs font-semibold px-3 py-2 rounded-lg text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800">Edit</button>
                    <form method="POST" action="{{ route('admin.mentors.destroy', $mentor) }}" onsubmit="return confirm('Hapus mentor {{ $mentor->name }}?')">
                        @csrf @method('DELETE')
                        <button class="text-xs font-semibold px-3 py-2 rounded-lg text-rose-500 hover:bg-rose-500/10">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 xl:col-span-3 rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-10 text-center text-sm text-slate-400">
                Belum ada mentor. Klik "Tambah Mentor" untuk membuat akun.
            </div>
        @endforelse
    </div>

    <div class="mt-6">{{ $mentors->links() }}</div>

    <div x-show="modal" x-cloak x-transition.opacity class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm" @click.self="modal = false">
        <div class="absolute inset-0 grid place-items-center p-4 overflow-y-auto">
            <div class="w-full max-w-lg my-8 rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] shadow-2xl">
                <div class="px-6 py-4 border-b border-slate-200 dark:border-[#1E293B]">
                    <h3 class="font-bold text-slate-800 dark:text-white" x-text="mode === 'edit' ? 'Edit Mentor' : 'Tambah Mentor'"></h3>
                </div>

                <form method="POST" :action="mode === 'edit' ? '{{ url('admin/mentors') }}/' + form.id : '{{ route('admin.mentors.store') }}'" class="p-6 space-y-4">
                    @csrf
                    <template x-if="mode === 'edit'"><input type="hidden" name="_method" value="PUT"></template>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">NPM / ID</label>
                            <input type="text" name="npm" x-model="form.npm" required placeholder="00000011"
                                   class="w-full rounded-xl px-4 py-2.5 text-sm font-mono bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">No. WhatsApp</label>
                            <input type="text" name="phone" x-model="form.phone" placeholder="0812xxxxxxxx"
                                   class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Nama Lengkap</label>
                        <input type="text" name="name" x-model="form.name" required
                               class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Email</label>
                        <input type="text" name="email" x-model="form.email" required placeholder="nama@gmail.com"
                               class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Program Studi</label>
                        <select name="prodi" x-model="form.prodi" required
                                class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                            <option value="">Pilih prodi</option>
                            @foreach ($prodiList as $p)
                                <option value="{{ $p }}">{{ $p }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div x-show="mode === 'create'">
                        <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Password</label>
                        <input type="text" name="password" :required="mode === 'create'" placeholder="Minimal 6 karakter"
                               class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
                        <p class="text-[11px] text-slate-400 mt-1">Mentor bisa ganti sendiri lewat menu Profil setelah login.</p>
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="button" @click="modal = false"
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

@push('scripts')
<script>
    function mentorForm() {
        return {
            modal: false,
            mode: 'create',
            form: { id: null, npm: '', name: '', email: '', prodi: '', phone: '' },
            openCreate() {
                this.mode = 'create';
                this.form = { id: null, npm: '', name: '', email: '', prodi: '', phone: '' };
                this.modal = true;
            },
            openEdit(data) {
                this.mode = 'edit';
                this.form = data;
                this.modal = true;
            }
        };
    }
</script>
@endpush

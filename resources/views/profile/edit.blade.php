@extends('layouts.app')

@section('title', 'Profil Saya')
@section('heading', 'Profil Saya')
@section('subheading', 'Kelola data akun, foto, dan password kamu')

@section('content')
<form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data"
      class="max-w-3xl space-y-6" x-data="{ show: false, preview: null }">
    @csrf @method('PUT')

    @if ($errors->any())
        <div class="rounded-2xl px-4 py-3 text-sm bg-rose-500/10 border border-rose-500/30 text-rose-600 dark:text-rose-400">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] p-6">
        <div class="flex flex-col sm:flex-row items-center gap-5">
            <div class="relative">
                <template x-if="preview">
                    <img :src="preview" alt="Preview" class="w-20 h-20 rounded-full object-contain bg-white ring-2 ring-blue-500/40 p-1">
                </template>
                <div x-show="!preview" class="w-20 h-20 rounded-full overflow-hidden bg-white ring-1 ring-slate-200 dark:ring-slate-700">
                    <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                </div>
            </div>

            <div class="flex-1 text-center sm:text-left">
                <p class="font-bold text-slate-800 dark:text-white">{{ $user->name }}</p>
                <p class="text-xs text-slate-400 mb-3">{{ ['admin' => 'Admin', 'mentor' => 'Mentor', 'mentee' => 'Anggota'][$user->role] ?? $user->role }} &middot; {{ $user->npm }}</p>

                <div class="flex flex-wrap gap-2 justify-center sm:justify-start">
                    <label class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-bold text-blue-500 bg-blue-500/10 hover:bg-blue-500/20 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9V7a2 2 0 012-2h2l1-2h8l1 2h2a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V9zm9 7a4 4 0 100-8 4 4 0 000 8z"/>
                        </svg>
                        {{ $user->photo ? 'Ganti Foto' : 'Pilih Foto' }}
                        <input type="file" name="photo" accept="image/png,image/jpeg,image/jpg,image/svg+xml,image/webp" class="hidden"
                               @change="preview = URL.createObjectURL($event.target.files[0])">
                    </label>
                </div>
                <p class="text-[11px] text-slate-400 mt-2">Format JPG, PNG, atau SVG. Maksimal 2 MB.</p>
            </div>
        </div>
    </div>

    <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] p-6 space-y-4">
        <h2 class="font-bold text-slate-800 dark:text-white">Data Akun</h2>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Nama</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Email / Username</label>
                <input type="text" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">No. WhatsApp</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                       class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
            </div>
        </div>
    </div>

    <div class="rounded-2xl bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B] p-6 space-y-4">
        <div>
            <h2 class="font-bold text-slate-800 dark:text-white">Ubah Password</h2>
            <p class="text-xs text-slate-400 mt-0.5">Biarkan kosong jika tidak ingin mengganti password.</p>
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Password Saat Ini</label>
                <input :type="show ? 'text' : 'password'" name="current_password" autocomplete="current-password"
                       class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Password Baru</label>
                <input :type="show ? 'text' : 'password'" name="password" autocomplete="new-password" placeholder="Minimal 6 karakter"
                       class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
            </div>
            <div>
                <label class="block text-sm font-semibold mb-1.5 text-slate-600 dark:text-slate-300">Konfirmasi Password Baru</label>
                <input :type="show ? 'text' : 'password'" name="password_confirmation" autocomplete="new-password"
                       class="w-full rounded-xl px-4 py-2.5 text-sm bg-slate-50 dark:bg-[#090D16] border border-slate-200 dark:border-[#1E293B] focus:outline-none focus:ring-2 focus:ring-blue-500/50">
            </div>
        </div>

        <label class="flex items-center gap-2 text-xs text-slate-400 select-none">
            <input type="checkbox" @change="show = !show" class="rounded border-slate-300 dark:border-slate-600 dark:bg-[#090D16] text-blue-500 focus:ring-blue-500/50">
            Tampilkan password
        </label>
    </div>

    <div class="flex flex-col sm:flex-row gap-3">
        <button type="submit"
                class="flex-1 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700">
            Simpan Perubahan
        </button>
        @if ($user->photo)
            <button type="button" onclick="document.getElementById('del-photo').submit()"
                    class="px-4 py-2.5 rounded-xl text-sm font-bold text-rose-500 bg-rose-500/10 hover:bg-rose-500/20">
                Hapus Foto
            </button>
        @endif
    </div>
</form>

@if ($user->photo)
    <form id="del-photo" method="POST" action="{{ route('profile.photo.remove') }}" class="hidden">
        @csrf @method('DELETE')
    </form>
@endif
@endsection

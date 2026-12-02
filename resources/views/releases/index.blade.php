@extends('layouts.app')

@section('title', 'Releases')
@section('heading', 'Releases')
@section('subheading', 'Pembaruan dan versi terbaru FPK Mentoring')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h2 class="text-xl font-extrabold text-slate-800 dark:text-white">Riwayat Rilis</h2>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Lihat pembaruan terbaru aplikasi FPK Mentoring.</p>
    </div>
    <a href="https://github.com/agungcrackz/fpk-mentoring/releases"
       target="_blank" rel="noopener noreferrer"
       class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold text-white bg-slate-900 hover:bg-slate-700 dark:bg-blue-600 dark:hover:bg-blue-500">
        Buka di GitHub
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M7 7h10v10"/>
        </svg>
    </a>
</div>

@if ($error)
    <div role="alert" class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800 dark:border-amber-900/60 dark:bg-amber-950/30 dark:text-amber-300">
        {{ $error }}
    </div>
@elseif (empty($releases))
    <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center dark:border-[#1E293B] dark:bg-[#111827]">
        <p class="font-semibold text-slate-700 dark:text-slate-200">Belum ada rilis yang dipublikasikan.</p>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Rilis baru akan muncul di halaman ini setelah dipublikasikan di GitHub.</p>
    </div>
@else
    <div class="space-y-4">
        @foreach ($releases as $release)
            <article class="rounded-2xl border border-slate-200 bg-white p-5 dark:border-[#1E293B] dark:bg-[#111827]">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-lg font-bold text-slate-800 dark:text-white">{{ $release['name'] }}</h3>
                            @if ($release['prerelease'])
                                <span class="rounded-full bg-amber-500/10 px-2.5 py-1 text-xs font-semibold text-amber-600 dark:text-amber-400">Pre-release</span>
                            @endif
                        </div>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            <span class="font-semibold">{{ $release['tag_name'] }}</span>
                            @if ($release['published_at'])
                                <span class="mx-1">&middot;</span>{{ \Illuminate\Support\Carbon::parse($release['published_at'])->locale('id')->translatedFormat('d F Y') }}
                            @endif
                        </p>
                    </div>
                    <a href="{{ $release['html_url'] }}" target="_blank" rel="noopener noreferrer"
                       class="shrink-0 text-sm font-semibold text-blue-600 hover:text-blue-700 dark:text-blue-400">
                        Lihat rilis
                    </a>
                </div>

                @if (filled($release['body']))
                    <div class="mt-4 whitespace-pre-line border-t border-slate-100 pt-4 text-sm leading-6 text-slate-600 dark:border-slate-800 dark:text-slate-300">{{ $release['body'] }}</div>
                @endif

                @if ($release['assets'])
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach ($release['assets'] as $asset)
                            <a href="{{ $asset['url'] }}" target="_blank" rel="noopener noreferrer"
                               class="rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700">
                                Unduh {{ $asset['name'] }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </article>
        @endforeach
    </div>
@endif
@endsection

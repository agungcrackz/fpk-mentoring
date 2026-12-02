@props(['label', 'value', 'accent' => 'blue', 'icon' => null])

@php
    $accents = [
        'blue' => 'from-blue-500/20 to-blue-500/0 text-blue-500',
        'indigo' => 'from-indigo-500/20 to-indigo-500/0 text-indigo-500',
        'emerald' => 'from-emerald-500/20 to-emerald-500/0 text-emerald-500',
        'amber' => 'from-amber-500/20 to-amber-500/0 text-amber-500',
        'rose' => 'from-rose-500/20 to-rose-500/0 text-rose-500',
        'violet' => 'from-violet-500/20 to-violet-500/0 text-violet-500',
    ];
    $cls = $accents[$accent] ?? $accents['blue'];
@endphp

<div class="relative overflow-hidden rounded-2xl p-5 bg-white dark:bg-[#111827] border border-slate-200 dark:border-[#1E293B]">
    <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-gradient-to-br {{ $cls }}"></div>
    <div class="relative">
        @if ($icon)
            <svg class="w-5 h-5 mb-3 {{ explode(' ', $cls)[2] }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/>
            </svg>
        @endif
        <p class="text-sm text-slate-400 dark:text-slate-500">{{ $label }}</p>
        <p class="mt-1 text-2xl font-extrabold text-slate-800 dark:text-white">{{ $value }}</p>
    </div>
</div>

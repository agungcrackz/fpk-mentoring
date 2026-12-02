@if (session('success'))
    <div class="flex items-start gap-3 rounded-xl px-4 py-3 text-sm
                bg-emerald-500/10 border border-emerald-500/30 text-emerald-600 dark:text-emerald-400">
        <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20 6L9 17l-5-5"/>
        </svg>
        <span>{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="flex items-start gap-3 rounded-xl px-4 py-3 text-sm
                bg-rose-500/10 border border-rose-500/30 text-rose-600 dark:text-rose-400">
        <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
        </svg>
        <span>{{ session('error') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="rounded-xl px-4 py-3 text-sm bg-rose-500/10 border border-rose-500/30 text-rose-600 dark:text-rose-400">
        <p class="font-semibold mb-1">Ada yang perlu diperbaiki:</p>
        <ul class="list-disc list-inside space-y-0.5">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

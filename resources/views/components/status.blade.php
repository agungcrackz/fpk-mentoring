@props(['status'])

@php
    $cfg = config("mentoring.attendance_status.{$status}", ['label' => ucfirst($status), 'classes' => 'bg-slate-500/15 text-slate-400 border-slate-500/30']);
@endphp

<span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $cfg['classes'] }}">
    {{ $cfg['label'] }}
</span>

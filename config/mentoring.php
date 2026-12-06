<?php

return [
    'qr_ttl' => (int) env('MENTORING_QR_TTL', 20),

    'prodi_list' => [
        'Sistem Informasi (S1)',
        'Teknik Informatika (S1)',
        'Manajemen Informatika (D3)',
        'Komputerisasi Akuntansi (D3)',
        'Bisnis Digital (S1)',
    ],

    'badge_colors' => [
        'blue' => ['label' => 'Blue', 'classes' => 'bg-blue-500/15 text-blue-500 border-blue-500/30'],
        'indigo' => ['label' => 'Indigo', 'classes' => 'bg-indigo-500/15 text-indigo-500 border-indigo-500/30'],
        'emerald' => ['label' => 'Emerald', 'classes' => 'bg-emerald-500/15 text-emerald-500 border-emerald-500/30'],
        'amber' => ['label' => 'Amber', 'classes' => 'bg-amber-500/15 text-amber-500 border-amber-500/30'],
        'rose' => ['label' => 'Rose', 'classes' => 'bg-rose-500/15 text-rose-500 border-rose-500/30'],
        'violet' => ['label' => 'Violet', 'classes' => 'bg-violet-500/15 text-violet-500 border-violet-500/30'],
        'cyan' => ['label' => 'Cyan', 'classes' => 'bg-cyan-500/15 text-cyan-500 border-cyan-500/30'],
        'fuchsia' => ['label' => 'Fuchsia', 'classes' => 'bg-fuchsia-500/15 text-fuchsia-500 border-fuchsia-500/30'],
        'teal' => ['label' => 'Teal', 'classes' => 'bg-teal-500/15 text-teal-500 border-teal-500/30'],
        'slate' => ['label' => 'Slate', 'classes' => 'bg-slate-500/15 text-slate-400 border-slate-500/30'],
    ],

    'attendance_status' => [
        'hadir' => ['label' => 'Hadir', 'classes' => 'bg-emerald-500/15 text-emerald-500 border-emerald-500/30'],
        'terlambat' => ['label' => 'Terlambat', 'classes' => 'bg-amber-500/15 text-amber-500 border-amber-500/30'],
        'izin' => ['label' => 'Izin', 'classes' => 'bg-blue-500/15 text-blue-500 border-blue-500/30'],
        'alfa' => ['label' => 'Alfa', 'classes' => 'bg-rose-500/15 text-rose-500 border-rose-500/30'],
    ],

    'account_status' => [
        'approved' => ['label' => 'Aktif', 'classes' => 'bg-emerald-500/15 text-emerald-500 border-emerald-500/30'],
        'pending' => ['label' => 'Menunggu', 'classes' => 'bg-amber-500/15 text-amber-500 border-amber-500/30'],
        'rejected' => ['label' => 'Ditolak', 'classes' => 'bg-rose-500/15 text-rose-500 border-rose-500/30'],
    ],
];

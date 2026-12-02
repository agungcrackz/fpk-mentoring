@php
    $u = auth()->user();
    $nav = [];

    if ($u->isAdmin()) {
        $pendingCount = \App\Models\User::pending()->count();

        $nav = [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'M3 12l9-9 9 9M5 10v10h14V10'],
            ['label' => 'Pendaftaran', 'route' => 'admin.registrations.index', 'icon' => 'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0z', 'badge' => $pendingCount],
            ['label' => 'Mentor', 'route' => 'admin.mentors.index', 'icon' => 'M12 14l9-5-9-5-9 5 9 5zm0 0v7m-6-4.5V14l6 3 6-3v2.5'],
            ['label' => 'Anggota', 'route' => 'admin.members.index', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
            ['label' => 'Divisi Mentoring', 'route' => 'admin.programs.index', 'icon' => 'M4 6h16M4 12h16M4 18h10'],
            ['label' => 'Kelompok', 'route' => 'admin.groups.index', 'icon' => 'M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87M12 12a4 4 0 100-8 4 4 0 000 8z'],
            ['label' => 'Rekap & LPJ', 'route' => 'admin.reports.index', 'icon' => 'M9 17v-6h6v6m-9 4h12a2 2 0 002-2V5a2 2 0 00-2-2H6a2 2 0 00-2 2v14a2 2 0 002 2z'],
        ];
    } elseif ($u->isMentor()) {
        $nav = [
            ['label' => 'Dashboard', 'route' => 'mentor.dashboard', 'icon' => 'M3 12l9-9 9 9M5 10v10h14V10'],
        ];
    } else {
        $nav = [
            ['label' => 'Dashboard', 'route' => 'mentee.dashboard', 'icon' => 'M3 12l9-9 9 9M5 10v10h14V10'],
            ['label' => 'Scan QR', 'route' => 'mentee.scan', 'icon' => 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z'],
            ['label' => 'Riwayat', 'route' => 'mentee.history', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
        ];
    }

    $nav[] = ['label' => 'Releases', 'route' => 'releases.index', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'];
@endphp

<div x-show="open" x-transition.opacity @click="open = false"
     class="fixed inset-0 z-30 bg-black/50 lg:hidden" x-cloak></div>

<aside x-cloak
       x-show="open"
       class="fixed lg:hidden inset-y-0 left-0 z-40 w-64 flex flex-col
              bg-white dark:bg-[#111827] border-r border-slate-200 dark:border-[#1E293B]">

    @include('layouts.partials.sidebar-content', ['nav' => $nav, 'u' => $u])
</aside>

<aside class="hidden lg:sticky top-0 left-0 z-40 w-64 h-screen shrink-0 lg:flex flex-col
              bg-white dark:bg-[#111827] border-r border-slate-200 dark:border-[#1E293B]">
    @include('layouts.partials.sidebar-content', ['nav' => $nav, 'u' => $u])
</aside>

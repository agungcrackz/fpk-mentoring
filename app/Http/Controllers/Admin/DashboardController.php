<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\MentoringGroup;
use App\Models\MentoringProgram;
use App\Models\MentoringSession;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'programs' => MentoringProgram::count(),
            'groups' => MentoringGroup::count(),
            'mentors' => User::where('role', 'mentor')->count(),
            'mentees' => User::where('role', 'mentee')->count(),
            'sessions' => MentoringSession::count(),
            'attendances' => Attendance::count(),
        ];

        $programs = MentoringProgram::withCount('groups')->orderBy('name')->get();

        $recentSessions = MentoringSession::with(['group.program', 'group.mentor'])
            ->latest('opened_at')
            ->limit(6)
            ->get();

        $attendanceSummary = Attendance::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.dashboard', compact('stats', 'programs', 'recentSessions', 'attendanceSummary'));
    }
}

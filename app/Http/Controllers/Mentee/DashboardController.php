<?php

namespace App\Http\Controllers\Mentee;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\MentoringSession;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $mentee = Auth::user();
        $groups = $mentee->groups()->with('program')->withCount('members')->get();

        $groupIds = $groups->pluck('id');

        $summary = Attendance::where('mentee_id', $mentee->id)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'groups' => $groups->count(),
            'hadir' => $summary->get('hadir', 0),
            'terlambat' => $summary->get('terlambat', 0),
            'alfa' => $summary->get('alfa', 0),
        ];

        $openSessions = MentoringSession::whereIn('group_id', $groupIds)
            ->where('status', 'open')
            ->with('group.program')
            ->get();

        $recent = Attendance::where('mentee_id', $mentee->id)
            ->with('session.group.program')
            ->latest()
            ->limit(6)
            ->get();

        return view('mentee.dashboard', compact('groups', 'stats', 'openSessions', 'recent'));
    }

    public function history()
    {
        $mentee = Auth::user();

        $attendances = Attendance::where('mentee_id', $mentee->id)
            ->with('session.group.program', 'session.group.mentor')
            ->whereHas('session', fn ($q) => $q->where('status', 'closed'))
            ->join('mentoring_sessions', 'mentoring_sessions.id', '=', 'attendances.session_id')
            ->orderByDesc('mentoring_sessions.opened_at')
            ->select('attendances.*')
            ->paginate(15);

        return view('mentee.history', compact('attendances'));
    }
}

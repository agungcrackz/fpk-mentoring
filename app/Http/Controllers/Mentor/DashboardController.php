<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\MentoringSession;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $mentor = Auth::user();
        $groups = $mentor->mentoredGroups()->with('program')->withCount('members')->get();

        $groupIds = $groups->pluck('id');

        $stats = [
            'groups' => $groups->count(),
            'mentees' => $groups->sum('members_count'),
            'sessions' => MentoringSession::whereIn('group_id', $groupIds)->count(),
            'open' => MentoringSession::whereIn('group_id', $groupIds)->where('status', 'open')->count(),
        ];

        $recent = MentoringSession::whereIn('group_id', $groupIds)
            ->with('group.program')
            ->latest('opened_at')
            ->limit(6)
            ->get();

        return view('mentor.dashboard', compact('groups', 'stats', 'recent'));
    }
}

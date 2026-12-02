<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MentoringGroup;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $members = User::where('role', 'mentee')
            ->with(['groups.program', 'groups.mentor'])
            ->withCount('groups')
            ->when($request->search, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$s}%")
                ->orWhere('npm', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%")))
            ->when($request->prodi, fn ($q, $p) => $q->where('prodi', $p))
            ->when($request->status, fn ($q, $st) => $q->where('status', $st))
            ->when($request->group, fn ($q, $g) => $q->whereHas('groups', fn ($x) => $x->where('mentoring_groups.id', $g)))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $prodiList = config('mentoring.prodi_list');
        $groups = MentoringGroup::with('program')->orderBy('name')->get();

        $stats = [
            'total' => User::where('role', 'mentee')->count(),
            'approved' => User::where('role', 'mentee')->where('status', 'approved')->count(),
            'pending' => User::where('role', 'mentee')->where('status', 'pending')->count(),
            'rejected' => User::where('role', 'mentee')->where('status', 'rejected')->count(),
        ];

        return view('admin.members.index', compact('members', 'prodiList', 'groups', 'stats'));
    }

    public function show(User $user)
    {
        abort_unless($user->isMentee(), 404);

        $user->load(['groups.program', 'groups.mentor']);
        $attendances = $user->attendances()
            ->with('session.group')
            ->latest()
            ->limit(20)
            ->get();

        $summary = $user->attendances()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.members.show', compact('user', 'attendances', 'summary'));
    }

    public function update(Request $request, User $user)
    {
        abort_unless($user->isMentee(), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email,'.$user->id],
            'prodi' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:25'],
        ]);

        $user->update($data);

        return back()->with('success', 'Data anggota diperbarui.');
    }

    public function resetPassword(User $user)
    {
        abort_unless($user->isMentee(), 404);

        $user->update(['password' => Hash::make($user->npm)]);

        return back()->with('success', "Password {$user->name} direset ke NPM ({$user->npm}).");
    }

    public function destroy(User $user)
    {
        abort_unless($user->isMentee(), 404);

        $user->groups()->detach();
        $user->attendances()->delete();
        $user->delete();

        return back()->with('success', "Anggota {$user->name} dihapus.");
    }
}

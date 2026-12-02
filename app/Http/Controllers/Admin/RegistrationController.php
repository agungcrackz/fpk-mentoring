<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'pending');

        $registrations = User::where('role', 'mentee')
            ->where('status', $status)
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")
                ->orWhere('npm', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%"))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'pending' => User::pending()->count(),
            'approved' => User::where('status', 'approved')->where('role', 'mentee')->count(),
            'rejected' => User::where('status', 'rejected')->where('role', 'mentee')->count(),
        ];

        return view('admin.registrations.index', compact('registrations', 'counts', 'status'));
    }

    public function approve(User $user)
    {
        abort_unless($user->isMentee(), 404);

        $user->update([
            'status' => 'approved',
            'reviewed_at' => now(),
            'reviewed_by' => Auth::id(),
            'reject_reason' => null,
        ]);

        return back()->with('success', "Pendaftaran {$user->name} disetujui. Akun sudah bisa login.");
    }

    public function reject(Request $request, User $user)
    {
        abort_unless($user->isMentee(), 404);

        $data = $request->validate([
            'reject_reason' => ['nullable', 'string', 'max:255'],
        ]);

        $user->update([
            'status' => 'rejected',
            'reviewed_at' => now(),
            'reviewed_by' => Auth::id(),
            'reject_reason' => $data['reject_reason'] ?? null,
        ]);

        return back()->with('success', "Pendaftaran {$user->name} ditolak.");
    }

    public function destroy(User $user)
    {
        abort_unless($user->isMentee() && $user->status !== 'approved', 403);

        $user->delete();

        return back()->with('success', 'Data pendaftaran dihapus.');
    }
}

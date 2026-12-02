<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Http\Requests\MemberRequest;
use App\Models\MentoringGroup;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class GroupController extends Controller
{
    public function show(MentoringGroup $group)
    {
        $this->authorizeGroup($group);

        $group->load(['program', 'mentor']);
        $members = $group->members()->orderBy('name')->get();

        return view('mentor.groups.show', compact('group', 'members'));
    }

    public function addMember(MemberRequest $request, MentoringGroup $group)
    {
        $this->authorizeGroup($group);
        $data = $request->validated();

        $mentee = User::where('npm', $data['npm'])->first();
        $created = false;

        if (! $mentee) {
            $mentee = User::create([
                'npm' => $data['npm'],
                'name' => $data['name'],
                'email' => $data['email'] ?? User::generateEmailFromNpm($data['npm']),
                'password' => Hash::make($data['npm']),
                'role' => 'mentee',
                'status' => 'approved',
                'prodi' => $data['prodi'] ?? null,
                'phone' => $data['phone'] ?? null,
            ]);
            $created = true;
        }

        if ($group->members()->where('mentee_id', $mentee->id)->exists()) {
            return back()->with('error', "{$mentee->name} sudah ada di kelompok ini.");
        }

        $group->members()->attach($mentee->id, ['joined_at' => now()]);

        return back()->with('success', $created
            ? "Akun {$mentee->name} dibuat (password: NPM) dan ditambahkan."
            : "{$mentee->name} ditambahkan ke kelompok.");
    }

    public function removeMember(MentoringGroup $group, User $mentee)
    {
        $this->authorizeGroup($group);
        $group->members()->detach($mentee->id);

        return back()->with('success', "{$mentee->name} dikeluarkan dari kelompok.");
    }

    private function authorizeGroup(MentoringGroup $group): void
    {
        abort_unless($group->mentor_id === Auth::id(), 403, 'Kelompok ini bukan tanggung jawabmu.');
    }
}

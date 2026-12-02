<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MentoringGroup;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class MentorController extends Controller
{
    public function index(Request $request)
    {
        $mentors = User::where('role', 'mentor')
            ->withCount('mentoredGroups')
            ->when($request->search, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$s}%")
                ->orWhere('npm', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%")))
            ->when($request->prodi, fn ($q, $p) => $q->where('prodi', $p))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $prodiList = config('mentoring.prodi_list');

        return view('admin.mentors.index', compact('mentors', 'prodiList'));
    }

    public function show(User $mentor)
    {
        abort_unless($mentor->isMentor(), 404);

        $mentor->loadCount('mentoredGroups');
        $groups = MentoringGroup::with('program')
            ->withCount('members')
            ->where('mentor_id', $mentor->id)
            ->orderBy('name')
            ->get();

        return view('admin.mentors.show', compact('mentor', 'groups'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'npm' => ['required', 'string', 'max:20', 'unique:users,npm'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'max:100', 'unique:users,email'],
            'prodi' => ['required', 'string', Rule::in(config('mentoring.prodi_list'))],
            'phone' => ['nullable', 'string', 'max:25'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        User::create($data + [
            'password' => Hash::make($data['password']),
            'role' => 'mentor',
            'status' => 'approved',
        ]);

        return back()->with('success', "Mentor {$data['name']} berhasil ditambahkan.");
    }

    public function update(Request $request, User $mentor)
    {
        abort_unless($mentor->isMentor(), 404);

        $data = $request->validate([
            'npm' => ['required', 'string', 'max:20', Rule::unique('users', 'npm')->ignore($mentor->id)],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'max:100', Rule::unique('users', 'email')->ignore($mentor->id)],
            'prodi' => ['required', 'string', Rule::in(config('mentoring.prodi_list'))],
            'phone' => ['nullable', 'string', 'max:25'],
        ]);

        $mentor->update($data);

        return back()->with('success', 'Data mentor diperbarui.');
    }

    public function resetPassword(Request $request, User $mentor)
    {
        abort_unless($mentor->isMentor(), 404);

        $data = $request->validate([
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $mentor->update(['password' => Hash::make($data['password'])]);

        return back()->with('success', "Password {$mentor->name} berhasil direset.");
    }

    public function destroy(User $mentor)
    {
        abort_unless($mentor->isMentor(), 404);

        if ($mentor->mentoredGroups()->exists()) {
            return back()->with('error', 'Mentor masih membimbing kelompok. Pindahkan atau hapus kelompoknya dulu.');
        }

        $mentor->delete();

        return back()->with('success', "Mentor {$mentor->name} dihapus.");
    }
}

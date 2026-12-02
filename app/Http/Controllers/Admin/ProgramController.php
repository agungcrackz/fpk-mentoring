<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProgramRequest;
use App\Models\MentoringProgram;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index(Request $request)
    {
        $programs = MentoringProgram::withCount(['groups'])
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")
                ->orWhere('code', 'like', "%{$s}%"))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.programs.index', compact('programs'));
    }

    public function store(ProgramRequest $request)
    {
        MentoringProgram::create($request->validated());

        return back()->with('success', 'Divisi mentoring berhasil ditambahkan.');
    }

    public function update(ProgramRequest $request, MentoringProgram $program)
    {
        $program->update($request->validated());

        return back()->with('success', 'Divisi mentoring berhasil diperbarui.');
    }

    public function toggle(MentoringProgram $program)
    {
        $program->update(['is_active' => ! $program->is_active]);

        return back()->with('success', 'Status divisi diperbarui.');
    }

    public function destroy(MentoringProgram $program)
    {
        if ($program->groups()->exists()) {
            return back()->with('error', 'Divisi masih memiliki kelompok, hapus kelompoknya dulu.');
        }

        $program->delete();

        return back()->with('success', 'Divisi mentoring dihapus.');
    }
}

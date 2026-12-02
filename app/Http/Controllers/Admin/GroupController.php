<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\GroupRequest;
use App\Http\Requests\MemberRequest;
use App\Models\MentoringGroup;
use App\Models\MentoringProgram;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class GroupController extends Controller
{
    public function index(Request $request)
    {
        $groups = MentoringGroup::with(['program', 'mentor'])
            ->withCount('members')
            ->when($request->program, fn ($q, $p) => $q->where('program_id', $p))
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")
                ->orWhere('join_code', 'like', "%{$s}%"))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $programs = MentoringProgram::orderBy('name')->get();
        $mentors = User::where('role', 'mentor')->orderBy('name')->get();

        return view('admin.groups.index', compact('groups', 'programs', 'mentors'));
    }

    public function store(GroupRequest $request)
    {
        MentoringGroup::create($request->validated() + ['join_code' => MentoringGroup::generateJoinCode()]);

        return back()->with('success', 'Kelompok mentoring dibuat.');
    }

    public function update(GroupRequest $request, MentoringGroup $group)
    {
        $group->update($request->validated());

        return back()->with('success', 'Kelompok diperbarui.');
    }

    public function destroy(MentoringGroup $group)
    {
        $group->delete();

        return back()->with('success', 'Kelompok dihapus.');
    }

    public function show(MentoringGroup $group)
    {
        $group->load(['program', 'mentor']);
        $members = $group->members()->orderBy('name')->get();

        return view('admin.groups.show', compact('group', 'members'));
    }

    public function addMember(MemberRequest $request, MentoringGroup $group)
    {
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
            return back()->with('error', "{$mentee->name} sudah menjadi anggota kelompok ini.");
        }

        $group->members()->attach($mentee->id, ['joined_at' => now()]);

        $msg = $created
            ? "Akun {$mentee->name} dibuat (password default: NPM) dan ditambahkan ke kelompok."
            : "{$mentee->name} ditambahkan ke kelompok.";

        return back()->with('success', $msg);
    }

    public function removeMember(MentoringGroup $group, User $mentee)
    {
        $group->members()->detach($mentee->id);

        return back()->with('success', "{$mentee->name} dikeluarkan dari kelompok.");
    }

    public function attachExisting(Request $request, MentoringGroup $group)
    {
        $data = $request->validate([
            'mentee_id' => ['required', 'exists:users,id'],
        ]);

        $mentee = User::findOrFail($data['mentee_id']);

        if ($group->members()->where('mentee_id', $mentee->id)->exists()) {
            return back()->with('error', 'Mentee sudah terdaftar di kelompok ini.');
        }

        $group->members()->attach($mentee->id, ['joined_at' => now()]);

        return back()->with('success', 'Anggota ditambahkan tanpa membuat akun baru.');
    }

    public function templateCsv()
    {
        $rows = [
            ['npm', 'name', 'email', 'prodi', 'phone'],
            ['25440001', 'Budi Santoso', 'budi@gmail.com', 'Teknik Informatika', '081234567890'],
            ['25440002', 'Siti Aminah', 'siti@gmail.com', 'Sistem Informasi', '081298765432'],
        ];

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, 'template-anggota-mentoring.csv', ['Content-Type' => 'text/csv']);
    }

    public function importCsv(Request $request, MentoringGroup $group)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        $header = fgetcsv($handle);
        $header = array_map(fn ($h) => strtolower(trim((string) $h)), $header ?: []);
        $idx = array_flip($header);

        if (! isset($idx['npm'], $idx['name'])) {
            fclose($handle);
            return back()->with('error', 'Header CSV wajib berisi kolom npm dan name.');
        }

        $created = 0;
        $attached = 0;
        $skipped = 0;

        DB::transaction(function () use ($handle, $group, $idx, &$created, &$attached, &$skipped) {
            while (($row = fgetcsv($handle)) !== false) {
                $npm = trim((string) ($row[$idx['npm']] ?? ''));
                $name = trim((string) ($row[$idx['name']] ?? ''));

                if ($npm === '' || $name === '' || ! preg_match('/^\d{8}$/', $npm)) {
                    $skipped++;
                    continue;
                }

                $email = isset($idx['email']) ? trim((string) ($row[$idx['email']] ?? '')) : '';
                $prodi = isset($idx['prodi']) ? trim((string) ($row[$idx['prodi']] ?? '')) : '';
                $phone = isset($idx['phone']) ? trim((string) ($row[$idx['phone']] ?? '')) : '';

                if ($prodi !== '' && ! in_array($prodi, config('mentoring.prodi_list'), true)) {
                    $prodi = '';
                }

                $mentee = User::where('npm', $npm)->first();

                if (! $mentee) {
                    $mentee = User::create([
                        'npm' => $npm,
                        'name' => $name,
                        'email' => $email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && ! User::where('email', $email)->exists()
                            ? $email
                            : User::generateEmailFromNpm($npm),
                        'password' => Hash::make($npm),
                        'role' => 'mentee',
                        'status' => 'approved',
                        'prodi' => $prodi ?: null,
                        'phone' => $phone ?: null,
                    ]);
                    $created++;
                }

                if ($group->members()->where('mentee_id', $mentee->id)->exists()) {
                    $skipped++;
                    continue;
                }

                $group->members()->attach($mentee->id, ['joined_at' => now()]);
                $attached++;
            }
        });

        fclose($handle);

        return back()->with('success', "Import selesai: {$created} akun baru, {$attached} ditambahkan, {$skipped} dilewati.");
    }
}

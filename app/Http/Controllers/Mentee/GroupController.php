<?php

namespace App\Http\Controllers\Mentee;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\MentoringGroup;
use App\Models\MentoringSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GroupController extends Controller
{
    public function join(Request $request)
    {
        $data = $request->validate([
            'join_code' => ['required', 'string', 'max:12'],
        ]);

        $group = MentoringGroup::where('join_code', strtoupper(trim($data['join_code'])))->first();

        if (! $group) {
            return back()->with('error', 'Kode kelompok tidak ditemukan.');
        }

        $mentee = Auth::user();

        if ($group->members()->where('mentee_id', $mentee->id)->exists()) {
            return back()->with('error', 'Kamu sudah terdaftar di kelompok ini.');
        }

        $group->members()->attach($mentee->id, ['joined_at' => now()]);

        return redirect()->route('mentee.groups.show', $group)
            ->with('success', 'Berhasil bergabung ke '.$group->name.'.');
    }

    public function show(MentoringGroup $group)
    {
        $mentee = Auth::user();
        abort_unless($group->members()->where('mentee_id', $mentee->id)->exists(), 403);

        $group->load(['program', 'mentor']);

        $sessions = $group->sessions()
            ->withCount('attendances')
            ->orderByDesc('meeting_number')
            ->get();

        $myAttendances = Attendance::where('mentee_id', $mentee->id)
            ->whereIn('session_id', $sessions->pluck('id'))
            ->get()
            ->keyBy('session_id');

        return view('mentee.groups.show', compact('group', 'sessions', 'myAttendances'));
    }

    public function leave(MentoringGroup $group)
    {
        $mentee = Auth::user();

        if ($group->activeSession()) {
            return back()->with('error', 'Tidak bisa keluar saat sesi masih berjalan.');
        }

        $group->members()->detach($mentee->id);

        return redirect()->route('mentee.dashboard')->with('success', 'Kamu keluar dari '.$group->name.'.');
    }

    public function scan(Request $request)
    {
        $mentee = Auth::user();
        $session = null;

        if ($request->filled('s')) {
            $session = MentoringSession::with('group.program')->find($request->integer('s'));

            if ($session) {
                abort_unless($session->group->members()->where('mentee_id', $mentee->id)->exists(), 403, 'Kamu bukan anggota kelompok ini.');
            }
        }

        return view('mentee.scan', compact('session'));
    }

    public function checkIn(Request $request)
    {
        $data = $request->validate([
            'session_id' => ['required', 'exists:mentoring_sessions,id'],
            'token' => ['nullable', 'string'],
            'pin' => ['nullable', 'string', 'size:6'],
        ]);

        $mentee = Auth::user();
        $session = MentoringSession::with('group')->findOrFail($data['session_id']);

        if (! $session->group->members()->where('mentee_id', $mentee->id)->exists()) {
            return back()->with('error', 'Kamu bukan anggota kelompok sesi ini.');
        }

        if (! $session->isOpen()) {
            return back()->with('error', 'Sesi sudah ditutup.');
        }

        if (Attendance::where('session_id', $session->id)->where('mentee_id', $mentee->id)->exists()) {
            return back()->with('error', 'Kamu sudah absen di pertemuan ini.');
        }

        $pinOk = ! empty($data['pin']) && $data['pin'] === $session->pin_code;
        $tokenOk = ! empty($data['token']) && $session->verifyToken($data['token']);

        if (! $pinOk && ! $tokenOk) {
            return back()->with('error', 'QR Code atau PIN tidak valid.');
        }

        $minutesLate = $session->opened_at ? $session->opened_at->diffInMinutes(now()) : 0;
        $status = $minutesLate > $session->late_after_minutes ? 'terlambat' : 'hadir';

        Attendance::create([
            'session_id' => $session->id,
            'mentee_id' => $mentee->id,
            'status' => $status,
            'checked_in_at' => now(),
        ]);

        $label = $status === 'hadir' ? 'Hadir' : 'Terlambat';

        return redirect()->route('mentee.groups.show', $session->group)
            ->with('success', "Absen berhasil tercatat: {$label}.");
    }

    public function requestPermission(Request $request, MentoringSession $session)
    {
        $data = $request->validate([
            'note' => ['required', 'string', 'max:255'],
        ]);

        $mentee = Auth::user();
        abort_unless($session->group->members()->where('mentee_id', $mentee->id)->exists(), 403);

        if (! $session->isOpen()) {
            return back()->with('error', 'Sesi sudah ditutup, pengajuan izin ditutup.');
        }

        $att = Attendance::firstOrNew([
            'session_id' => $session->id,
            'mentee_id' => $mentee->id,
        ]);

        if ($att->exists && in_array($att->status, ['hadir', 'terlambat'], true)) {
            return back()->with('error', 'Kamu sudah tercatat hadir di sesi ini.');
        }

        // status izin disimpan sebagai penanda pengajuan; mentor yang memutuskan
        $att->fill(['status' => 'izin', 'note' => $data['note'].' | menunggu konfirmasi mentor']);
        $att->save();

        return back()->with('success', 'Pengajuan izin terkirim, menunggu konfirmasi mentor.');
    }
}

<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Http\Requests\SessionOpenRequest;
use App\Models\Attendance;
use App\Models\MentoringGroup;
use App\Models\MentoringSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionController extends Controller
{
    public function open(SessionOpenRequest $request, MentoringGroup $group)
    {
        $this->authorizeGroup($group);
        $data = $request->validated();

        if ($group->sessions()->where('meeting_number', $data['meeting_number'])->exists()) {
            return back()->with('error', 'Pertemuan ke-'.$data['meeting_number'].' sudah pernah dibuka.');
        }

        $active = $group->activeSession();
        if ($active) {
            return back()->with('error', 'Masih ada sesi aktif. Tutup dulu sesi pertemuan ke-'.$active->meeting_number.'.');
        }

        $session = $group->sessions()->create([
            'meeting_number' => $data['meeting_number'],
            'title' => $data['title'],
            'late_after_minutes' => $data['late_after_minutes'],
            'qr_secret' => MentoringSession::generateSecret(),
            'pin_code' => MentoringSession::generatePin(),
            'status' => 'open',
            'opened_at' => now(),
        ]);

        return redirect()->route('mentor.sessions.show', $session)
            ->with('success', 'Sesi pertemuan dibuka. QR Code aktif.');
    }

    public function show(MentoringSession $session)
    {
        $this->authorizeSession($session);
        $session->load(['group.program', 'group.members', 'attendances.mentee']);

        $attended = $session->attendances->keyBy('mentee_id');
        $scanUrl = route('mentee.scan', ['s' => $session->id]);

        return view('mentor.sessions.show', compact('session', 'attended', 'scanUrl'));
    }

    public function token(MentoringSession $session)
    {
        $this->authorizeSession($session);

        if (! $session->isOpen()) {
            return response()->json(['status' => 'closed'], 409);
        }

        return response()->json([
            'token' => $session->freshToken(),
            'pin' => $session->pin_code,
            'ttl' => config('mentoring.qr_ttl'),
            'attendances' => $session->attendances()->with('mentee')->get()->map(fn ($a) => [
                'name' => $a->mentee->name,
                'npm' => $a->mentee->npm,
                'status' => $a->status,
                'at' => optional($a->checked_in_at)->format('H:i:s'),
            ]),
        ]);
    }

    public function qrImage(MentoringSession $session)
    {
        $this->authorizeSession($session);

        $payload = json_encode([
            's' => $session->id,
            't' => $session->freshToken(),
        ]);

        return response(\SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(320)->margin(1)->generate($payload))
            ->header('Content-Type', 'image/svg+xml')
            ->header('Cache-Control', 'no-store');
    }

    public function updateAttendance(Request $request, MentoringSession $session, Attendance $attendance)
    {
        $this->authorizeSession($session);
        abort_unless($attendance->session_id === $session->id, 404);

        $data = $request->validate([
            'status' => ['required', 'in:hadir,terlambat,izin,alfa'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $attendance->update($data);

        return back()->with('success', 'Status kehadiran diperbarui.');
    }

    public function decide(Request $request, MentoringSession $session, Attendance $attendance)
    {
        $this->authorizeSession($session);
        abort_unless($attendance->session_id === $session->id, 404);

        $data = $request->validate([
            'decision' => ['required', 'in:approve,reject'],
        ]);

        if ($data['decision'] === 'approve') {
            $attendance->update(['status' => 'izin']);
            $msg = 'Izin disetujui.';
        } else {
            $attendance->update(['status' => 'alfa', 'note' => trim(($attendance->note ?? '').' | ditolak mentor')]);
            $msg = 'Izin ditolak.';
        }

        return back()->with('success', $msg);
    }

    public function close(Request $request, MentoringSession $session)
    {
        $this->authorizeSession($session);
        abort_unless($session->isOpen(), 409, 'Sesi sudah ditutup.');

        $data = $request->validate([
            'summary' => ['required', 'string', 'max:3000'],
            'documentation_photo' => ['nullable', 'image', 'max:4096'],
        ]);

        $photo = null;
        if ($request->hasFile('documentation_photo')) {
            $photo = $request->file('documentation_photo')->store('documentation', 'public');
        }

        foreach ($session->group->members as $mentee) {
            Attendance::firstOrCreate(
                ['session_id' => $session->id, 'mentee_id' => $mentee->id],
                ['status' => 'alfa']
            );
        }

        $session->update([
            'summary' => $data['summary'],
            'documentation_photo' => $photo,
            'status' => 'closed',
            'closed_at' => now(),
        ]);

        return redirect()->route('mentor.sessions.summary', $session)
            ->with('success', 'Sesi ditutup. Mentee yang tidak absen ditandai alfa.');
    }

    public function summary(MentoringSession $session)
    {
        $this->authorizeSession($session);
        $session->load(['group.program', 'attendances.mentee']);

        $counts = $session->attendances->groupBy('status')->map->count();

        return view('mentor.sessions.summary', compact('session', 'counts'));
    }

    private function authorizeGroup(MentoringGroup $group): void
    {
        abort_unless($group->mentor_id === Auth::id(), 403);
    }

    private function authorizeSession(MentoringSession $session): void
    {
        abort_unless($session->group->mentor_id === Auth::id(), 403);
    }
}

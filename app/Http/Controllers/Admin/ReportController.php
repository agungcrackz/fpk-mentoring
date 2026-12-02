<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MentoringProgram;
use App\Models\MentoringSession;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $programs = MentoringProgram::orderBy('name')->get();
        $data = $this->buildQuery($request)->with(['group.program', 'group.mentor', 'attendances'])->paginate(20)->withQueryString();

        return view('admin.reports.index', compact('data', 'programs'));
    }

    public function export(Request $request)
    {
        $rows = $this->buildQuery($request)
            ->with(['group.program', 'group.mentor', 'attendances.mentee'])
            ->orderBy('opened_at')
            ->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, [
                'Divisi', 'Kelompok', 'Mentor', 'Pertemuan', 'Judul Materi',
                'Tanggal', 'Total Anggota', 'Hadir', 'Terlambat', 'Izin', 'Alfa',
                'Ringkasan Materi',
            ]);

            foreach ($rows as $s) {
                $counts = $s->attendances->groupBy('status')->map->count();
                fputcsv($out, [
                    $s->group->program->name ?? '-',
                    $s->group->name,
                    $s->group->mentor->name ?? '-',
                    $s->meeting_number,
                    $s->title,
                    optional($s->opened_at)->format('Y-m-d H:i'),
                    $s->attendances->count(),
                    $counts->get('hadir', 0),
                    $counts->get('terlambat', 0),
                    $counts->get('izin', 0),
                    $counts->get('alfa', 0),
                    $s->summary,
                ]);
            }

            fputcsv($out, []);
            fputcsv($out, ['DETAIL KEHADIRAN PER MENTEE']);
            fputcsv($out, ['Divisi', 'Kelompok', 'Pertemuan', 'NPM', 'Nama', 'Status', 'Catatan', 'Check-in']);

            foreach ($rows as $s) {
                foreach ($s->attendances as $a) {
                    fputcsv($out, [
                        $s->group->program->name ?? '-',
                        $s->group->name,
                        $s->meeting_number,
                        $a->mentee->npm ?? '-',
                        $a->mentee->name ?? '-',
                        $a->status,
                        $a->note,
                        optional($a->checked_in_at)->format('Y-m-d H:i'),
                    ]);
                }
            }

            fclose($out);
        }, 'lpj-absensi-mentoring-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv']);
    }

    private function buildQuery(Request $request)
    {
        return MentoringSession::query()
            ->when($request->program, fn ($q, $p) => $q->whereHas('group', fn ($g) => $g->where('program_id', $p)))
            ->when($request->meeting, fn ($q, $m) => $q->where('meeting_number', $m))
            ->when($request->date_from, fn ($q, $d) => $q->whereDate('opened_at', '>=', $d))
            ->when($request->date_to, fn ($q, $d) => $q->whereDate('opened_at', '<=', $d))
            ->latest('opened_at');
    }
}

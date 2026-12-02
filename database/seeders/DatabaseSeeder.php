<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\MentoringGroup;
use App\Models\MentoringProgram;
use App\Models\MentoringSession;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'npm' => 'admin',
            'name' => 'Admin FPK',
            'email' => 'admin',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'approved',
            'prodi' => 'Teknik Informatika',
            'phone' => '081200000001',
        ]);

        $mentors = collect([
            ['npm' => '00000011', 'name' => 'Rizky Pratama', 'email' => 'rizky@fpk.id', 'prodi' => 'Teknik Informatika'],
            ['npm' => '00000012', 'name' => 'Dinda Ayu Lestari', 'email' => 'dinda@fpk.id', 'prodi' => 'Sistem Informasi'],
            ['npm' => '00000013', 'name' => 'Fajar Ramadhan', 'email' => 'fajar@fpk.id', 'prodi' => 'Teknik Informatika'],
        ])->map(fn ($m) => User::create($m + [
            'password' => Hash::make('password'),
            'role' => 'mentor',
            'phone' => '0812000'.rand(100, 999),
        ]));

        $menteeNames = [
            'Budi Santoso', 'Siti Nurhaliza', 'Andi Wijaya', 'Dewi Anggraini', 'Reza Maulana',
            'Putri Amelia', 'Hendra Gunawan', 'Maya Sari', 'Fikri Ramadhan', 'Nabila Rahma',
        ];

        $mentees = collect($menteeNames)->map(function ($name, $idx) {
            $i = $idx + 1;
            $npm = '2544'.str_pad((string) $i, 4, '0', STR_PAD_LEFT);
            $mail = strtolower(str_replace(' ', '.', $name));

            return User::create([
                'npm' => $npm,
                'name' => $name,
                'email' => "{$mail}@gmail.com",
                'password' => Hash::make($npm),
                'role' => 'mentee',
                'prodi' => $i % 2 === 0 ? 'Sistem Informasi' : 'Teknik Informatika',
                'phone' => '0813000'.str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                'status' => 'approved',
            ]);
        });

        $programs = collect([
            ['code' => 'WEBDEV', 'name' => 'Web Developer', 'color_badge' => 'blue', 'description' => 'Belajar membangun aplikasi web modern dari nol.'],
            ['code' => 'CYBERSEC', 'name' => 'Cyber Security', 'color_badge' => 'rose', 'description' => 'Dasar keamanan siber, penetration testing, dan hardening.'],
            ['code' => 'UIUX', 'name' => 'UI/UX Designer', 'color_badge' => 'violet', 'description' => 'Riset pengguna, wireframe, hingga prototipe interaktif.'],
            ['code' => 'DATASAINS', 'name' => 'Data Sains', 'color_badge' => 'emerald', 'description' => 'Olah data, analisis statistik, dan machine learning dasar.'],
            ['code' => 'MOBILE', 'name' => 'Mobile Developer', 'color_badge' => 'amber', 'description' => 'Pengembangan aplikasi Android dan cross-platform.'],
            ['code' => 'IOT', 'name' => 'IoT', 'color_badge' => 'cyan', 'description' => 'Perangkat pintar, sensor, dan mikrokontroler.'],
            ['code' => 'GAMEDEV', 'name' => 'Game Developer', 'color_badge' => 'fuchsia', 'description' => 'Desain game, engine, dan logika permainan.'],
            ['code' => 'VIDEO', 'name' => 'Videografi & Kreatif', 'color_badge' => 'teal', 'description' => 'Produksi video, editing, dan konten kreatif.'],
        ])->map(fn ($p) => MentoringProgram::create($p + ['is_active' => true]));

        $groupPlan = [
            ['program' => 'WEBDEV', 'name' => 'Web Dev Kelas A', 'mentor' => 0, 'schedule' => 'Sabtu 09.00 - 11.00'],
            ['program' => 'CYBERSEC', 'name' => 'Cyber Security Kelas A', 'mentor' => 1, 'schedule' => 'Minggu 13.00 - 15.00'],
            ['program' => 'UIUX', 'name' => 'UI/UX Kelas A', 'mentor' => 2, 'schedule' => 'Sabtu 15.00 - 17.00'],
        ];

        foreach ($groupPlan as $plan) {
            $program = $programs->firstWhere('code', $plan['program']);

            $group = MentoringGroup::create([
                'program_id' => $program->id,
                'name' => $plan['name'],
                'mentor_id' => $mentors[$plan['mentor']]->id,
                'join_code' => MentoringGroup::generateJoinCode(),
                'schedule_info' => $plan['schedule'],
            ]);

            $members = $mentees->slice(0, 5);
            foreach ($members as $mentee) {
                $group->members()->attach($mentee->id, ['joined_at' => now()]);
            }
        }

        $firstGroup = MentoringGroup::with('members')->first();

        $past = MentoringSession::create([
            'group_id' => $firstGroup->id,
            'meeting_number' => 1,
            'title' => 'Pengenalan HTML, CSS & Struktur Web',
            'summary' => 'Membahas dasar HTML semantik, layout CSS dasar, dan struktur proyek web.',
            'qr_secret' => MentoringSession::generateSecret(),
            'pin_code' => MentoringSession::generatePin(),
            'late_after_minutes' => 15,
            'status' => 'closed',
            'opened_at' => now()->subWeek(),
            'closed_at' => now()->subWeek()->addHours(2),
        ]);

        foreach ($firstGroup->members as $i => $mentee) {
            Attendance::create([
                'session_id' => $past->id,
                'mentee_id' => $mentee->id,
                'status' => $i === 0 ? 'hadir' : ($i === 1 ? 'terlambat' : 'hadir'),
                'checked_in_at' => $past->opened_at->copy()->addMinutes($i * 3),
            ]);
        }

        $this->command?->info('Seed selesai. Login admin -> username: admin / password: password');
    }
}

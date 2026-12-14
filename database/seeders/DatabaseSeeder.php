<?php

namespace Database\Seeders;

use App\Models\Letter;
use App\Models\MoodLog;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Admin (selalu dibuat) ----
        $adminPassword = env('FEELORA_ADMIN_PASSWORD') ?: (app()->environment('local') ? 'password' : Str::random(16));
        User::updateOrCreate(
            ['email' => env('FEELORA_ADMIN_EMAIL', 'admin@feelora.test')],
            ['name' => 'Admin Feelora', 'password' => $adminPassword, 'role' => User::ROLE_ADMIN, 'is_active' => true, 'accent' => '#fb7185']
        );
        if (! env('FEELORA_ADMIN_PASSWORD') && ! app()->environment('local')) {
            $this->command?->warn('Password admin acak: '.$adminPassword.'  (simpan, atau set FEELORA_ADMIN_PASSWORD di .env)');
        }

        // ---- Data demo (hanya lokal). Semua nama, gelar, kampus, dan sertifikasi di bawah ini FIKTIF. ----
        if (! app()->environment('local')) {
            return;
        }

        $counselors = [
            ['Raka Pratama', 'konselor@feelora.test', 'M.Psi', 'S2 Psikologi — Universitas Contoh', "Sertifikat Konselor (contoh)\nPelatihan CBT (contoh)", 'Akademik, Manajemen Stres, Motivasi', 'Psikolog muda yang berfokus pada tekanan akademik mahasiswa. Mendengarkan dulu, menilai belakangan.', '#a78bfa'],
            ['Nadia Safitri', 'nadia@feelora.test', 'S.Psi', 'S1 Psikologi — Universitas Contoh', "Pelatihan Konseling Dasar (contoh)", 'Relasi, Kesepian, Adaptasi', 'Mendampingi mahasiswa perantauan yang merasa sendirian dan sulit beradaptasi dengan lingkungan baru.', '#5eead4'],
            ['Bima Aditya', 'bima@feelora.test', 'M.Pd', 'S2 Bimbingan dan Konseling — Universitas Contoh', "Sertifikat Konselor Pendidikan (contoh)", 'Skripsi, Burnout, Manajemen Waktu', 'Membantu memecah beban skripsi yang besar menjadi langkah-langkah kecil yang bisa dikerjakan.', '#fcd34d'],
            ['Salsa Kirana', 'salsa@feelora.test', 'S.Psi', 'S1 Psikologi — Universitas Contoh', "Pelatihan Mendengar Aktif (contoh)", 'Kepercayaan Diri, Kecemasan, Adaptasi Kampus', 'Hangat dan sabar menemani proses mengenal diri sendiri dan membangun kepercayaan diri.', '#ff8fa3'],
        ];
        foreach ($counselors as [$name, $email, $degree, $edu, $certs, $spec, $bio, $accent]) {
            User::updateOrCreate(['email' => $email], [
                'name' => $name, 'password' => 'password', 'role' => User::ROLE_COUNSELOR, 'is_active' => true,
                'degree' => $degree, 'education' => $edu, 'certifications' => $certs, 'is_verified' => true,
                'specialty' => $spec, 'bio' => $bio, 'accent' => $accent, 'is_available' => true,
            ]);
        }

        $student = User::updateOrCreate(['email' => 'mahasiswa@feelora.test'], [
            'name' => 'Dinda Mahasiswa', 'password' => 'password', 'role' => User::ROLE_STUDENT, 'is_active' => true,
            'nim' => '2201234567', 'prodi' => 'Teknik Informatika',
        ]);

        if (Letter::count() === 0) {
            Letter::create([
                'user_id' => $student->id, 'code' => Letter::makeCode(), 'subject' => 'Aku capek pura-pura baik-baik saja',
                'body' => "Beberapa minggu ini aku merasa kewalahan dengan tugas dan ekspektasi orang tua. Di depan teman-teman aku selalu terlihat ceria, tapi malamnya aku sering menangis tanpa tahu kenapa. Aku bingung harus mulai cerita dari mana.",
                'mood' => 'sedih', 'status' => Letter::PENDING,
            ]);
        }

        // Data demo untuk leaderboard: surat yang sudah dijawab + penilaian (hanya lokal).
        if (Rating::count() === 0) {
            $demoStudents = collect(['demo1', 'demo2', 'demo3'])->map(fn ($n) => User::updateOrCreate(['email' => $n.'@feelora.test'], [
                'name' => 'Mahasiswa '.strtoupper($n), 'password' => 'password', 'role' => User::ROLE_STUDENT, 'is_active' => true,
            ]))->push($student);

            $plan = [ // email konselor => bintang untuk tiap surat demo
                'konselor@feelora.test' => [5, 5, 4, 5, 4],
                'nadia@feelora.test' => [5, 4, 4],
                'bima@feelora.test' => [4, 3],
                'salsa@feelora.test' => [5],
            ];
            $i = 0;
            foreach ($plan as $email => $stars) {
                $counselor = User::where('email', $email)->first();
                foreach ($stars as $s) {
                    $owner = $demoStudents[$i++ % $demoStudents->count()];
                    $letter = Letter::create([
                        'user_id' => $owner->id, 'code' => Letter::makeCode(), 'subject' => '[Demo] Cerita singkat #'.$i,
                        'body' => 'Ini contoh surat demo untuk mengisi leaderboard di lingkungan lokal.',
                        'mood' => 'cemas', 'status' => Letter::ANSWERED,
                        'reply' => 'Terima kasih sudah bercerita. Ini contoh balasan demo dari konselor. Kamu sudah berusaha dengan baik.',
                        'answered_by' => $counselor->id, 'answered_at' => now()->subHours(rand(2, 90)), 'read_by_user_at' => now(),
                    ]);
                    Rating::create(['user_id' => $owner->id, 'counselor_id' => $counselor->id, 'ratable_type' => 'letter', 'ratable_id' => $letter->id, 'stars' => $s]);
                }
            }
        }

        MoodLog::updateOrCreate(['user_id' => $student->id, 'logged_on' => today()->toDateString()], ['mood' => 'cemas']);
    }
}
<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use App\Models\Rps;
use App\Models\RpsDetail;
use App\Models\RpsRevision;
use App\Models\User;
use Illuminate\Database\Seeder;

class RpsSeeder extends Seeder
{
    public function run(): void
    {
        $dosen = Dosen::first();
        $mk = MataKuliah::where('kode_mk', 'TI201')->first();
        $prodi = ProgramStudi::where('kode_prodi', 'TI')->first();
        $admin = User::where('role', 'admin_prodi')->first();

        if (!$dosen || !$mk || !$prodi) return;

        $rps = Rps::firstOrCreate(['kode_rps' => 'RPS-TI201-2024-1'], [
            'mata_kuliah_id'      => $mk->id,
            'dosen_id'            => $dosen->id,
            'prodi_id'            => $prodi->id,
            'tahun_akademik'      => '2024/2025',
            'semester'            => 3,
            'deskripsi'           => 'Mata kuliah ini membahas konsep dan praktik pemrograman web menggunakan HTML, CSS, JavaScript, dan PHP.',
            'bahan_kajian'        => "1. Pengenalan Web\n2. HTML5 dan CSS3\n3. JavaScript\n4. PHP Dasar\n5. PHP OOP\n6. MySQL\n7. Framework PHP",
            'metode_pembelajaran' => "Ceramah, Diskusi, Praktikum, Project Based Learning",
            'media_pembelajaran'  => "Laptop, Proyektor, LMS, IDE (VS Code)",
            'pengalaman_belajar'  => "Mahasiswa mengerjakan project web sederhana secara mandiri dan kelompok",
            'kriteria_penilaian'  => "Tugas: 30%, UTS: 30%, UAS: 40%",
            'bobot_penilaian'     => "Tugas 30%, UTS 30%, UAS 40%",
            'referensi_utama'     => "1. Welling, L. & Thomson, L. (2017). PHP and MySQL Web Development. Addison-Wesley.",
            'referensi_pendukung' => "1. Duckett, J. (2014). HTML & CSS: Design and Build Websites. Wiley.",
            'status'              => 'disetujui',
            'submitted_at'        => now()->subDays(10),
            'approved_at'         => now()->subDays(5),
            'approved_by'         => $admin?->id,
        ]);

        // Create 16 meeting details
        for ($i = 1; $i <= 16; $i++) {
            RpsDetail::firstOrCreate(['rps_id' => $rps->id, 'pertemuan_ke' => $i], [
                'kemampuan_akhir'   => "Mahasiswa mampu memahami materi pertemuan ke-{$i}",
                'materi'            => "Materi Pertemuan {$i}: " . $this->getMateri($i),
                'metode'            => $i <= 8 ? 'Ceramah, Diskusi' : 'Praktikum',
                'waktu'             => '2 x 50 menit',
                'pengalaman_belajar'=> "Mahasiswa mengerjakan latihan dan tugas terkait materi pertemuan {$i}",
                'indikator'         => "Ketepatan dalam memahami dan menerapkan materi pertemuan {$i}",
                'kriteria'          => 'Rubrik penilaian tugas dan kuis',
                'bobot'             => $i == 8 ? 30 : ($i == 16 ? 40 : 1.875),
            ]);
        }

        // Add revision history
        RpsRevision::firstOrCreate(['rps_id' => $rps->id, 'status_baru' => 'disetujui'], [
            'user_id'           => $admin?->id ?? 1,
            'catatan'           => 'RPS telah disetujui oleh Admin Prodi',
            'status_sebelumnya' => 'diajukan',
        ]);
    }

    private function getMateri(int $pertemuan): string
    {
        $materi = [
            1 => 'Pengenalan Web dan Internet',
            2 => 'HTML5 Dasar',
            3 => 'CSS3 dan Styling',
            4 => 'JavaScript Dasar',
            5 => 'JavaScript DOM',
            6 => 'PHP Dasar',
            7 => 'PHP Form dan Validasi',
            8 => 'UTS - Review Materi 1-7',
            9 => 'PHP OOP',
            10 => 'MySQL dan PDO',
            11 => 'CRUD dengan PHP-MySQL',
            12 => 'Session dan Cookie',
            13 => 'Upload File',
            14 => 'Framework PHP (Laravel Intro)',
            15 => 'Project Web Sederhana',
            16 => 'UAS - Presentasi Project',
        ];
        return $materi[$pertemuan] ?? "Materi {$pertemuan}";
    }
}

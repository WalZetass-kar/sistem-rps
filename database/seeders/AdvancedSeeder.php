<?php

namespace Database\Seeders;

use App\Models\CampusSetting;
use App\Models\Cpl;
use App\Models\Cpmk;
use App\Models\DocumentNumber;
use App\Models\Kurikulum;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use App\Models\SubCpmk;
use App\Models\TemplateRps;
use Illuminate\Database\Seeder;

class AdvancedSeeder extends Seeder
{
    public function run(): void
    {
        // Campus Settings
        CampusSetting::firstOrCreate([], [
            'nama_kampus'   => 'Nama Institusi Anda',
            'alamat'        => 'Alamat Institusi',
            'telepon'       => '(0XXX) 123456',
            'email'         => 'info@institusi.ac.id',
            'website'       => 'https://www.institusi.ac.id',
            'nama_direktur' => 'Nama Direktur',
            'nama_kaprodi'  => 'Nama Kaprodi',
            'footer_pdf'    => 'Dokumen ini diterbitkan oleh institusi Anda',
            'header_pdf'    => 'NAMA INSTITUSI',
            'tahun_aktif'   => '2024/2025',
        ]);

        // Template RPS
        TemplateRps::firstOrCreate(['nama_template' => 'Template Default'], [
            'header_template' => 'NAMA INSTITUSI',
            'footer_template' => 'Dokumen RPS - Nama Institusi Anda',
            'ukuran_font'     => 10,
            'status'          => 'aktif',
        ]);

        $prodi = ProgramStudi::where('kode_prodi', 'TI')->first();
        if (!$prodi) return;

        // Kurikulum
        $kurikulum = Kurikulum::firstOrCreate(['kode_kurikulum' => 'K-OBE-2024'], [
            'nama_kurikulum' => 'Kurikulum OBE 2024',
            'tahun'          => 2024,
            'prodi_id'       => $prodi->id,
            'status'         => 'aktif',
        ]);

        // Document Number
        DocumentNumber::firstOrCreate(['tahun' => date('Y'), 'prodi_id' => $prodi->id], [
            'format_nomor'  => 'RPS/{PRODI}/{TAHUN}/{NO}',
            'nomor_terakhir' => 1,
        ]);

        // CPL
        $cplData = [
            ['kode_cpl' => 'CPL-1', 'deskripsi' => 'Mampu menerapkan ilmu pengetahuan dan teknologi informasi dalam bidang rekayasa perangkat lunak'],
            ['kode_cpl' => 'CPL-2', 'deskripsi' => 'Mampu merancang dan mengembangkan sistem informasi berbasis komputer'],
            ['kode_cpl' => 'CPL-3', 'deskripsi' => 'Mampu bekerja secara profesional, mandiri, dan bertanggung jawab'],
        ];

        $cpls = [];
        foreach ($cplData as $c) {
            $cpls[$c['kode_cpl']] = Cpl::firstOrCreate(
                ['kode_cpl' => $c['kode_cpl'], 'prodi_id' => $prodi->id],
                array_merge($c, ['prodi_id' => $prodi->id, 'kurikulum_id' => $kurikulum->id])
            );
        }

        // CPMK for Pemrograman Web
        $mk = MataKuliah::where('kode_mk', 'TI201')->first();
        if ($mk) {
            $cpmkData = [
                ['kode_cpmk' => 'CPMK-1', 'deskripsi' => 'Mahasiswa mampu memahami konsep dasar pemrograman web', 'cpl_id' => $cpls['CPL-1']->id],
                ['kode_cpmk' => 'CPMK-2', 'deskripsi' => 'Mahasiswa mampu membuat aplikasi web dinamis menggunakan PHP dan MySQL', 'cpl_id' => $cpls['CPL-2']->id],
                ['kode_cpmk' => 'CPMK-3', 'deskripsi' => 'Mahasiswa mampu menerapkan framework PHP dalam pengembangan web', 'cpl_id' => $cpls['CPL-2']->id],
            ];

            foreach ($cpmkData as $c) {
                $cpmk = Cpmk::firstOrCreate(
                    ['kode_cpmk' => $c['kode_cpmk'], 'mata_kuliah_id' => $mk->id],
                    array_merge($c, ['mata_kuliah_id' => $mk->id])
                );

                // Sub CPMK
                SubCpmk::firstOrCreate(
                    ['kode_sub_cpmk' => $c['kode_cpmk'] . '.1', 'cpmk_id' => $cpmk->id],
                    ['deskripsi' => 'Sub capaian pertama dari ' . $c['kode_cpmk'], 'cpmk_id' => $cpmk->id]
                );
            }
        }
    }
}

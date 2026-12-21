<?php

namespace Database\Seeders;

use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use Illuminate\Database\Seeder;

class MataKuliahSeeder extends Seeder
{
    public function run(): void
    {
        $prodi = ProgramStudi::where('kode_prodi', 'TI')->first();

        $data = [
            ['kode_mk' => 'TI101', 'nama_mk' => 'Algoritma dan Pemrograman', 'sks' => 3, 'semester' => 1],
            ['kode_mk' => 'TI102', 'nama_mk' => 'Basis Data', 'sks' => 3, 'semester' => 2],
            ['kode_mk' => 'TI201', 'nama_mk' => 'Pemrograman Web', 'sks' => 3, 'semester' => 3],
            ['kode_mk' => 'TI202', 'nama_mk' => 'Jaringan Komputer', 'sks' => 2, 'semester' => 3],
            ['kode_mk' => 'TI301', 'nama_mk' => 'Rekayasa Perangkat Lunak', 'sks' => 3, 'semester' => 5],
        ];

        foreach ($data as $item) {
            MataKuliah::firstOrCreate(
                ['kode_mk' => $item['kode_mk']],
                array_merge($item, ['prodi_id' => $prodi->id])
            );
        }
    }
}

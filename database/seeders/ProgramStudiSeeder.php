<?php

namespace Database\Seeders;

use App\Models\ProgramStudi;
use Illuminate\Database\Seeder;

class ProgramStudiSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode_prodi' => 'TI', 'nama_prodi' => 'Teknik Informatika', 'jenjang' => 'D3'],
            ['kode_prodi' => 'MI', 'nama_prodi' => 'Manajemen Informatika', 'jenjang' => 'D3'],
            ['kode_prodi' => 'AK', 'nama_prodi' => 'Akuntansi', 'jenjang' => 'D3'],
            ['kode_prodi' => 'AP', 'nama_prodi' => 'Administrasi Perkantoran', 'jenjang' => 'D3'],
        ];

        foreach ($data as $item) {
            ProgramStudi::firstOrCreate(['kode_prodi' => $item['kode_prodi']], $item);
        }
    }
}

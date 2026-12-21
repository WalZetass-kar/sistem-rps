<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $prodi = ProgramStudi::where('kode_prodi', 'TI')->first();

        // Super Admin
        $admin = User::firstOrCreate(['email' => 'admin@sistem-rps.local'], [
            'name' => 'Super Admin',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
            'status' => 'aktif',
        ]);

        // Admin Prodi
        $adminProdi = User::firstOrCreate(['email' => 'prodi@sistem-rps.local'], [
            'name' => 'Admin Prodi',
            'password' => Hash::make('password123'),
            'role' => 'admin_prodi',
            'prodi_id' => $prodi->id,
            'status' => 'aktif',
        ]);

        // Dosen
        $userDosen = User::firstOrCreate(['email' => 'dosen@sistem-rps.local'], [
            'name' => 'Dosen Contoh',
            'password' => Hash::make('password123'),
            'role' => 'dosen',
            'prodi_id' => $prodi->id,
            'status' => 'aktif',
        ]);
        Dosen::firstOrCreate(['user_id' => $userDosen->id], [
            'nidn' => '1234567890',
            'nama_dosen' => 'Dosen Contoh',
            'gelar' => 'S.Kom.',
            'prodi_id' => $prodi->id,
        ]);

        // Mahasiswa
        $userMhs = User::firstOrCreate(['email' => 'mahasiswa@sistem-rps.local'], [
            'name' => 'Mahasiswa Contoh',
            'password' => Hash::make('password123'),
            'role' => 'mahasiswa',
            'prodi_id' => $prodi->id,
            'status' => 'aktif',
        ]);
        Mahasiswa::firstOrCreate(['user_id' => $userMhs->id], [
            'nim' => '2024TI001',
            'nama_mahasiswa' => 'Mahasiswa Contoh',
            'prodi_id' => $prodi->id,
            'angkatan' => '2024',
        ]);
    }
}

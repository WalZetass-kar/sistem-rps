<?php

namespace Tests;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use App\Models\Rps;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function createProdi(string $kode, string $nama): ProgramStudi
    {
        return ProgramStudi::create([
            'kode_prodi' => $kode,
            'nama_prodi' => $nama,
            'jenjang' => 'D3',
        ]);
    }

    protected function createUser(string $role, ?ProgramStudi $prodi = null, array $overrides = []): User
    {
        $sequence = User::count() + 1;

        $user = User::create(array_merge([
            'name' => ucfirst(str_replace('_', ' ', $role)) . " {$sequence}",
            'email' => "{$role}{$sequence}@example.test",
            'password' => 'password123',
            'role' => $role,
            'prodi_id' => $prodi?->id,
            'status' => 'aktif',
        ], $overrides));

        if ($role === 'dosen') {
            Dosen::create([
                'user_id' => $user->id,
                'nidn' => 'NIDN' . str_pad((string) $sequence, 6, '0', STR_PAD_LEFT),
                'nama_dosen' => $user->name,
                'gelar' => 'M.Kom.',
                'prodi_id' => $prodi?->id,
            ]);
        }

        if ($role === 'mahasiswa') {
            Mahasiswa::create([
                'user_id' => $user->id,
                'nim' => 'NIM' . str_pad((string) $sequence, 6, '0', STR_PAD_LEFT),
                'nama_mahasiswa' => $user->name,
                'prodi_id' => $prodi?->id,
                'angkatan' => '2024',
            ]);
        }

        return $user->fresh(['dosen', 'mahasiswa']);
    }

    protected function createMataKuliah(ProgramStudi $prodi, array $overrides = []): MataKuliah
    {
        $sequence = MataKuliah::count() + 1;

        return MataKuliah::create(array_merge([
            'kode_mk' => 'MK' . str_pad((string) $sequence, 3, '0', STR_PAD_LEFT),
            'nama_mk' => "Mata Kuliah {$sequence}",
            'sks' => 3,
            'semester' => 1,
            'prodi_id' => $prodi->id,
        ], $overrides));
    }

    protected function createRps(User $dosenUser, MataKuliah $mataKuliah, array $overrides = []): Rps
    {
        return Rps::create(array_merge([
            'kode_rps' => 'RPS-' . $mataKuliah->kode_mk . '-' . uniqid(),
            'nomor_dokumen' => 'DOC-' . uniqid(),
            'mata_kuliah_id' => $mataKuliah->id,
            'dosen_id' => $dosenUser->dosen->id,
            'prodi_id' => $mataKuliah->prodi_id,
            'tahun_akademik' => '2026/2027',
            'semester' => 1,
            'deskripsi' => 'Deskripsi awal',
            'status' => 'draft',
        ], $overrides));
    }
}

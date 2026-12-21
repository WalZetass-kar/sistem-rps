<?php

namespace App\Imports;

use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class MahasiswaImport implements ToCollection, WithHeadingRow, SkipsOnError
{
    use SkipsErrors;

    private int $count = 0;
    public function __construct(private readonly ?int $forcedProdiId = null) {}

    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            $prodi = $this->resolveProdi($row['kode_prodi'] ?? null);
            if (!$prodi || empty($row['nim']) || empty($row['email'])) continue;
            if (User::where('email', $row['email'])->exists()) continue;

            $user = User::create([
                'name'     => $row['nama_mahasiswa'],
                'email'    => $row['email'],
                'password' => Hash::make($row['password'] ?? 'password123'),
                'role'     => 'mahasiswa',
                'prodi_id' => $prodi->id,
                'status'   => 'aktif',
            ]);

            Mahasiswa::create([
                'user_id'        => $user->id,
                'nim'            => $row['nim'],
                'nama_mahasiswa' => $row['nama_mahasiswa'],
                'prodi_id'       => $prodi->id,
                'angkatan'       => $row['angkatan'] ?? date('Y'),
            ]);

            $this->count++;
        }
    }

    public function getRowCount(): int { return $this->count; }

    private function resolveProdi(?string $kodeProdi): ?ProgramStudi
    {
        if ($this->forcedProdiId) {
            return ProgramStudi::find($this->forcedProdiId);
        }

        return ProgramStudi::where('kode_prodi', strtoupper(trim($kodeProdi ?? '')))->first();
    }
}

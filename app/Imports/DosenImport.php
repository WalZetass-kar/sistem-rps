<?php

namespace App\Imports;

use App\Models\Dosen;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class DosenImport implements ToCollection, WithHeadingRow, SkipsOnError
{
    use SkipsErrors;

    private int $count = 0;
    public function __construct(private readonly ?int $forcedProdiId = null) {}

    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            $prodi = $this->resolveProdi($row['kode_prodi'] ?? null);
            if (!$prodi || empty($row['nidn']) || empty($row['email'])) continue;
            if (User::where('email', $row['email'])->exists()) continue;
            if (Dosen::where('nidn', $row['nidn'])->exists()) continue;

            $user = User::create([
                'name'     => $row['nama_dosen'],
                'email'    => $row['email'],
                'password' => Hash::make($row['password'] ?? 'password123'),
                'role'     => 'dosen',
                'prodi_id' => $prodi->id,
                'status'   => 'aktif',
            ]);

            Dosen::create([
                'user_id'    => $user->id,
                'nidn'       => $row['nidn'],
                'nama_dosen' => $row['nama_dosen'],
                'gelar'      => $row['gelar'] ?? null,
                'prodi_id'   => $prodi->id,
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

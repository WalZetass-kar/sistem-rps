<?php

namespace App\Imports;

use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class MataKuliahImport implements ToCollection, WithHeadingRow, SkipsOnError
{
    use SkipsErrors;

    private int $count = 0;
    public function __construct(private readonly ?int $forcedProdiId = null) {}

    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            $prodi = $this->resolveProdi($row['kode_prodi'] ?? null);
            if (!$prodi || empty($row['kode_mk'])) continue;
            if (MataKuliah::where('kode_mk', $row['kode_mk'])->exists()) continue;

            MataKuliah::create([
                'kode_mk'  => $row['kode_mk'],
                'nama_mk'  => $row['nama_mk'],
                'sks'      => (int)($row['sks'] ?? 3),
                'semester' => (int)($row['semester'] ?? 1),
                'prodi_id' => $prodi->id,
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

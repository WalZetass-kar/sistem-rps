<?php

namespace App\Exports;

use App\Models\Rps;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RpsExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    public function __construct(private array $filters = []) {}

    public function query()
    {
        $query = Rps::with(['mataKuliah', 'dosen', 'prodi']);

        if (!empty($this->filters['prodi_id'])) $query->where('prodi_id', $this->filters['prodi_id']);
        if (!empty($this->filters['tahun_akademik'])) $query->where('tahun_akademik', $this->filters['tahun_akademik']);
        if (!empty($this->filters['status'])) $query->where('status', $this->filters['status']);

        return $query;
    }

    public function headings(): array
    {
        return ['No', 'Kode RPS', 'Mata Kuliah', 'Kode MK', 'SKS', 'Dosen', 'Program Studi', 'Tahun Akademik', 'Semester', 'Status', 'Tanggal Diajukan', 'Tanggal Disetujui'];
    }

    public function map($rps): array
    {
        static $no = 0;
        $no++;
        return [
            $no,
            $rps->kode_rps,
            $rps->mataKuliah?->nama_mk,
            $rps->mataKuliah?->kode_mk,
            $rps->mataKuliah?->sks,
            $rps->dosen?->nama_lengkap,
            $rps->prodi?->nama_prodi,
            $rps->tahun_akademik,
            $rps->semester,
            strtoupper($rps->status),
            $rps->submitted_at?->format('d/m/Y'),
            $rps->approved_at?->format('d/m/Y'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1e40af']], 'font' => ['color' => ['rgb' => 'FFFFFF'], 'bold' => true]],
        ];
    }
}

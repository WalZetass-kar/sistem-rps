<?php

namespace App\Exports;

use App\Models\Rps;
use App\Models\CampusSetting;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\TblWidth;
use PhpOffice\PhpWord\Style\Table;

class RpsWordExport
{
    public function __construct(private Rps $rps, private CampusSetting $setting) {}

    public function download(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Arial');
        $phpWord->setDefaultFontSize(10);

        $section = $phpWord->addSection([
            'orientation' => 'landscape',
            'marginTop'   => 720, 'marginBottom' => 720,
            'marginLeft'  => 720, 'marginRight'  => 720,
        ]);

        $blueColor = '1e40af';
        $lightBlue = 'dce8ff';

        // ── KOP ──────────────────────────────────────────────────────
        $kopTable = $section->addTable(['borderSize' => 8, 'borderColor' => $blueColor, 'cellMargin' => 80]);
        $kopTable->addRow(1200);
        $logoCell = $kopTable->addCell(1200, ['bgColor' => 'f0f4ff', 'borderRightSize' => 8, 'borderRightColor' => $blueColor]);
        $logoCell->addText('RPS', ['bold' => true, 'color' => $blueColor, 'size' => 14], ['alignment' => 'center']);

        $textCell = $kopTable->addCell(8000);
        $textCell->addText(
            strtoupper($this->setting->nama_kampus ?? 'SISTEM RPS'),
            ['bold' => true, 'color' => $blueColor, 'size' => 14],
            ['alignment' => 'center']
        );
        $textCell->addText(
            'PROGRAM STUDI ' . strtoupper($this->rps->prodi?->nama_prodi ?? ''),
            ['bold' => true, 'color' => $blueColor, 'size' => 11],
            ['alignment' => 'center']
        );
        if ($this->setting->alamat) {
            $textCell->addText($this->setting->alamat, ['size' => 8, 'color' => '555555'], ['alignment' => 'center']);
        }
        $textCell->addText(
            'RENCANA PEMBELAJARAN SEMESTER (RPS)',
            ['bold' => true, 'color' => 'ffffff', 'size' => 11],
            ['alignment' => 'center', 'shading' => ['fill' => $blueColor]]
        );

        $infoCell = $kopTable->addCell(2000, ['bgColor' => 'f0f4ff', 'borderLeftSize' => 8, 'borderLeftColor' => $blueColor]);
        $infoCell->addText('No. Dokumen', ['size' => 8, 'color' => '555555'], ['alignment' => 'center']);
        $infoCell->addText($this->rps->nomor_dokumen ?? $this->rps->kode_rps, ['bold' => true, 'size' => 8, 'color' => $blueColor], ['alignment' => 'center']);
        $infoCell->addText('Tgl: ' . $this->rps->created_at->format('d/m/Y'), ['size' => 8], ['alignment' => 'center']);

        $section->addTextBreak(1);

        // ── IDENTITAS MK ─────────────────────────────────────────────
        $this->addSectionHeader($section, 'IDENTITAS MATA KULIAH', $blueColor);
        $idTable = $section->addTable(['borderSize' => 4, 'borderColor' => 'aaaaaa', 'cellMargin' => 60]);
        $rows = [
            ['Nama Mata Kuliah', $this->rps->mataKuliah?->nama_mk ?? '-', 'Kode Mata Kuliah', $this->rps->mataKuliah?->kode_mk ?? '-'],
            ['Bobot (SKS)', ($this->rps->mataKuliah?->sks ?? '-') . ' SKS', 'Semester', (string)$this->rps->semester],
            ['Tahun Akademik', $this->rps->tahun_akademik ?? '-', 'Program Studi', ($this->rps->prodi?->nama_prodi ?? '-') . ' (' . ($this->rps->prodi?->jenjang ?? '') . ')'],
        ];
        foreach ($rows as $row) {
            $idTable->addRow();
            $idTable->addCell(2000, ['bgColor' => 'f7f9ff'])->addText($row[0], ['bold' => true, 'size' => 9]);
            $idTable->addCell(200)->addText(':', ['size' => 9]);
            $idTable->addCell(3500)->addText($row[1], ['size' => 9]);
            $idTable->addCell(2000, ['bgColor' => 'f7f9ff'])->addText($row[2], ['bold' => true, 'size' => 9]);
            $idTable->addCell(200)->addText(':', ['size' => 9]);
            $idTable->addCell(3500)->addText($row[3], ['size' => 9]);
        }

        $section->addTextBreak(1);

        // ── TANDA TANGAN ─────────────────────────────────────────────
        $this->addSectionHeader($section, 'PENGESAHAN', $blueColor);
        $ttdTable = $section->addTable(['borderSize' => 4, 'borderColor' => 'aaaaaa', 'cellMargin' => 80]);
        $ttdTable->addRow();
        foreach (['Pengembang RPS', 'Koordinator Bidang Keahlian', 'Kepala Program Studi'] as $title) {
            $ttdTable->addCell(3800)->addText($title, ['bold' => true, 'color' => $blueColor, 'size' => 9], ['alignment' => 'center']);
        }
        $ttdTable->addRow(1200);
        $ttdTable->addCell(3800)->addText('', ['size' => 9]);
        $ttdTable->addCell(3800)->addText('', ['size' => 9]);
        $ttdTable->addCell(3800)->addText('', ['size' => 9]);
        $ttdTable->addRow();
        $ttdTable->addCell(3800)->addText($this->rps->dosen?->nama_lengkap ?? '-', ['bold' => true, 'size' => 9], ['alignment' => 'center']);
        $ttdTable->addCell(3800)->addText('___________________________', ['size' => 9], ['alignment' => 'center']);
        $ttdTable->addCell(3800)->addText($this->setting->nama_kaprodi ?? '___________________________', ['bold' => true, 'size' => 9], ['alignment' => 'center']);

        $section->addTextBreak(1);

        // ── CPL & CPMK ───────────────────────────────────────────────
        $this->addSectionHeader($section, 'CAPAIAN PEMBELAJARAN', $blueColor);
        $cplTable = $section->addTable(['borderSize' => 4, 'borderColor' => 'aaaaaa', 'cellMargin' => 60]);
        $cplTable->addRow();
        $cplTable->addCell(11400, ['bgColor' => $lightBlue])->addText('CPL – PRODI yang Dibebankan pada Mata Kuliah', ['bold' => true, 'size' => 9]);
        foreach ($this->rps->cpls as $cpl) {
            $cplTable->addRow();
            $cplTable->addCell(1200, ['bgColor' => $blueColor])->addText($cpl->kode_cpl, ['bold' => true, 'color' => 'ffffff', 'size' => 9], ['alignment' => 'center']);
            $cplTable->addCell(10200)->addText($cpl->deskripsi, ['size' => 9]);
        }
        $cplTable->addRow();
        $cplTable->addCell(11400, ['bgColor' => $lightBlue])->addText('CPMK (Capaian Pembelajaran Mata Kuliah)', ['bold' => true, 'size' => 9]);
        foreach ($this->rps->cpmks as $cpmk) {
            $cplTable->addRow();
            $cplTable->addCell(1200, ['bgColor' => '0891b2'])->addText($cpmk->kode_cpmk, ['bold' => true, 'color' => 'ffffff', 'size' => 9], ['alignment' => 'center']);
            $cplTable->addCell(10200)->addText($cpmk->deskripsi, ['size' => 9]);
        }

        $section->addTextBreak(1);

        // ── DESKRIPSI ────────────────────────────────────────────────
        $this->addSectionHeader($section, 'DESKRIPSI SINGKAT DAN BAHAN KAJIAN', $blueColor);
        $descTable = $section->addTable(['borderSize' => 4, 'borderColor' => 'aaaaaa', 'cellMargin' => 60]);
        $descRows = [
            ['Deskripsi Singkat MK', $this->rps->deskripsi ?? '-'],
            ['Bahan Kajian / Materi', $this->rps->bahan_kajian ?? '-'],
            ['Metode Pembelajaran', $this->rps->metode_pembelajaran ?? '-'],
            ['Media Pembelajaran', $this->rps->media_pembelajaran ?? '-'],
            ['Pustaka', trim(($this->rps->referensi_utama ?? '') . "\n" . ($this->rps->referensi_pendukung ?? ''))],
        ];
        foreach ($descRows as $row) {
            $descTable->addRow();
            $descTable->addCell(2200, ['bgColor' => 'f7f9ff'])->addText($row[0], ['bold' => true, 'size' => 9]);
            $descTable->addCell(200)->addText(':', ['size' => 9]);
            $descTable->addCell(9000)->addText($row[1], ['size' => 9]);
        }

        $section->addTextBreak(1);

        // ── TABEL 16 PERTEMUAN ───────────────────────────────────────
        $this->addSectionHeader($section, 'RENCANA PEMBELAJARAN PER PERTEMUAN', $blueColor);
        $ptmTable = $section->addTable(['borderSize' => 4, 'borderColor' => 'aaaaaa', 'cellMargin' => 50]);
        $headers = ['Mg.', 'Sub-CPMK / Kemampuan Akhir', 'Bahan Kajian', 'Metode', 'Waktu', 'Pengalaman Belajar', 'Kriteria Penilaian', 'Indikator', 'Bobot'];
        $widths  = [400, 1600, 1600, 1000, 600, 1600, 1300, 1300, 500];
        $ptmTable->addRow();
        foreach ($headers as $i => $h) {
            $ptmTable->addCell($widths[$i], ['bgColor' => $blueColor])->addText($h, ['bold' => true, 'color' => 'ffffff', 'size' => 8], ['alignment' => 'center']);
        }
        foreach ($this->rps->details as $d) {
            $ptmTable->addRow();
            $ptmTable->addCell($widths[0])->addText((string)$d->pertemuan_ke, ['bold' => true, 'size' => 8], ['alignment' => 'center']);
            $ptmTable->addCell($widths[1])->addText($d->kemampuan_akhir ?? '', ['size' => 8]);
            $ptmTable->addCell($widths[2])->addText($d->materi ?? '', ['size' => 8]);
            $ptmTable->addCell($widths[3])->addText($d->metode ?? '', ['size' => 8]);
            $ptmTable->addCell($widths[4])->addText($d->waktu ?? '', ['size' => 8], ['alignment' => 'center']);
            $ptmTable->addCell($widths[5])->addText($d->pengalaman_belajar ?? '', ['size' => 8]);
            $ptmTable->addCell($widths[6])->addText($d->kriteria ?? '', ['size' => 8]);
            $ptmTable->addCell($widths[7])->addText($d->indikator ?? '', ['size' => 8]);
            $ptmTable->addCell($widths[8])->addText($d->bobot ? $d->bobot . '%' : '', ['size' => 8], ['alignment' => 'center']);
        }

        $section->addTextBreak(1);

        // ── EVALUASI ─────────────────────────────────────────────────
        $this->addSectionHeader($section, 'KOMPONEN DAN KRITERIA EVALUASI', $blueColor);
        $evalTable = $section->addTable(['borderSize' => 4, 'borderColor' => 'aaaaaa', 'cellMargin' => 60]);
        $evalTable->addRow();
        $evalTable->addCell(5700, ['bgColor' => $lightBlue])->addText('B. Komponen Evaluasi', ['bold' => true, 'size' => 9]);
        $evalTable->addCell(5700, ['bgColor' => $lightBlue])->addText('C. Kriteria Evaluasi', ['bold' => true, 'size' => 9]);
        $evalTable->addRow();
        $kompCell = $evalTable->addCell(5700);
        $kompCell->addText('Kehadiran: 15% | Formatif: 15% | Tugas: 20% | UTS: 20% | UAS: 30%', ['size' => 9]);
        $kritCell = $evalTable->addCell(5700);
        $kritCell->addText('A (81-100): Sangat Baik | B (70-80): Baik | C (60-69): Cukup | D (50-59): Kurang | E (<50): Tidak Lulus', ['size' => 9]);

        // ── FOOTER ───────────────────────────────────────────────────
        $section->addTextBreak(1);
        $section->addText(
            ($this->setting->footer_pdf ?? 'Dokumen ini diterbitkan oleh ' . ($this->setting->nama_kampus ?? 'Sistem RPS')) . ' | Dicetak: ' . now()->format('d/m/Y H:i'),
            ['size' => 8, 'color' => '777777'],
            ['alignment' => 'center']
        );

        // Stream download
        $filename = 'RPS-' . $this->rps->kode_rps . '.docx';
        return response()->stream(function () use ($phpWord) {
            $writer = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
            $writer->save('php://output');
        }, 200, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control'       => 'max-age=0',
        ]);
    }

    private function addSectionHeader($section, string $text, string $color): void
    {
        $section->addText($text, ['bold' => true, 'color' => 'ffffff', 'size' => 10], [
            'shading'   => ['fill' => $color],
            'alignment' => 'center',
            'spaceAfter' => 0,
        ]);
    }
}

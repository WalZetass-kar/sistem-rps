<?php

namespace App\Http\Controllers;

use App\Exports\RpsExport;
use App\Exports\RpsWordExport;
use App\Models\CampusSetting;
use App\Models\DownloadLog;
use App\Models\Rps;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function pdfRps(Rps $rps)
    {
        $this->authorizeDownload($rps);
        $rps->load([
            'mataKuliah', 'dosen.prodi', 'dosen.user.digitalSignature',
            'prodi', 'kurikulum', 'details',
            'approvedBy.digitalSignature',
            'cpls', 'cpmks', 'subCpmks',
        ]);

        $setting  = CampusSetting::get();
        $verifyUrl = route('rps.verify', $rps->kode_rps);

        $pdf = Pdf::loadView('exports.rps-pdf', compact('rps', 'setting', 'verifyUrl'))
            ->setPaper('a4', 'landscape')
            ->setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => false, 'defaultFont' => 'Arial']);

        DownloadLog::record($rps->id);
        return $pdf->download("RPS-{$rps->kode_rps}.pdf");
    }

    public function wordRps(Rps $rps)
    {
        $this->authorizeDownload($rps);
        $rps->load(['mataKuliah', 'dosen.prodi', 'prodi', 'kurikulum', 'details', 'approvedBy', 'cpls', 'cpmks']);
        $setting = CampusSetting::get();
        DownloadLog::record($rps->id);
        return (new RpsWordExport($rps, $setting))->download();
    }

    public function excelRps(Request $request)
    {
        abort_if(!in_array(auth()->user()->role, ['super_admin', 'admin_prodi']), 403);
        return Excel::download(new RpsExport($request->only(['prodi_id', 'tahun_akademik', 'status'])), 'daftar-rps-' . date('Ymd') . '.xlsx');
    }

    private function authorizeDownload(Rps $rps): void
    {
        $user = auth()->user();
        if ($user->isMahasiswa() && ($rps->status !== 'disetujui' || $rps->prodi_id !== $user->mahasiswa?->prodi_id)) abort(403);
        if ($user->isDosen() && $rps->dosen_id !== $user->dosen?->id) abort(403);
        if ($user->isAdminProdi() && $rps->prodi_id !== $user->prodi_id) abort(403);
    }
}

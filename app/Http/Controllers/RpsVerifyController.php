<?php

namespace App\Http\Controllers;

use App\Models\Rps;

class RpsVerifyController extends Controller
{
    // Public QR verification page
    public function verify(string $kode)
    {
        $rps = Rps::where(function ($query) use ($kode) {
                $query->where('kode_rps', $kode)
                    ->orWhere('nomor_dokumen', $kode);
            })
            ->where('status', 'disetujui')
            ->with(['mataKuliah', 'dosen', 'prodi', 'approvedBy'])
            ->first();

        return view('rps.verify', compact('rps', 'kode'));
    }
}

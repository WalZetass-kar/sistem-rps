<?php

namespace App\Http\Controllers;

use App\Models\CampusSetting;
use App\Models\Dosen;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use App\Models\Rps;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index(Request $request)
    {
        $hasFilter = $request->hasAny(['search', 'prodi_id', 'semester', 'tahun_akademik', 'dosen_id']);

        $rps = collect();
        if ($hasFilter) {
            $query = Rps::where('status', 'disetujui')
                ->where('is_archived', false)
                ->with(['mataKuliah', 'dosen', 'prodi']);

            if ($request->filled('search')) {
                $s = $request->search;
                $query->where(function ($q) use ($s) {
                    $q->whereHas('mataKuliah', fn($q2) => $q2->where('nama_mk', 'like', "%{$s}%")->orWhere('kode_mk', 'like', "%{$s}%"))
                      ->orWhereHas('dosen', fn($q2) => $q2->where('nama_dosen', 'like', "%{$s}%"));
                });
            }
            if ($request->filled('prodi_id'))      $query->where('prodi_id', $request->prodi_id);
            if ($request->filled('semester'))       $query->where('semester', $request->semester);
            if ($request->filled('tahun_akademik')) $query->where('tahun_akademik', $request->tahun_akademik);
            if ($request->filled('dosen_id'))       $query->where('dosen_id', $request->dosen_id);

            $rps = $query->latest()->paginate(12)->withQueryString();
        }

        $prodi   = ProgramStudi::orderBy('nama_prodi')->get();
        $dosen   = Dosen::orderBy('nama_dosen')->get();
        $tahunList = Rps::where('status', 'disetujui')->distinct()->orderByDesc('tahun_akademik')->pluck('tahun_akademik');
        $setting = CampusSetting::get();
        $stats   = [
            'total_rps'   => Rps::where('status', 'disetujui')->count(),
            'total_prodi' => ProgramStudi::count(),
            'total_dosen' => Dosen::count(),
            'total_mk'    => MataKuliah::count(),
        ];

        return view('landing', compact('rps', 'prodi', 'dosen', 'tahunList', 'setting', 'stats', 'hasFilter'));
    }
}

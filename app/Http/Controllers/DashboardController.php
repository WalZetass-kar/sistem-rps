<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Dosen;
use App\Models\MataKuliah;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\Rps;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $request = request();

        return match($user->role) {
            'super_admin'  => $this->superAdminDashboard(),
            'admin_prodi'  => $this->adminProdiDashboard($user),
            'dosen'        => $this->dosenDashboard($user),
            'mahasiswa'    => $this->mahasiswaDashboard($request),
            default        => abort(403),
        };
    }

    private function superAdminDashboard()
    {
        $stats = [
            'total_rps'       => Rps::count(),
            'total_dosen'     => Dosen::count(),
            'total_mahasiswa' => Mahasiswa::count(),
            'total_mk'        => MataKuliah::count(),
            'total_prodi'     => ProgramStudi::count(),
        ];

        $rps_per_semester = Rps::selectRaw('tahun_akademik, COUNT(*) as total')
            ->groupBy('tahun_akademik')
            ->orderBy('tahun_akademik')
            ->get();

        $rps_terbaru = Rps::with(['mataKuliah', 'dosen', 'prodi'])
            ->latest()->limit(5)->get();

        $aktivitas = ActivityLog::with('user')->latest()->limit(10)->get();

        return view('dashboard.super-admin', compact('stats', 'rps_per_semester', 'rps_terbaru', 'aktivitas'));
    }

    private function adminProdiDashboard($user)
    {
        $prodiId = $user->prodi_id;
        $stats = [
            'total_rps'    => Rps::where('prodi_id', $prodiId)->count(),
            'menunggu'     => Rps::where('prodi_id', $prodiId)->where('status', 'diajukan')->count(),
            'revisi'       => Rps::where('prodi_id', $prodiId)->where('status', 'revisi')->count(),
            'disetujui'    => Rps::where('prodi_id', $prodiId)->where('status', 'disetujui')->count(),
        ];
        $dosen_prodi = Dosen::where('prodi_id', $prodiId)->with('user')->get();
        $rps_menunggu = Rps::where('prodi_id', $prodiId)->where('status', 'diajukan')
            ->with(['mataKuliah', 'dosen'])->latest()->limit(5)->get();

        return view('dashboard.admin-prodi', compact('stats', 'dosen_prodi', 'rps_menunggu'));
    }

    private function dosenDashboard($user)
    {
        $dosen = $user->dosen;
        if (!$dosen) return view('dashboard.dosen', ['stats' => [], 'rps_list' => collect()]);

        $stats = [
            'total'    => Rps::where('dosen_id', $dosen->id)->count(),
            'draft'    => Rps::where('dosen_id', $dosen->id)->where('status', 'draft')->count(),
            'diajukan' => Rps::where('dosen_id', $dosen->id)->where('status', 'diajukan')->count(),
            'revisi'   => Rps::where('dosen_id', $dosen->id)->where('status', 'revisi')->count(),
            'disetujui'=> Rps::where('dosen_id', $dosen->id)->where('status', 'disetujui')->count(),
        ];
        $rps_list = Rps::where('dosen_id', $dosen->id)->with('mataKuliah')->latest()->limit(5)->get();

        return view('dashboard.dosen', compact('stats', 'rps_list'));
    }

    private function mahasiswaDashboard(Request $request)
    {
        $mahasiswa = auth()->user()?->mahasiswa;
        $prodiId = $mahasiswa?->prodi_id;

        $rps = Rps::where('status', 'disetujui')
            ->when($prodiId, fn ($query) => $query->where('prodi_id', $prodiId))
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($nested) use ($search) {
                    $nested->whereHas('mataKuliah', function ($mataKuliah) use ($search) {
                        $mataKuliah->where('nama_mk', 'like', "%{$search}%")
                            ->orWhere('kode_mk', 'like', "%{$search}%");
                    })->orWhereHas('dosen', function ($dosen) use ($search) {
                        $dosen->where('nama_dosen', 'like', "%{$search}%");
                    });
                });
            })
            ->with(['mataKuliah', 'dosen', 'prodi'])
            ->latest()->paginate(10);

        return view('dashboard.mahasiswa', compact('rps'));
    }
}

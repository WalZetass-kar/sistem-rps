<?php
namespace App\Http\Controllers;
use App\Models\{Rps, ProgramStudi, Dosen, MataKuliah};
use Illuminate\Support\Facades\DB;
class AnalyticsController extends Controller {
    public function index() {
        $rpsPerProdi = ProgramStudi::withCount(['rps as total_rps','rps as rps_disetujui'=>fn($q)=>$q->where('status','disetujui')])->get();
        $rpsPerStatus = Rps::select('status',DB::raw('count(*) as total'))->groupBy('status')->pluck('total','status');
        $dosenAktif = Dosen::withCount('rps')->orderByDesc('rps_count')->take(10)->get();
        $mkTanpaRps = MataKuliah::doesntHave('rps')->count();
        $rpsPerBulan = Rps::select(DB::raw('MONTH(created_at) as bulan'),DB::raw('count(*) as total'))->whereYear('created_at',date('Y'))->groupBy('bulan')->pluck('total','bulan');
        return view('analytics.index', compact('rpsPerProdi','rpsPerStatus','dosenAktif','mkTanpaRps','rpsPerBulan'));
    }
}

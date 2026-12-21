<?php
namespace App\Http\Controllers;
use App\Models\{PlagiarismReport, Rps};
use Illuminate\Http\Request;
class PlagiarismController extends Controller {
    public function index() {
        $reports = PlagiarismReport::with(['rps.mataKuliah','checker'])->latest()->paginate(15);
        return view('plagiarism.index', compact('reports'));
    }
    public function check(Request $request) {
        $request->validate(['rps_id'=>'required|exists:rps,id']);
        $rps = Rps::with(['mataKuliah','details'])->findOrFail($request->rps_id);
        $targetText = $this->buildComparisonText($rps);
        $allRps = Rps::with(['mataKuliah','details'])->where('id','!=',$rps->id)->where('status','disetujui')->get();
        $results = [];
        $maxSimilarity = 0;
        foreach ($allRps as $other) {
            $otherText = $this->buildComparisonText($other);
            if ($targetText === '' || $otherText === '') {
                continue;
            }
            similar_text(strtolower($targetText), strtolower($otherText), $pct);
            if ($pct > 20) {
                $results[] = ['rps_id'=>$other->id,'nama_mk'=>$other->mataKuliah?->nama_mk,'similarity'=>round($pct,2)];
                $maxSimilarity = max($maxSimilarity, $pct);
            }
        }
        $status = $maxSimilarity < 30 ? 'aman' : ($maxSimilarity < 60 ? 'peringatan' : 'plagiat');
        $report = PlagiarismReport::create(['rps_id'=>$rps->id,'checked_by'=>auth()->id(),'similarity_score'=>$maxSimilarity,'detail_hasil'=>$results,'status'=>$status]);
        return back()->with('success','Pengecekan selesai. Similarity: '.round($maxSimilarity,1).'%');
    }

    private function buildComparisonText(Rps $rps): string
    {
        return trim(collect([
            $rps->deskripsi,
            $rps->bahan_kajian,
            $rps->metode_pembelajaran,
            $rps->referensi_utama,
            $rps->referensi_pendukung,
            $rps->details->pluck('materi')->implode(' '),
        ])->filter()->implode(' '));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Rps;
use Illuminate\Http\Request;

class RpsArchiveController extends Controller
{
    public function index(Request $request)
    {
        $query = Rps::where('is_archived', true)->with(['mataKuliah', 'dosen', 'prodi']);
        if (auth()->user()->isAdminProdi()) $query->where('prodi_id', auth()->user()->prodi_id);
        if ($request->filled('search')) {
            $query->whereHas('mataKuliah', fn($q) => $q->where('nama_mk', 'like', "%{$request->search}%"));
        }
        $rps = $query->latest('archived_at')->paginate(15)->withQueryString();
        return view('rps.archive', compact('rps'));
    }

    public function archive(Rps $rps)
    {
        $this->ensureCanReviewRps($rps);
        $rps->update([
            'is_archived' => true,
            'archived_at' => now(),
            'archived_by' => auth()->id(),
        ]);
        ActivityLog::log('Arsip RPS', "RPS {$rps->kode_rps} diarsipkan");
        return back()->with('success', 'RPS berhasil diarsipkan.');
    }

    public function restore(Rps $rps)
    {
        $this->ensureCanReviewRps($rps);
        $rps->update(['is_archived' => false, 'archived_at' => null, 'archived_by' => null]);
        ActivityLog::log('Restore RPS', "RPS {$rps->kode_rps} dipulihkan dari arsip");
        return back()->with('success', 'RPS berhasil dipulihkan.');
    }
}

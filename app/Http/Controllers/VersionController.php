<?php

namespace App\Http\Controllers;

use App\Models\DocumentVersion;
use App\Models\Rps;
use Illuminate\Http\Request;

class VersionController extends Controller
{
    public function index(Rps $rps)
    {
        $this->ensureCanEditRps($rps);

        $versions = DocumentVersion::where('rps_id', $rps->id)->with('user')->orderByDesc('versi')->get();
        return view('versions.index', compact('rps', 'versions'));
    }

    public function store(Rps $rps, Request $request)
    {
        $this->ensureCanEditRps($rps);
        $request->validate(['label' => 'nullable|string|max:100', 'catatan' => 'nullable|string|max:500']);

        $lastVersi = DocumentVersion::where('rps_id', $rps->id)->max('versi') ?? 0;
        DocumentVersion::create([
            'rps_id' => $rps->id,
            'user_id' => auth()->id(),
            'versi' => $lastVersi + 1,
            'label' => $request->label ?: 'v' . ($lastVersi + 1),
            'snapshot_data' => $rps->makeVersionSnapshot(),
            'catatan_perubahan' => $request->catatan,
        ]);

        return back()->with('success', 'Versi baru disimpan.');
    }

    public function restore(DocumentVersion $version)
    {
        $version->loadMissing('rps');
        $this->ensureCanEditRps($version->rps);

        $version->rps->restoreFromVersionSnapshot($version->snapshot_data ?? []);

        return back()->with('success', 'RPS berhasil di-restore ke versi ' . $version->label);
    }
}

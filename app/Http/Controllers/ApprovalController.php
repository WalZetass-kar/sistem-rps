<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ApprovalHistory;
use App\Models\ApprovalStep;
use App\Models\NotificationRps;
use App\Models\Rps;
use App\Models\RpsRevision;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    public function steps()
    {
        $steps = ApprovalStep::orderBy('urutan')->get();
        return view('approval.steps', compact('steps'));
    }

    public function storeStep(Request $request)
    {
        $data = $request->validate([
            'nama_step' => 'required|string|max:100',
            'role_required' => 'required|in:admin_prodi,kaprodi,wakil_direktur,super_admin',
            'urutan' => 'required|integer|min:1',
        ]);

        ApprovalStep::create($data);
        return back()->with('success', 'Step approval ditambahkan.');
    }

    public function destroyStep(ApprovalStep $step)
    {
        $step->delete();

        return back()->with('success', 'Step approval dihapus.');
    }

    public function history(Rps $rps)
    {
        $this->ensureCanViewRpsWorkflow($rps);

        $histories = ApprovalHistory::where('rps_id', $rps->id)->with(['user', 'step'])->latest()->get();
        return view('approval.history', compact('rps', 'histories'));
    }

    public function approve(Request $request, Rps $rps)
    {
        $this->ensureCanReviewRps($rps);
        abort_if($rps->status !== 'diajukan', 403, 'RPS ini belum siap direview.');

        $data = $request->validate(['aksi' => 'required|in:approve,revisi', 'catatan' => 'nullable|string']);
        $newStatus = $data['aksi'] === 'approve' ? 'disetujui' : 'revisi';

        ApprovalHistory::create([
            'rps_id' => $rps->id,
            'user_id' => auth()->id(),
            'aksi' => $data['aksi'],
            'catatan' => $data['catatan'] ?? null,
        ]);

        RpsRevision::create([
            'rps_id' => $rps->id,
            'user_id' => auth()->id(),
            'catatan' => $data['catatan'] ?? null,
            'status_sebelumnya' => $rps->status,
            'status_baru' => $newStatus,
        ]);

        $rps->status = $newStatus;
        $rps->approved_at = $newStatus === 'disetujui' ? now() : null;
        $rps->approved_by = $newStatus === 'disetujui' ? auth()->id() : null;
        $rps->save();

        NotificationRps::create([
            'user_id' => $rps->dosen->user_id,
            'judul' => 'RPS ' . $rps->mataKuliah?->nama_mk . ' ' . ucfirst($data['aksi']),
            'pesan' => $data['catatan'] ?? ($newStatus === 'disetujui' ? 'RPS Anda telah disetujui.' : 'RPS Anda dikembalikan untuk revisi.'),
            'tipe' => $newStatus === 'disetujui' ? 'success' : 'warning',
        ]);

        ActivityLog::log('Approval RPS', "RPS {$rps->kode_rps} -> {$newStatus}");

        return back()->with('success', 'Approval berhasil disimpan.');
    }
}

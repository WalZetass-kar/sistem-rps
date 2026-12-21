<?php

namespace App\Http\Controllers;

use App\Http\Requests\RpsRequest;
use App\Models\ActivityLog;
use App\Models\Cpl;
use App\Models\Cpmk;
use App\Models\DocumentNumber;
use App\Models\Kurikulum;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use App\Models\Rps;
use App\Models\RpsDetail;
use App\Models\RpsRevision;
use App\Models\SubCpmk;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class RpsController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Rps::with(['mataKuliah', 'dosen', 'prodi'])->where('is_archived', false);

        if ($user->isDosen()) {
            $query->where('dosen_id', $user->dosen?->id);
        } elseif ($user->isAdminProdi()) {
            $query->where('prodi_id', $user->prodi_id);
        } elseif ($user->isMahasiswa()) {
            // Filter by mahasiswa's prodi and show only approved
            $mhs = $user->mahasiswa;
            $query->where('status', 'disetujui');
            if ($mhs) $query->where('prodi_id', $mhs->prodi_id);
        }

        if ($request->filled('search')) {
            $search = str_replace(['%', '_'], ['\%', '\_'], $request->search);
            $query->whereHas('mataKuliah', fn($q) => $q->where('nama_mk', 'like', "%{$search}%")
                ->orWhere('kode_mk', 'like', "%{$search}%"));
        }
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('prodi_id')) $query->where('prodi_id', $request->prodi_id);
        if ($request->filled('tahun_akademik')) $query->where('tahun_akademik', $request->tahun_akademik);

        $rps = $query->latest()->paginate(15)->withQueryString();
        $prodi = ProgramStudi::all();
        return view('rps.index', compact('rps', 'prodi'));
    }

    public function create()
    {
        $user = auth()->user();
        $dosen = $user->dosen;
        if (!$dosen) return redirect()->route('dashboard')->with('error', 'Profil dosen tidak ditemukan.');

        $mataKuliah = MataKuliah::where('prodi_id', $dosen->prodi_id)->get();
        $kurikulum = Kurikulum::where('prodi_id', $dosen->prodi_id)->where('status', 'aktif')->get();
        $cpls = Cpl::where('prodi_id', $dosen->prodi_id)->get();
        return view('rps.create', compact('mataKuliah', 'kurikulum', 'cpls'));
    }

    public function store(RpsRequest $request)
    {
        $user = auth()->user();
        $dosen = $user->dosen;
        abort_if(!$dosen, 403, 'Profil dosen tidak ditemukan.');
        $mk = MataKuliah::findOrFail($request->mata_kuliah_id);
        $this->validateRpsScope($request, $dosen->prodi_id, $mk);

        // Generate nomor dokumen
        $nomorDokumen = DocumentNumber::generate($dosen->prodi_id);

        $rps = Rps::create(array_merge($request->only(Rps::VERSIONABLE_FIELDS), [
            'kode_rps'       => 'RPS-' . $mk->kode_mk . '-' . date('Y') . '-' . random_int(100, 999),
            'nomor_dokumen'  => $nomorDokumen,
            'dosen_id'       => $dosen->id,
            'prodi_id'       => $dosen->prodi_id,
        ]));
        $rps->status = 'draft';
        $rps->save();

        // Sync CPL/CPMK/SubCPMK
        if ($request->filled('cpl_ids')) $rps->cpls()->sync($request->cpl_ids);
        if ($request->filled('cpmk_ids')) $rps->cpmks()->sync($request->cpmk_ids);
        if ($request->filled('sub_cpmk_ids')) $rps->subCpmks()->sync($request->sub_cpmk_ids);

        foreach ($request->details as $i => $detail) {
            RpsDetail::create(array_merge($detail, ['rps_id' => $rps->id, 'pertemuan_ke' => $i + 1]));
        }

        ActivityLog::log('Buat RPS', "RPS {$rps->kode_rps} dibuat");
        return redirect()->route('rps.show', $rps)->with('success', 'RPS berhasil dibuat.');
    }

    public function show(Rps $rps)
    {
        $this->ensureCanAccessRps($rps);

        $relations = ['mataKuliah', 'dosen.prodi', 'prodi', 'kurikulum', 'details', 'approvedBy', 'cpls', 'cpmks', 'subCpmks'];
        if ($this->user()->canViewRpsWorkflow($rps)) {
            $relations[] = 'revisions.user';
            $relations[] = 'reviewComments.user';
        }

        $rps->load($relations);
        return view('rps.show', compact('rps'));
    }

    public function edit(Rps $rps)
    {
        $this->ensureCanEditRps($rps);
        $rps->load(['details', 'cpls', 'cpmks', 'subCpmks']);
        $mataKuliah = MataKuliah::where('prodi_id', $rps->prodi_id)->get();
        $kurikulum = Kurikulum::where('prodi_id', $rps->prodi_id)->where('status', 'aktif')->get();
        $cpls = Cpl::where('prodi_id', $rps->prodi_id)->get();
        $cpmks = Cpmk::whereHas('mataKuliah', fn($q) => $q->where('prodi_id', $rps->prodi_id))->with('subCpmk')->get();
        return view('rps.edit', compact('rps', 'mataKuliah', 'kurikulum', 'cpls', 'cpmks'));
    }

    public function update(RpsRequest $request, Rps $rps)
    {
        $this->ensureCanEditRps($rps);

        $mk = MataKuliah::findOrFail($request->mata_kuliah_id);
        $this->validateRpsScope($request, $rps->prodi_id, $mk);

        $rps->update($request->only(Rps::VERSIONABLE_FIELDS));

        if ($request->filled('cpl_ids')) $rps->cpls()->sync($request->cpl_ids);
        if ($request->filled('cpmk_ids')) $rps->cpmks()->sync($request->cpmk_ids);
        if ($request->filled('sub_cpmk_ids')) $rps->subCpmks()->sync($request->sub_cpmk_ids);
        if (!$request->filled('cpl_ids')) $rps->cpls()->sync([]);
        if (!$request->filled('cpmk_ids')) $rps->cpmks()->sync([]);
        if (!$request->filled('sub_cpmk_ids')) $rps->subCpmks()->sync([]);

        $rps->details()->delete();
        foreach ($request->details as $i => $detail) {
            RpsDetail::create(array_merge($detail, ['rps_id' => $rps->id, 'pertemuan_ke' => $i + 1]));
        }

        ActivityLog::log('Edit RPS', "RPS {$rps->kode_rps} diperbarui");
        return redirect()->route('rps.show', $rps)->with('success', 'RPS berhasil diperbarui.');
    }

    public function destroy(Rps $rps)
    {
        $this->ensureCanEditRps($rps);
        $kode = $rps->kode_rps;
        $rps->delete();
        ActivityLog::log('Hapus RPS', "RPS {$kode} dihapus");
        return redirect()->route('rps.index')->with('success', 'RPS berhasil dihapus.');
    }

    public function submit(Rps $rps)
    {
        abort_if(!in_array($rps->status, ['draft', 'revisi']), 403);
        $this->ensureCanEditRps($rps);
        $old = $rps->status;
        $rps->status = 'diajukan';
        $rps->submitted_at = now();
        $rps->save();
        RpsRevision::create(['rps_id' => $rps->id, 'user_id' => auth()->id(), 'catatan' => 'RPS diajukan untuk review', 'status_sebelumnya' => $old, 'status_baru' => 'diajukan']);
        ActivityLog::log('Submit RPS', "RPS {$rps->kode_rps} diajukan");
        return back()->with('success', 'RPS berhasil diajukan untuk review.');
    }

    public function review(Request $request, Rps $rps)
    {
        $this->ensureCanReviewRps($rps);
        abort_if($rps->status !== 'diajukan', 403);
        $request->validate(['action' => ['required', 'in:approve,revisi'], 'catatan' => ['nullable', 'string']]);

        $old = $rps->status;
        $newStatus = $request->action === 'approve' ? 'disetujui' : 'revisi';
        $rps->status = $newStatus;
        $rps->approved_at = $newStatus === 'disetujui' ? now() : null;
        $rps->approved_by = $newStatus === 'disetujui' ? auth()->id() : null;
        $rps->save();
        RpsRevision::create(['rps_id' => $rps->id, 'user_id' => auth()->id(), 'catatan' => $request->catatan, 'status_sebelumnya' => $old, 'status_baru' => $newStatus]);
        ActivityLog::log('Review RPS', "RPS {$rps->kode_rps} -> {$newStatus}");
        return back()->with('success', 'Status RPS berhasil diperbarui.');
    }

    // AJAX: auto-save draft
    public function autosave(Request $request, Rps $rps)
    {
        abort_if($rps->dosen_id !== auth()->user()->dosen?->id, 403);
        abort_if(!in_array($rps->status, ['draft', 'revisi']), 403);
        $rps->update($request->only(['deskripsi', 'bahan_kajian', 'metode_pembelajaran', 'media_pembelajaran', 'pengalaman_belajar', 'kriteria_penilaian', 'bobot_penilaian', 'referensi_utama', 'referensi_pendukung']));
        return response()->json(['saved' => true, 'time' => now()->format('H:i:s')]);
    }

    // Duplicate RPS
    public function duplicate(Rps $rps)
    {
        $this->ensureCanDuplicateRps($rps);
        $rps->loadMissing(['details', 'cpls', 'cpmks', 'subCpmks', 'mataKuliah']);
        $new = $rps->replicate(['kode_rps', 'nomor_dokumen', 'status', 'submitted_at', 'approved_at', 'approved_by']);
        $new->kode_rps = 'RPS-' . $rps->mataKuliah?->kode_mk . '-' . date('Y') . '-' . random_int(100, 999);
        $new->nomor_dokumen = DocumentNumber::generate($rps->prodi_id);
        $new->status = 'draft';
        $new->submitted_at = null;
        $new->approved_at = null;
        $new->approved_by = null;
        $new->save();

        foreach ($rps->details as $d) {
            $new->details()->create($d->only(['pertemuan_ke', 'kemampuan_akhir', 'materi', 'metode', 'waktu', 'pengalaman_belajar', 'indikator', 'kriteria', 'bobot']));
        }
        $new->cpls()->sync($rps->cpls->pluck('id'));
        $new->cpmks()->sync($rps->cpmks->pluck('id'));
        $new->subCpmks()->sync($rps->subCpmks->pluck('id'));

        ActivityLog::log('Duplikat RPS', "RPS {$rps->kode_rps} diduplikat menjadi {$new->kode_rps}");
        return redirect()->route('rps.edit', $new)->with('success', 'RPS berhasil diduplikat. Silakan edit sesuai kebutuhan.');
    }

    private function validateRpsScope(Request $request, int $prodiId, MataKuliah $mataKuliah): void
    {
        $errors = [];
        $cplIds = collect($request->input('cpl_ids', []))->filter()->unique()->values();
        $cpmkIds = collect($request->input('cpmk_ids', []))->filter()->unique()->values();
        $subCpmkIds = collect($request->input('sub_cpmk_ids', []))->filter()->unique()->values();

        if ($mataKuliah->prodi_id !== $prodiId) {
            $errors['mata_kuliah_id'] = 'Mata kuliah harus berasal dari program studi yang sama.';
        }

        if ($request->filled('kurikulum_id') && !Kurikulum::whereKey($request->kurikulum_id)->where('prodi_id', $prodiId)->exists()) {
            $errors['kurikulum_id'] = 'Kurikulum tidak valid untuk program studi ini.';
        }

        if ($cplIds->isNotEmpty() && Cpl::whereIn('id', $cplIds)->where('prodi_id', $prodiId)->count() !== $cplIds->count()) {
            $errors['cpl_ids'] = 'CPL harus berasal dari program studi yang sama.';
        }

        if ($cpmkIds->isNotEmpty() && Cpmk::whereIn('id', $cpmkIds)->where('mata_kuliah_id', $mataKuliah->id)->count() !== $cpmkIds->count()) {
            $errors['cpmk_ids'] = 'CPMK harus sesuai dengan mata kuliah yang dipilih.';
        }

        if ($subCpmkIds->isNotEmpty() && SubCpmk::whereIn('id', $subCpmkIds)
            ->whereHas('cpmk', fn ($query) => $query->where('mata_kuliah_id', $mataKuliah->id))
            ->count() !== $subCpmkIds->count()) {
            $errors['sub_cpmk_ids'] = 'Sub CPMK harus sesuai dengan CPMK mata kuliah yang dipilih.';
        }

        if (!empty($errors)) {
            throw ValidationException::withMessages($errors);
        }
    }
}

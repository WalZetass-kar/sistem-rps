<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Cpl;
use App\Models\Cpmk;
use App\Models\Kurikulum;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use App\Models\SubCpmk;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CplController extends Controller
{
    // ─── CPL ─────────────────────────────────────────────────────────────────
    public function cplIndex(Request $request)
    {
        $query = Cpl::with(['prodi', 'kurikulum']);
        if (auth()->user()->isAdminProdi()) $query->where('prodi_id', auth()->user()->prodi_id);
        if ($request->filled('prodi_id')) $query->where('prodi_id', $request->prodi_id);
        if ($request->filled('kurikulum_id')) $query->where('kurikulum_id', $request->kurikulum_id);

        $cpls = $query->paginate(20)->withQueryString();
        $cpmkQuery = Cpmk::with(['mataKuliah', 'cpl', 'subCpmk']);
        if (auth()->user()->isAdminProdi()) {
            $cpmkQuery->whereHas('mataKuliah', fn($q) => $q->where('prodi_id', auth()->user()->prodi_id));
        }
        if ($request->filled('mata_kuliah_id')) {
            $cpmkQuery->where('mata_kuliah_id', $request->mata_kuliah_id);
        }

        $cpmks = $cpmkQuery->paginate(20, ['*'], 'cpmk_page')->withQueryString();
        $prodi = ProgramStudi::query()
            ->when(auth()->user()->isAdminProdi(), fn($q) => $q->whereKey(auth()->user()->prodi_id))
            ->get();
        $kurikulum = Kurikulum::query()
            ->where('status', 'aktif')
            ->when(auth()->user()->isAdminProdi(), fn($q) => $q->where('prodi_id', auth()->user()->prodi_id))
            ->get();
        $mataKuliah = MataKuliah::query()
            ->when(auth()->user()->isAdminProdi(), fn($q) => $q->where('prodi_id', auth()->user()->prodi_id))
            ->get();
        return view('cpl.index', compact('cpls', 'cpmks', 'prodi', 'kurikulum', 'mataKuliah'));
    }

    public function cplStore(Request $request)
    {
        $data = $request->validate([
            'kode_cpl'     => ['required', 'string', 'max:20'],
            'deskripsi'    => ['required', 'string'],
            'prodi_id'     => ['required', 'exists:program_studi,id'],
            'kurikulum_id' => ['nullable', 'exists:kurikulum,id'],
        ]);
        $data['prodi_id'] = $this->resolveManagedProdiId((int) $data['prodi_id']);
        $this->ensureCanManageProdi($data['prodi_id']);
        if (!empty($data['kurikulum_id'])) {
            if (!Kurikulum::whereKey($data['kurikulum_id'])->where('prodi_id', $data['prodi_id'])->exists()) {
                throw ValidationException::withMessages([
                    'kurikulum_id' => 'Kurikulum tidak sesuai program studi.',
                ]);
            }
        }
        Cpl::create($data);
        return back()->with('success', 'CPL berhasil ditambahkan.');
    }

    public function cplUpdate(Request $request, Cpl $cpl)
    {
        $this->ensureCanManageProdi($cpl->prodi_id);
        $data = $request->validate([
            'kode_cpl'     => ['required', 'string', 'max:20'],
            'deskripsi'    => ['required', 'string'],
            'kurikulum_id' => ['nullable', 'exists:kurikulum,id'],
        ]);
        if (!empty($data['kurikulum_id'])) {
            if (!Kurikulum::whereKey($data['kurikulum_id'])->where('prodi_id', $cpl->prodi_id)->exists()) {
                throw ValidationException::withMessages([
                    'kurikulum_id' => 'Kurikulum tidak sesuai program studi.',
                ]);
            }
        }
        $cpl->update($data);
        return back()->with('success', 'CPL berhasil diperbarui.');
    }

    public function cplDestroy(Cpl $cpl)
    {
        $this->ensureCanManageProdi($cpl->prodi_id);
        $cpl->delete();
        return back()->with('success', 'CPL berhasil dihapus.');
    }

    // ─── CPMK ────────────────────────────────────────────────────────────────
    public function cpmkIndex(Request $request)
    {
        return $this->cplIndex($request);
    }

    public function cpmkStore(Request $request)
    {
        $data = $request->validate([
            'kode_cpmk'      => ['required', 'string', 'max:20'],
            'deskripsi'      => ['required', 'string'],
            'mata_kuliah_id' => ['required', 'exists:mata_kuliah,id'],
            'cpl_id'         => ['nullable', 'exists:cpl,id'],
        ]);
        $mataKuliah = MataKuliah::findOrFail($data['mata_kuliah_id']);
        $this->ensureCanManageProdi($mataKuliah->prodi_id);
        if (!empty($data['cpl_id'])) {
            if (!Cpl::whereKey($data['cpl_id'])->where('prodi_id', $mataKuliah->prodi_id)->exists()) {
                throw ValidationException::withMessages([
                    'cpl_id' => 'CPL tidak sesuai program studi mata kuliah.',
                ]);
            }
        }
        Cpmk::create($data);
        return back()->with('success', 'CPMK berhasil ditambahkan.');
    }

    public function cpmkDestroy(Cpmk $cpmk)
    {
        $cpmk->loadMissing('mataKuliah');
        $this->ensureCanManageProdi($cpmk->mataKuliah?->prodi_id);
        $cpmk->delete();
        return back()->with('success', 'CPMK berhasil dihapus.');
    }

    // ─── Sub CPMK ────────────────────────────────────────────────────────────
    public function subCpmkStore(Request $request)
    {
        $data = $request->validate([
            'kode_sub_cpmk' => ['required', 'string', 'max:20'],
            'deskripsi'     => ['required', 'string'],
            'cpmk_id'       => ['required', 'exists:cpmk,id'],
        ]);
        $cpmk = Cpmk::with('mataKuliah')->findOrFail($data['cpmk_id']);
        $this->ensureCanManageProdi($cpmk->mataKuliah?->prodi_id);
        SubCpmk::create($data);
        return back()->with('success', 'Sub CPMK berhasil ditambahkan.');
    }

    public function subCpmkDestroy(SubCpmk $subCpmk)
    {
        $subCpmk->loadMissing('cpmk.mataKuliah');
        $this->ensureCanManageProdi($subCpmk->cpmk?->mataKuliah?->prodi_id);
        $subCpmk->delete();
        return back()->with('success', 'Sub CPMK berhasil dihapus.');
    }

    // ─── AJAX: get CPMK by mata_kuliah_id ────────────────────────────────────
    public function getCpmkByMk(Request $request)
    {
        $mataKuliah = MataKuliah::findOrFail($request->mata_kuliah_id);
        $this->ensureCanAccessProdi($mataKuliah->prodi_id);

        $cpmks = Cpmk::where('mata_kuliah_id', $mataKuliah->id)
            ->with('subCpmk')
            ->get(['id', 'kode_cpmk', 'deskripsi']);
        return response()->json($cpmks);
    }

    // ─── AJAX: get CPL by prodi_id ────────────────────────────────────────────
    public function getCplByProdi(Request $request)
    {
        $this->ensureCanAccessProdi((int) $request->prodi_id);
        $cpls = Cpl::where('prodi_id', $request->prodi_id)->get(['id', 'kode_cpl', 'deskripsi']);
        return response()->json($cpls);
    }
}

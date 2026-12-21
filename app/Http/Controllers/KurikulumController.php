<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Kurikulum;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KurikulumController extends Controller
{
    public function index(Request $request)
    {
        $query = Kurikulum::with('prodi');
        if (auth()->user()->isAdminProdi()) $query->where('prodi_id', auth()->user()->prodi_id);
        if ($request->filled('search')) {
            $search = str_replace(['%', '_'], ['\%', '\_'], $request->search);
            $query->where('nama_kurikulum', 'like', "%{$search}%");
        }
        if ($request->filled('prodi_id')) $query->where('prodi_id', $request->prodi_id);

        $kurikulum = $query->latest()->paginate(15)->withQueryString();
        $prodi = ProgramStudi::query()
            ->when(auth()->user()->isAdminProdi(), fn($q) => $q->whereKey(auth()->user()->prodi_id))
            ->get();
        return view('kurikulum.index', compact('kurikulum', 'prodi'));
    }

    public function create()
    {
        $prodi = ProgramStudi::query()
            ->when(auth()->user()->isAdminProdi(), fn($q) => $q->whereKey(auth()->user()->prodi_id))
            ->get();
        return view('kurikulum.create', compact('prodi'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_kurikulum' => ['required', 'string', 'max:30', 'unique:kurikulum,kode_kurikulum'],
            'nama_kurikulum' => ['required', 'string', 'max:255'],
            'tahun'          => ['required', 'integer', 'min:2000', 'max:2100'],
            'prodi_id'       => ['required', 'exists:program_studi,id'],
            'status'         => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);
        $data['prodi_id'] = $this->resolveManagedProdiId((int) $data['prodi_id']);
        $this->ensureCanManageProdi($data['prodi_id']);
        Kurikulum::create($data);
        ActivityLog::log('Tambah Kurikulum', "Kurikulum {$request->nama_kurikulum} ditambahkan");
        return redirect()->route('kurikulum.index')->with('success', 'Kurikulum berhasil ditambahkan.');
    }

    public function edit(Kurikulum $kurikulum)
    {
        $this->ensureCanManageProdi($kurikulum->prodi_id);
        $prodi = ProgramStudi::query()
            ->when(auth()->user()->isAdminProdi(), fn($q) => $q->whereKey(auth()->user()->prodi_id))
            ->get();
        return view('kurikulum.edit', compact('kurikulum', 'prodi'));
    }

    public function update(Request $request, Kurikulum $kurikulum)
    {
        $this->ensureCanManageProdi($kurikulum->prodi_id);
        $data = $request->validate([
            'kode_kurikulum' => ['required', 'string', 'max:30', Rule::unique('kurikulum', 'kode_kurikulum')->ignore($kurikulum->id)],
            'nama_kurikulum' => ['required', 'string', 'max:255'],
            'tahun'          => ['required', 'integer', 'min:2000', 'max:2100'],
            'prodi_id'       => ['required', 'exists:program_studi,id'],
            'status'         => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);
        $data['prodi_id'] = $this->resolveManagedProdiId((int) $data['prodi_id']);
        $this->ensureCanManageProdi($data['prodi_id']);
        $kurikulum->update($data);
        ActivityLog::log('Edit Kurikulum', "Kurikulum {$kurikulum->nama_kurikulum} diperbarui");
        return redirect()->route('kurikulum.index')->with('success', 'Kurikulum berhasil diperbarui.');
    }

    public function destroy(Kurikulum $kurikulum)
    {
        $this->ensureCanManageProdi($kurikulum->prodi_id);
        $nama = $kurikulum->nama_kurikulum;
        $kurikulum->delete();
        ActivityLog::log('Hapus Kurikulum', "Kurikulum {$nama} dihapus");
        return redirect()->route('kurikulum.index')->with('success', 'Kurikulum berhasil dihapus.');
    }
}

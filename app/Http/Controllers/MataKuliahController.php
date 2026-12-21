<?php

namespace App\Http\Controllers;

use App\Http\Requests\MataKuliahRequest;
use App\Models\ActivityLog;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    public function index(Request $request)
    {
        $query = MataKuliah::with('prodi');

        if (auth()->user()->isAdminProdi()) {
            $query->where('prodi_id', auth()->user()->prodi_id);
        }

        if ($request->filled('search')) {
            $search = str_replace(['%', '_'], ['\%', '\_'], $request->search);
            $query->where(fn($q) => $q->where('nama_mk', 'like', "%{$search}%")
                ->orWhere('kode_mk', 'like', "%{$search}%"));
        }
        if ($request->filled('prodi_id')) $query->where('prodi_id', $request->prodi_id);
        if ($request->filled('semester')) $query->where('semester', $request->semester);

        $mataKuliah = $query->paginate(15)->withQueryString();
        $prodi = ProgramStudi::query()
            ->when(auth()->user()->isAdminProdi(), fn($q) => $q->whereKey(auth()->user()->prodi_id))
            ->get();
        return view('mata-kuliah.index', compact('mataKuliah', 'prodi'));
    }

    public function create()
    {
        $prodi = ProgramStudi::query()
            ->when(auth()->user()->isAdminProdi(), fn($q) => $q->whereKey(auth()->user()->prodi_id))
            ->get();
        return view('mata-kuliah.create', compact('prodi'));
    }

    public function store(MataKuliahRequest $request)
    {
        $data = $request->validated();
        $data['prodi_id'] = $this->resolveManagedProdiId((int) $data['prodi_id']);
        $this->ensureCanManageProdi($data['prodi_id']);

        MataKuliah::create($data);
        ActivityLog::log('Tambah MK', "Mata kuliah {$request->nama_mk} ditambahkan");
        return redirect()->route('mata-kuliah.index')->with('success', 'Mata kuliah berhasil ditambahkan.');
    }

    public function edit(MataKuliah $mata_kuliah)
    {
        $this->ensureCanManageProdi($mata_kuliah->prodi_id);
        $prodi = ProgramStudi::query()
            ->when(auth()->user()->isAdminProdi(), fn($q) => $q->whereKey(auth()->user()->prodi_id))
            ->get();
        return view('mata-kuliah.edit', compact('mata_kuliah', 'prodi'));
    }

    public function update(MataKuliahRequest $request, MataKuliah $mata_kuliah)
    {
        $this->ensureCanManageProdi($mata_kuliah->prodi_id);
        $data = $request->validated();
        $data['prodi_id'] = $this->resolveManagedProdiId((int) $data['prodi_id']);
        $this->ensureCanManageProdi($data['prodi_id']);

        $mata_kuliah->update($data);
        ActivityLog::log('Edit MK', "Mata kuliah {$mata_kuliah->nama_mk} diperbarui");
        return redirect()->route('mata-kuliah.index')->with('success', 'Mata kuliah berhasil diperbarui.');
    }

    public function destroy(MataKuliah $mata_kuliah)
    {
        $this->ensureCanManageProdi($mata_kuliah->prodi_id);
        $nama = $mata_kuliah->nama_mk;
        $mata_kuliah->delete();
        ActivityLog::log('Hapus MK', "Mata kuliah {$nama} dihapus");
        return redirect()->route('mata-kuliah.index')->with('success', 'Mata kuliah berhasil dihapus.');
    }
}

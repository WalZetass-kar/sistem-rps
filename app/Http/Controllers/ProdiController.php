<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProdiRequest;
use App\Models\ActivityLog;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;

class ProdiController extends Controller
{
    public function index(Request $request)
    {
        $query = ProgramStudi::withCount(['dosen', 'mahasiswa', 'mataKuliah', 'rps']);
        if ($request->filled('search')) {
            $search = str_replace(['%', '_'], ['\%', '\_'], $request->search);
            $query->where(fn($q) => $q->where('nama_prodi', 'like', "%{$search}%")
                ->orWhere('kode_prodi', 'like', "%{$search}%"));
        }
        $prodi = $query->paginate(15)->withQueryString();
        return view('prodi.index', compact('prodi'));
    }

    public function create()
    {
        return view('prodi.create');
    }

    public function store(ProdiRequest $request)
    {
        ProgramStudi::create($request->validated());
        ActivityLog::log('Tambah Prodi', "Prodi {$request->nama_prodi} ditambahkan");
        return redirect()->route('prodi.index')->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(ProgramStudi $prodi)
    {
        return view('prodi.edit', compact('prodi'));
    }

    public function update(ProdiRequest $request, ProgramStudi $prodi)
    {
        $prodi->update($request->validated());
        ActivityLog::log('Edit Prodi', "Prodi {$prodi->nama_prodi} diperbarui");
        return redirect()->route('prodi.index')->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(ProgramStudi $prodi)
    {
        $nama = $prodi->nama_prodi;
        $prodi->delete();
        ActivityLog::log('Hapus Prodi', "Prodi {$nama} dihapus");
        return redirect()->route('prodi.index')->with('success', 'Program studi berhasil dihapus.');
    }
}

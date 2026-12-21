<?php

namespace App\Http\Controllers;

use App\Http\Requests\MahasiswaRequest;
use App\Models\ActivityLog;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Mahasiswa::with(['user', 'prodi']);

        if (auth()->user()->isAdminProdi()) {
            $query->where('prodi_id', auth()->user()->prodi_id);
        }

        if ($request->filled('search')) {
            $search = str_replace(['%', '_'], ['\%', '\_'], $request->search);
            $query->where(fn($q) => $q->where('nama_mahasiswa', 'like', "%{$search}%")
                ->orWhere('nim', 'like', "%{$search}%"));
        }
        if ($request->filled('prodi_id')) $query->where('prodi_id', $request->prodi_id);
        if ($request->filled('angkatan')) $query->where('angkatan', $request->angkatan);

        $mahasiswa = $query->paginate(15)->withQueryString();
        $prodi = ProgramStudi::query()
            ->when(auth()->user()->isAdminProdi(), fn($q) => $q->whereKey(auth()->user()->prodi_id))
            ->get();
        return view('mahasiswa.index', compact('mahasiswa', 'prodi'));
    }

    public function create()
    {
        $prodi = ProgramStudi::query()
            ->when(auth()->user()->isAdminProdi(), fn($q) => $q->whereKey(auth()->user()->prodi_id))
            ->get();
        return view('mahasiswa.create', compact('prodi'));
    }

    public function store(MahasiswaRequest $request)
    {
        $data = $request->validated();
        $data['prodi_id'] = $this->resolveManagedProdiId((int) $data['prodi_id']);
        $this->ensureCanManageProdi($data['prodi_id']);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name'     => $data['nama_mahasiswa'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
                'role'     => 'mahasiswa',
                'prodi_id' => $data['prodi_id'],
                'status'   => 'aktif',
            ]);
            Mahasiswa::create([
                'user_id'        => $user->id,
                'nim'            => $data['nim'],
                'nama_mahasiswa' => $data['nama_mahasiswa'],
                'prodi_id'       => $data['prodi_id'],
                'angkatan'       => $data['angkatan'],
            ]);
        });

        ActivityLog::log('Tambah Mahasiswa', "Mahasiswa {$data['nama_mahasiswa']} ditambahkan");
        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil ditambahkan.');
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        $this->ensureCanManageProdi($mahasiswa->prodi_id);
        $prodi = ProgramStudi::query()
            ->when(auth()->user()->isAdminProdi(), fn($q) => $q->whereKey(auth()->user()->prodi_id))
            ->get();
        return view('mahasiswa.edit', compact('mahasiswa', 'prodi'));
    }

    public function update(MahasiswaRequest $request, Mahasiswa $mahasiswa)
    {
        $this->ensureCanManageProdi($mahasiswa->prodi_id);
        $data = $request->validated();
        $data['prodi_id'] = $this->resolveManagedProdiId((int) $data['prodi_id']);
        $this->ensureCanManageProdi($data['prodi_id']);

        $mahasiswa->update([
            'nim' => $data['nim'],
            'nama_mahasiswa' => $data['nama_mahasiswa'],
            'prodi_id' => $data['prodi_id'],
            'angkatan' => $data['angkatan'],
        ]);
        $mahasiswa->user->update(['name' => $data['nama_mahasiswa'], 'prodi_id' => $data['prodi_id']]);

        ActivityLog::log('Edit Mahasiswa', "Mahasiswa {$mahasiswa->nama_mahasiswa} diperbarui");
        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $this->ensureCanManageProdi($mahasiswa->prodi_id);
        $nama = $mahasiswa->nama_mahasiswa;
        $mahasiswa->user->delete();
        ActivityLog::log('Hapus Mahasiswa', "Mahasiswa {$nama} dihapus");
        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil dihapus.');
    }
}

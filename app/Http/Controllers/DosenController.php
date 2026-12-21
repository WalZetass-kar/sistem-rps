<?php

namespace App\Http\Controllers;

use App\Http\Requests\DosenRequest;
use App\Models\ActivityLog;
use App\Models\Dosen;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DosenController extends Controller
{
    public function index(Request $request)
    {
        $query = Dosen::with(['user', 'prodi']);

        if (auth()->user()->isAdminProdi()) {
            $query->where('prodi_id', auth()->user()->prodi_id);
        }

        if ($request->filled('search')) {
            $search = str_replace(['%', '_'], ['\%', '\_'], $request->search);
            $query->where(fn($q) => $q->where('nama_dosen', 'like', "%{$search}%")
                ->orWhere('nidn', 'like', "%{$search}%"));
        }
        if ($request->filled('prodi_id')) $query->where('prodi_id', $request->prodi_id);

        $dosen = $query->paginate(15)->withQueryString();
        $prodi = ProgramStudi::query()
            ->when(auth()->user()->isAdminProdi(), fn($q) => $q->whereKey(auth()->user()->prodi_id))
            ->get();
        return view('dosen.index', compact('dosen', 'prodi'));
    }

    public function create()
    {
        $prodi = ProgramStudi::query()
            ->when(auth()->user()->isAdminProdi(), fn($q) => $q->whereKey(auth()->user()->prodi_id))
            ->get();
        return view('dosen.create', compact('prodi'));
    }

    public function store(DosenRequest $request)
    {
        $data = $request->validated();
        $data['prodi_id'] = $this->resolveManagedProdiId((int) $data['prodi_id']);
        $this->ensureCanManageProdi($data['prodi_id']);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name'     => $data['nama_dosen'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
                'role'     => 'dosen',
                'prodi_id' => $data['prodi_id'],
                'status'   => 'aktif',
            ]);
            Dosen::create([
                'user_id'    => $user->id,
                'nidn'       => $data['nidn'],
                'nama_dosen' => $data['nama_dosen'],
                'gelar'      => $data['gelar'] ?? null,
                'prodi_id'   => $data['prodi_id'],
            ]);
        });

        ActivityLog::log('Tambah Dosen', "Dosen {$data['nama_dosen']} ditambahkan");
        return redirect()->route('dosen.index')->with('success', 'Dosen berhasil ditambahkan.');
    }

    public function edit(Dosen $dosen)
    {
        $this->ensureCanManageProdi($dosen->prodi_id);
        $prodi = ProgramStudi::query()
            ->when(auth()->user()->isAdminProdi(), fn($q) => $q->whereKey(auth()->user()->prodi_id))
            ->get();
        return view('dosen.edit', compact('dosen', 'prodi'));
    }

    public function update(DosenRequest $request, Dosen $dosen)
    {
        $this->ensureCanManageProdi($dosen->prodi_id);
        $data = $request->validated();
        $data['prodi_id'] = $this->resolveManagedProdiId((int) $data['prodi_id']);
        $this->ensureCanManageProdi($data['prodi_id']);

        $dosen->update([
            'nidn' => $data['nidn'],
            'nama_dosen' => $data['nama_dosen'],
            'gelar' => $data['gelar'] ?? null,
            'prodi_id' => $data['prodi_id'],
        ]);
        $dosen->user->update([
            'name'     => $data['nama_dosen'],
            'prodi_id' => $data['prodi_id'],
        ]);

        ActivityLog::log('Edit Dosen', "Dosen {$dosen->nama_dosen} diperbarui");
        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function destroy(Dosen $dosen)
    {
        $this->ensureCanManageProdi($dosen->prodi_id);
        $nama = $dosen->nama_dosen;
        $dosen->user->delete(); // cascades to dosen
        ActivityLog::log('Hapus Dosen', "Dosen {$nama} dihapus");
        return redirect()->route('dosen.index')->with('success', 'Dosen berhasil dihapus.');
    }
}

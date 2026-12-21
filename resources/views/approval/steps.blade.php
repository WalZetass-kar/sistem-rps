@extends('layouts.app')
@section('title', 'Konfigurasi Alur Approval')
@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">
    <div class="flex items-center gap-3 mb-8">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-teal-500 to-cyan-600 flex items-center justify-center">
            <i class="bi bi-diagram-3 text-white text-lg"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-white">Konfigurasi Alur Approval</h1>
            <p class="text-sm text-gray-400">Atur alur persetujuan dokumen</p>
        </div>
    </div>

    @if(session('success'))
    <div class="backdrop-blur-xl bg-green-500/10 border border-green-500/20 rounded-2xl p-4 mb-6 flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-green-500/20 flex items-center justify-center shrink-0">
            <i class="bi bi-check-circle text-green-400"></i>
        </div>
        <span class="text-green-300 text-sm">{{ session('success') }}</span>
    </div>
    @endif

    <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-6 mb-6">
        <h3 class="text-white font-semibold mb-4 flex items-center gap-2">
            <i class="bi bi-plus-circle text-teal-400"></i> Tambah Step
        </h3>
        <form action="{{ route('approval.steps.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-400 mb-1.5">Nama Step</label>
                    <input type="text" name="nama_step" required placeholder="Contoh: Review Kaprodi"
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white text-sm placeholder-gray-500 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/30 focus:outline-none transition-all">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-400 mb-1.5">Role</label>
                    <select name="role_required" required
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white text-sm focus:border-teal-500 focus:ring-2 focus:ring-teal-500/30 focus:outline-none transition-all appearance-none cursor-pointer">
                        <option value="" class="bg-gray-900">-- Pilih Role --</option>
                        <option value="admin_prodi" class="bg-gray-900">Admin Prodi</option>
                        <option value="kaprodi" class="bg-gray-900">Kaprodi</option>
                        <option value="wakil_direktur" class="bg-gray-900">Wakil Direktur</option>
                        <option value="super_admin" class="bg-gray-900">Super Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-400 mb-1.5">Urutan</label>
                    <input type="number" name="urutan" required min="1" value="{{ ($steps->max('urutan') ?? 0) + 1 }}"
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white text-sm focus:border-teal-500 focus:ring-2 focus:ring-teal-500/30 focus:outline-none transition-all">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-gradient-to-r from-teal-600 to-cyan-600 hover:from-teal-500 hover:to-cyan-500 text-white font-semibold py-2.5 rounded-xl transition-all duration-300">
                        <i class="bi bi-plus me-1"></i>Tambah
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between">
            <h3 class="text-white font-semibold flex items-center gap-2">
                <i class="bi bi-list-ol text-teal-400"></i> Daftar Step Approval
            </h3>
            <span class="text-xs text-gray-500 flex items-center gap-1">
                <i class="bi bi-info-circle"></i> Urutan menentukan alur approval dari kecil ke besar
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-white/10">
                        <th class="text-left text-gray-400 font-medium px-6 py-4">Urutan</th>
                        <th class="text-left text-gray-400 font-medium px-6 py-4">Nama Step</th>
                        <th class="text-left text-gray-400 font-medium px-6 py-4">Role</th>
                        <th class="text-left text-gray-400 font-medium px-6 py-4">Status</th>
                        <th class="text-right text-gray-400 font-medium px-6 py-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($steps as $step)
                    <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                        <td class="px-6 py-4">
                            <span class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center text-white text-xs font-bold">{{ $step->urutan }}</span>
                        </td>
                        <td class="px-6 py-4 text-white font-medium">{{ $step->nama_step }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-teal-500/20 text-teal-300">{{ ucwords(str_replace('_',' ',$step->role_required)) }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($step->is_active)
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-green-500/20 text-green-300">Aktif</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-red-500/20 text-red-300">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <form action="{{ route('approval.steps.destroy', $step->id) }}" method="POST" onsubmit="return confirm('Hapus step ini?')" class="inline">
                                @csrf @method('DELETE')
                                <button class="w-8 h-8 rounded-lg bg-red-500/20 hover:bg-red-500/30 flex items-center justify-center text-red-400 transition-all ml-auto">
                                    <i class="bi bi-trash text-sm"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-gray-500 py-12">
                        <i class="bi bi-diagram-3 text-4xl mb-3 block"></i>Belum ada step approval.
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

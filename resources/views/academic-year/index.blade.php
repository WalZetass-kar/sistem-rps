@extends('layouts.app')
@section('title', 'Tahun Akademik')
@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex items-center gap-3 mb-8">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-blue-600 flex items-center justify-center">
            <i class="bi bi-calendar3 text-white text-lg"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-white">Manajemen Tahun Akademik</h1>
            <p class="text-sm text-gray-400">Kelola periode tahun akademik</p>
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
            <i class="bi bi-plus-circle text-indigo-400"></i> Tambah Tahun Akademik
        </h3>
        <form action="{{ route('academic-year.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-400 mb-1.5">Tahun Akademik</label>
                    <input type="text" name="nama_tahun" placeholder="2025/2026" required
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white text-sm placeholder-gray-500 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/30 focus:outline-none transition-all">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-400 mb-1.5">Semester</label>
                    <select name="semester" required
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/30 focus:outline-none transition-all appearance-none cursor-pointer">
                        <option value="ganjil">Ganjil</option>
                        <option value="genap">Genap</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-400 mb-1.5">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai"
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/30 focus:outline-none transition-all">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-400 mb-1.5">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai"
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/30 focus:outline-none transition-all">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-500 hover:to-blue-500 text-white font-semibold py-2.5 rounded-xl transition-all duration-300">
                        <i class="bi bi-plus-lg me-1"></i>Tambah
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-white/10">
                        <th class="text-left text-gray-400 font-medium px-6 py-4">Tahun</th>
                        <th class="text-left text-gray-400 font-medium px-6 py-4">Semester</th>
                        <th class="text-left text-gray-400 font-medium px-6 py-4">Status</th>
                        <th class="text-left text-gray-400 font-medium px-6 py-4">Tanggal Mulai</th>
                        <th class="text-left text-gray-400 font-medium px-6 py-4">Tanggal Selesai</th>
                        <th class="text-right text-gray-400 font-medium px-6 py-4">Aksi</th>
                    </tr>
                </thead>
                <tbody data-skeleton>
                    @for($sk=0;$sk<5;$sk++)
                    <tr class="border-b border-white/5 animate-pulse">
                        <td class="px-6 py-4"><div class="h-4 bg-white/10 rounded w-24"></div></td>
                        <td class="px-6 py-4"><div class="h-4 bg-white/10 rounded w-16"></div></td>
                        <td class="px-6 py-4"><div class="h-5 bg-white/10 rounded-full w-14"></div></td>
                        <td class="px-6 py-4"><div class="h-4 bg-white/10 rounded w-20"></div></td>
                        <td class="px-6 py-4"><div class="h-4 bg-white/10 rounded w-20"></div></td>
                        <td class="px-6 py-4"><div class="h-6 bg-white/10 rounded w-16 ml-auto"></div></td>
                    </tr>
                    @endfor
                </tbody>
                <tbody data-real style="display:none">
                    @forelse($years as $y)
                    <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                        <td class="px-6 py-4 text-white font-medium">{{ $y->nama_tahun }}</td>
                        <td class="px-6 py-4 text-gray-300">{{ ucfirst($y->semester) }}</td>
                        <td class="px-6 py-4">
                            @if($y->status_aktif)
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-green-500/20 text-green-300">Aktif</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-white/10 text-gray-400">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-300">{{ $y->tanggal_mulai ? \Carbon\Carbon::parse($y->tanggal_mulai)->format('d/m/Y') : '-' }}</td>
                        <td class="px-6 py-4 text-gray-300">{{ $y->tanggal_selesai ? \Carbon\Carbon::parse($y->tanggal_selesai)->format('d/m/Y') : '-' }}</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-1">
                                @unless($y->status_aktif)
                                <form action="{{ route('academic-year.set-aktif', $y) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin mengaktifkan tahun akademik ini?')">
                                    @csrf @method('PATCH')
                                    <button class="w-8 h-8 rounded-lg bg-green-500/20 hover:bg-green-500/30 flex items-center justify-center text-green-400 transition-all" title="Aktifkan">
                                        <i class="bi bi-check-circle text-sm"></i>
                                    </button>
                                </form>
                                @endunless
                                <form action="{{ route('academic-year.destroy', $y) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus tahun akademik ini?')">
                                    @csrf @method('DELETE')
                                    <button class="w-8 h-8 rounded-lg bg-red-500/20 hover:bg-red-500/30 flex items-center justify-center text-red-400 transition-all" title="Hapus">
                                        <i class="bi bi-trash text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-gray-500 py-12">Tidak ada data tahun akademik</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($years->hasPages())
        <div class="px-6 py-4 border-t border-white/10">
            {{ $years->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

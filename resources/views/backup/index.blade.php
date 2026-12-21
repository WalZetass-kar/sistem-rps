@extends('layouts.app')
@section('title', 'Backup Database')
@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 flex items-center justify-center">
                <i class="bi bi-cloud-arrow-up text-white text-lg"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-white">Backup Database</h1>
                <p class="text-sm text-gray-400">Kelola backup data sistem</p>
            </div>
        </div>
        <form action="{{ route('backup.create') }}" method="POST" onsubmit="return confirm('Buat backup database sekarang?')">
            @csrf
            <button type="submit" class="bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-500 hover:to-emerald-500 text-white font-semibold px-6 py-2.5 rounded-xl shadow-lg shadow-green-500/25 transition-all duration-300 hover:shadow-green-500/40">
                <i class="bi bi-plus-lg me-1"></i>Backup Sekarang
            </button>
        </form>
    </div>

    <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-4 mb-6 flex items-start gap-3">
        <div class="w-8 h-8 rounded-lg bg-blue-500/20 flex items-center justify-center shrink-0 mt-0.5">
            <i class="bi bi-info-circle text-blue-400 text-sm"></i>
        </div>
        <p class="text-sm text-gray-300">Backup disimpan di <code class="text-green-400 bg-white/5 px-1.5 py-0.5 rounded">storage/app/backups/</code>. Download dan simpan di tempat aman secara berkala.</p>
    </div>

    <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-white/10">
                        <th class="text-left text-gray-400 font-medium px-6 py-4">Nama File</th>
                        <th class="text-left text-gray-400 font-medium px-6 py-4">Ukuran</th>
                        <th class="text-left text-gray-400 font-medium px-6 py-4">Tipe</th>
                        <th class="text-left text-gray-400 font-medium px-6 py-4">Dibuat Oleh</th>
                        <th class="text-left text-gray-400 font-medium px-6 py-4">Tanggal</th>
                        <th class="text-right text-gray-400 font-medium px-6 py-4">Aksi</th>
                    </tr>
                </thead>
                <tbody data-skeleton>
                    @for($sk=0;$sk<5;$sk++)
                    <tr class="border-b border-white/5 animate-pulse">
                        <td class="px-6 py-4"><div class="h-4 bg-white/10 rounded w-32"></div></td>
                        <td class="px-6 py-4"><div class="h-4 bg-white/10 rounded w-16"></div></td>
                        <td class="px-6 py-4"><div class="h-5 bg-white/10 rounded-full w-14"></div></td>
                        <td class="px-6 py-4"><div class="h-4 bg-white/10 rounded w-20"></div></td>
                        <td class="px-6 py-4"><div class="h-4 bg-white/10 rounded w-28"></div></td>
                        <td class="px-6 py-4"><div class="h-6 bg-white/10 rounded w-16"></div></td>
                    </tr>
                    @endfor
                </tbody>
                <tbody data-real style="display:none">
                    @forelse($backups as $b)
                    <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <i class="bi bi-file-zip text-yellow-400"></i>
                                <span class="text-white font-medium">{{ $b->nama_file }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-300">{{ $b->ukuran_format }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $b->tipe_backup=='manual' ? 'bg-blue-500/20 text-blue-300' : 'bg-cyan-500/20 text-cyan-300' }}">{{ ucfirst($b->tipe_backup) }}</span>
                        </td>
                        <td class="px-6 py-4 text-gray-300">{{ $b->creator?->name ?? '-' }}</td>
                        <td class="px-6 py-4 text-gray-400">{{ $b->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('backup.download', $b) }}" class="w-8 h-8 rounded-lg bg-green-500/20 hover:bg-green-500/30 flex items-center justify-center text-green-400 transition-all">
                                    <i class="bi bi-download text-sm"></i>
                                </a>
                                <form action="{{ route('backup.destroy', $b) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus backup ini?')">
                                    @csrf @method('DELETE')
                                    <button class="w-8 h-8 rounded-lg bg-red-500/20 hover:bg-red-500/30 flex items-center justify-center text-red-400 transition-all">
                                        <i class="bi bi-trash text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-gray-500 py-12">
                        <i class="bi bi-inbox text-4xl mb-3 block"></i>Belum ada backup
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($backups->hasPages())
        <div class="px-6 py-4 border-t border-white/10">
            {{ $backups->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

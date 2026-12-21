@extends('layouts.app')
@section('title', 'Integrasi SIAKAD')
@section('content')
<div class="px-4 lg:px-6 py-6 max-w-6xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-white tracking-tight flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-indigo-500/15 border border-indigo-500/20 flex items-center justify-center">
                <i class="bi bi-plug text-indigo-400"></i>
            </div>
            Integrasi SIAKAD / API Eksternal
        </h2>
        <p class="text-sm text-slate-400 mt-2 ml-[52px]">Kelola koneksi dan sinkronisasi dengan sistem SIAKAD</p>
    </div>

    <div class="p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm mb-6">
        <h3 class="text-sm font-semibold text-white mb-4 flex items-center gap-2">
            <div class="w-6 h-6 rounded-lg bg-blue-500/15 border border-blue-500/20 flex items-center justify-center">
                <i class="bi bi-plus text-blue-400 text-xs"></i>
            </div>
            Tambah Konfigurasi API
        </h3>
        <form action="{{ route('siakad.settings.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Nama</label>
                    <input type="text" name="nama" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm placeholder-slate-600 focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all" required placeholder="SIAKAD">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Base URL</label>
                    <input type="url" name="base_url" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm placeholder-slate-600 focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all" required placeholder="https://api.siakad.ac.id">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">API Key</label>
                    <input type="text" name="api_key" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm placeholder-slate-600 focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all" placeholder="Optional">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">API Secret</label>
                    <input type="password" name="api_secret" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm placeholder-slate-600 focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all" placeholder="Optional">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-blue-500 text-white text-sm font-semibold hover:bg-blue-600 transition-all shadow-lg shadow-blue-500/20">
                        <i class="bi bi-plus-lg"></i> Simpan
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm mb-6">
        <h3 class="text-sm font-semibold text-white mb-4 flex items-center gap-2">
            <div class="w-6 h-6 rounded-lg bg-emerald-500/15 border border-emerald-500/20 flex items-center justify-center">
                <i class="bi bi-gear text-emerald-400 text-xs"></i>
            </div>
            API Terkonfigurasi
        </h3>
        @forelse($settings as $setting)
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-xl bg-white/[.02] border border-white/[.04] mb-3 last:mb-0 hover:bg-white/[.04] transition-colors">
            <div class="min-w-0">
                <strong class="text-white text-sm">{{ $setting->nama }}</strong>
                <p class="text-xs text-slate-500 font-mono mt-0.5">{{ $setting->base_url }}</p>
                @if($setting->last_sync_at)
                <span class="inline-flex items-center gap-1 text-xs text-emerald-400 mt-1">
                    <i class="bi bi-check-circle"></i> Sync terakhir: {{ $setting->last_sync_at->diffForHumans() }}
                </span>
                @endif
            </div>
            <div class="flex items-center gap-2 flex-wrap flex-shrink-0">
                @foreach(['dosen','mahasiswa','mata_kuliah','prodi'] as $ep)
                <form action="{{ route('siakad.sync', $setting) }}" method="POST" class="inline">
                    @csrf
                    <input type="hidden" name="endpoint" value="{{ $ep }}">
                    <button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-white/[.05] border border-white/[.08] text-slate-300 text-xs font-medium hover:bg-blue-500/15 hover:border-blue-500/25 hover:text-blue-400 transition-all">
                        <i class="bi bi-arrow-repeat"></i> {{ ucfirst(str_replace('_',' ',$ep)) }}
                    </button>
                </form>
                @endforeach
                <form action="{{ route('siakad.settings.destroy', $setting) }}" method="POST" class="inline" onsubmit="return confirm('Hapus konfigurasi ini?')">
                    @csrf @method('DELETE')
                    <button class="w-8 h-8 rounded-lg bg-red-500/10 border border-red-500/20 text-red-400 hover:bg-red-500/20 flex items-center justify-center transition-colors">
                        <i class="bi bi-trash text-xs"></i>
                    </button>
                </form>
            </div>
        </div>
        @empty
        <p class="text-slate-500 text-sm text-center py-8">Belum ada konfigurasi API</p>
        @endforelse
    </div>

    <div class="rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-white/[.04]">
            <h3 class="text-sm font-semibold text-white flex items-center gap-2">
                <div class="w-6 h-6 rounded-lg bg-amber-500/15 border border-amber-500/20 flex items-center justify-center">
                    <i class="bi bi-journal-text text-amber-400 text-xs"></i>
                </div>
                Log API Terbaru
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-white/[.06]">
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Endpoint</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Method</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Status</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">User</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[.04]">
                    @forelse($logs as $log)
                    <tr class="hover:bg-white/[.03] transition-colors">
                        <td class="px-5 py-3.5"><code class="text-xs px-2 py-0.5 rounded-md bg-white/[.05] text-slate-400 font-mono">{{ $log->endpoint }}</code></td>
                        <td class="px-5 py-3.5"><span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-cyan-500/15 text-cyan-400 border border-cyan-500/20">{{ $log->method }}</span></td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold {{ $log->status_code >= 200 && $log->status_code < 300 ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/20' : 'bg-red-500/15 text-red-400 border border-red-500/20' }}">
                                {{ $log->status_code }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-slate-300">{{ $log->user->name ?? '-' }}</td>
                        <td class="px-5 py-3.5 text-slate-500 text-xs">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-12">
                        <div class="flex flex-col items-center">
                            <div class="w-12 h-12 rounded-xl bg-white/[.04] border border-white/[.06] flex items-center justify-center mb-3">
                                <i class="bi bi-journal-x text-xl text-slate-600"></i>
                            </div>
                            <p class="text-slate-500 text-sm font-medium">Belum ada log</p>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

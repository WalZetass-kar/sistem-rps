@extends('layouts.app')
@section('title', 'Arsip RPS')
@section('content')
<style>
    .rps-glass { background: rgba(255,255,255,0.03); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.06); border-radius: 16px; }
    .rps-glass-header { background: rgba(255,255,255,0.05); border-bottom: 1px solid rgba(255,255,255,0.06); border-radius: 16px 16px 0 0; padding: 20px 24px; }
    .rps-glass-body { padding: 0; }
    .rps-table thead th { background: rgba(255,255,255,0.04); color: rgba(255,255,255,0.6); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.08em; font-weight: 600; padding: 12px 16px; border-bottom: 1px solid rgba(255,255,255,0.06); }
    .rps-table tbody td { padding: 14px 16px; border-bottom: 1px solid rgba(255,255,255,0.04); color: rgba(255,255,255,0.85); font-size: 0.82rem; transition: all 0.2s; }
    .rps-table tbody tr { transition: all 0.2s; }
    .rps-table tbody tr:hover { background: rgba(99,102,241,0.06); }
    .rps-table tbody tr:hover td { color: #fff; }
    .rps-badge { padding: 4px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: 600; letter-spacing: 0.02em; display: inline-flex; align-items: center; gap: 5px; }
    .rps-badge-draft { background: rgba(148,163,184,0.15); color: #94a3b8; border: 1px solid rgba(148,163,184,0.2); }
    .rps-badge-diajukan { background: rgba(250,204,21,0.12); color: #facc15; border: 1px solid rgba(250,204,21,0.2); }
    .rps-badge-revisi { background: rgba(248,113,113,0.12); color: #f87171; border: 1px solid rgba(248,113,113,0.2); }
    .rps-badge-disetujui { background: rgba(74,222,128,0.12); color: #4ade80; border: 1px solid rgba(74,222,128,0.2); }
    .rps-action-btn { height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.78rem; font-weight: 600; transition: all 0.2s; border: 1px solid rgba(255,255,255,0.08); background: rgba(255,255,255,0.04); color: rgba(255,255,255,0.7); text-decoration: none; padding: 0 12px; gap: 6px; }
    .rps-action-btn:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,0.3); }
    .rps-action-btn.restore { border-color: rgba(34,197,94,0.3); color: #4ade80; }
    .rps-action-btn.restore:hover { background: rgba(34,197,94,0.12); box-shadow: 0 4px 12px rgba(34,197,94,0.2); }
    .rps-action-btn.ghost { border-color: rgba(255,255,255,0.1); color: rgba(255,255,255,0.5); }
    .rps-action-btn.ghost:hover { background: rgba(255,255,255,0.06); color: #fff; }
    .rps-empty { padding: 60px 20px; text-align: center; color: rgba(255,255,255,0.3); }
    .rps-empty i { font-size: 2.5rem; margin-bottom: 12px; display: block; }
    .rps-footer { background: rgba(255,255,255,0.02); border-top: 1px solid rgba(255,255,255,0.06); border-radius: 0 0 16px 16px; padding: 12px 16px; }
    .rps-info-banner { background: rgba(59,130,246,0.08); border: 1px solid rgba(59,130,246,0.15); border-radius: 12px; padding: 14px 18px; display: flex; align-items: center; gap: 10px; }
</style>

<div class="mb-6 flex items-center justify-between flex-wrap gap-4">
    <div>
        <h1 class="text-xl font-bold text-white flex items-center gap-2">
            <i class="bi bi-archive text-indigo-400"></i> Arsip RPS
        </h1>
        <p class="text-sm text-white/40 mt-1">RPS yang diarsipkan dari daftar aktif</p>
    </div>
    <a href="{{ route('rps.index') }}" class="rps-action-btn ghost">
        <i class="bi bi-arrow-left"></i> RPS Aktif
    </a>
</div>

<div class="rps-info-banner mb-6" x-data="{ show: false }" x-init="setTimeout(()=>show=true, 200)" x-show="show" x-transition>
    <i class="bi bi-info-circle text-blue-400 text-lg"></i>
    <p class="text-sm text-blue-300/80">RPS yang diarsipkan tidak tampil di daftar aktif. Anda dapat memulihkannya kapan saja.</p>
</div>

<div class="rps-glass" x-data="{ loaded: false }" x-init="setTimeout(()=>loaded=true, 300)">
    <div class="rps-glass-body">
        <div class="overflow-x-auto">
            <table class="w-full rps-table">
                <thead>
                    <tr>
                        <th class="text-left">Kode RPS</th>
                        <th class="text-left">Mata Kuliah</th>
                        <th class="text-left">Dosen</th>
                        <th class="text-center">Status</th>
                        <th class="text-left">Diarsipkan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rps as $r)
                    <tr class="group">
                        <td>
                            <span class="font-semibold text-white/90 text-sm">{{ $r->kode_rps }}</span>
                        </td>
                        <td>
                            <div class="font-semibold text-white/90 text-sm">{{ $r->mataKuliah?->nama_mk }}</div>
                        </td>
                        <td class="text-white/70 text-sm">{{ $r->dosen?->nama_dosen }}</td>
                        <td class="text-center">
                            <span class="rps-badge rps-badge-{{ $r->status }}">
                                <i class="bi bi-{{ $r->status=='disetujui'?'check-circle-fill':($r->status=='diajukan'?'clock-fill':($r->status=='revisi'?'exclamation-triangle-fill':'circle-fill')) }}"></i>
                                {{ ucfirst($r->status) }}
                            </span>
                        </td>
                        <td class="text-white/40 text-sm">{{ $r->archived_at?->format('d/m/Y H:i') }}</td>
                        <td class="text-center">
                            <form action="{{ route('rps.restore', $r) }}" method="POST" class="inline-flex" onsubmit="return confirm('Yakin ingin restore RPS ini dari arsip?')">
                                @csrf
                                <button class="rps-action-btn restore" title="Pulihkan">
                                    <i class="bi bi-arrow-counterclockwise"></i> Pulihkan
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="rps-empty">
                                <i class="bi bi-archive"></i>
                                <p class="text-sm">Tidak ada RPS diarsipkan</p>
                                <p class="text-xs text-white/20">Arsip akan muncul di sini ketika RPS diarsipkan</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($rps->hasPages())
    <div class="rps-footer">
        <div class="flex items-center justify-between">
            <span class="text-xs text-white/30">Menampilkan {{ $rps->firstItem() }}-{{ $rps->lastItem() }} dari {{ $rps->total() }} data</span>
            <div class="flex gap-1">
                {{ $rps->links() }}
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

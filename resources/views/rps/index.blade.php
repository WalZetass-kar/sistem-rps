@extends('layouts.app')
@section('title', 'Daftar RPS')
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
    .rps-action-btn { width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.8rem; transition: all 0.2s; border: 1px solid rgba(255,255,255,0.08); background: rgba(255,255,255,0.04); color: rgba(255,255,255,0.7); text-decoration: none; }
    .rps-action-btn:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,0.3); }
    .rps-action-btn.view { border-color: rgba(99,102,241,0.3); color: #818cf8; }
    .rps-action-btn.view:hover { background: rgba(99,102,241,0.15); box-shadow: 0 4px 12px rgba(99,102,241,0.2); }
    .rps-action-btn.edit { border-color: rgba(250,204,21,0.3); color: #facc15; }
    .rps-action-btn.edit:hover { background: rgba(250,204,21,0.12); box-shadow: 0 4px 12px rgba(250,204,21,0.2); }
    .rps-action-btn.pdf { border-color: rgba(248,113,113,0.3); color: #f87171; }
    .rps-action-btn.pdf:hover { background: rgba(248,113,113,0.12); box-shadow: 0 4px 12px rgba(248,113,113,0.2); }
    .rps-search-input { background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); color: #fff; border-radius: 10px; padding: 10px 14px; font-size: 0.82rem; transition: all 0.2s; }
    .rps-search-input:focus { background: rgba(255,255,255,0.06); border-color: rgba(99,102,241,0.4); box-shadow: 0 0 0 3px rgba(99,102,241,0.1); outline: none; color: #fff; }
    .rps-search-input::placeholder { color: rgba(255,255,255,0.3); }
    .rps-select { background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); color: #fff; border-radius: 10px; padding: 10px 14px; font-size: 0.82rem; transition: all 0.2s; }
    .rps-select:focus { background: rgba(255,255,255,0.06); border-color: rgba(99,102,241,0.4); box-shadow: 0 0 0 3px rgba(99,102,241,0.1); outline: none; color: #fff; }
    .rps-btn-primary { background: linear-gradient(135deg, #6366f1, #4f46e5); border: none; color: #fff; border-radius: 10px; padding: 10px 20px; font-size: 0.82rem; font-weight: 600; transition: all 0.2s; cursor: pointer; }
    .rps-btn-primary:hover { transform: translateY(-1px); box-shadow: 0 4px 16px rgba(99,102,241,0.4); }
    .rps-btn-ghost { background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); color: rgba(255,255,255,0.6); border-radius: 10px; padding: 10px 20px; font-size: 0.82rem; font-weight: 500; transition: all 0.2s; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
    .rps-btn-ghost:hover { background: rgba(255,255,255,0.08); color: #fff; transform: translateY(-1px); }
    .rps-btn-success { background: rgba(34,197,94,0.15); border: 1px solid rgba(34,197,94,0.25); color: #4ade80; border-radius: 10px; padding: 10px 20px; font-size: 0.82rem; font-weight: 600; transition: all 0.2s; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
    .rps-btn-success:hover { background: rgba(34,197,94,0.25); transform: translateY(-1px); box-shadow: 0 4px 16px rgba(34,197,94,0.2); }
    .rps-empty { padding: 60px 20px; text-align: center; color: rgba(255,255,255,0.3); }
    .rps-empty i { font-size: 2.5rem; margin-bottom: 12px; display: block; }
    .rps-skeleton { background: rgba(255,255,255,0.04); border-radius: 6px; animation: rps-pulse 2s ease-in-out infinite; }
    @keyframes rps-pulse { 0%,100%{opacity:0.4} 50%{opacity:0.8} }
    .rps-footer { background: rgba(255,255,255,0.02); border-top: 1px solid rgba(255,255,255,0.06); border-radius: 0 0 16px 16px; padding: 12px 16px; }
</style>

<div class="mb-6 flex items-center justify-between flex-wrap gap-4">
    <div>
        <h1 class="text-xl font-bold text-white flex items-center gap-2">
            <i class="bi bi-file-earmark-text text-indigo-400"></i> Daftar RPS
        </h1>
        <p class="text-sm text-white/40 mt-1">Kelola Rencana Pembelajaran Semester</p>
    </div>
    @if(auth()->user()->isDosen())
    <a href="{{ route('rps.create') }}" class="rps-btn-primary flex items-center gap-2">
        <i class="bi bi-plus-lg"></i> Buat RPS
    </a>
    @endif
</div>

<div class="rps-glass mb-6" x-data="{ show: false }" x-init="setTimeout(()=>show=true, 200)">
    <div class="rps-glass-header" x-show="show" x-transition>
        <div class="flex items-center gap-2 mb-3">
            <i class="bi bi-funnel text-indigo-400 text-sm"></i>
            <span class="text-xs font-semibold text-white/50 uppercase tracking-wider">Filter & Pencarian</span>
        </div>
        <form action="{{ route('rps.index') }}" method="GET" class="flex flex-wrap gap-3 items-center">
            <div class="flex-1 min-w-[200px]">
                <div class="relative">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-white/30 text-sm"></i>
                    <input type="text" name="search" class="rps-search-input w-full pl-10" placeholder="Cari mata kuliah, kode, atau dosen..." value="{{ request('search') }}">
                </div>
            </div>
            @if(!auth()->user()->isDosen())
            <div class="min-w-[140px]">
                <select name="status" class="rps-select w-full">
                    <option value="">Semua Status</option>
                    @foreach(['draft','diajukan','revisi','disetujui'] as $s)
                    <option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            @if(auth()->user()->isSuperAdmin())
            <div class="min-w-[140px]">
                <select name="prodi_id" class="rps-select w-full">
                    <option value="">Semua Prodi</option>
                    @foreach($prodi as $p)
                    <option value="{{ $p->id }}" {{ request('prodi_id')==$p->id?'selected':'' }}>{{ $p->nama_prodi }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="min-w-[140px]">
                <input type="text" name="tahun_akademik" class="rps-search-input w-full" placeholder="Tahun Akademik" value="{{ request('tahun_akademik') }}">
            </div>
            <button type="submit" class="rps-btn-primary flex items-center gap-2">
                <i class="bi bi-search"></i> Cari
            </button>
            <a href="{{ route('rps.index') }}" class="rps-btn-ghost">
                <i class="bi bi-arrow-counterclockwise"></i> Reset
            </a>
            @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdminProdi())
            <a href="{{ route('export.rps.excel') }}{{ request()->getQueryString() ? '?'.request()->getQueryString() : '' }}" class="rps-btn-success">
                <i class="bi bi-file-earmark-excel"></i> Export Excel
            </a>
            @endif
        </form>
    </div>
</div>

<div class="rps-glass" x-data="{ loaded: false }" x-init="setTimeout(()=>loaded=true, 300)">
    <div class="rps-glass-body">
        <div class="overflow-x-auto">
            <table class="w-full rps-table">
                <thead>
                    <tr>
                        <th class="text-left">Kode RPS</th>
                        <th class="text-left">Mata Kuliah</th>
                        @if(!auth()->user()->isDosen())<th class="text-left">Dosen</th>@endif
                        @if(auth()->user()->isSuperAdmin())<th class="text-left">Prodi</th>@endif
                        <th class="text-left">Tahun Akademik</th>
                        <th class="text-center">Sem</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody x-show="!loaded">
                    @for($sk=0;$sk<6;$sk++)
                    <tr>
                        <td><div class="rps-skeleton h-4 w-16"></div></td>
                        <td><div class="rps-skeleton h-4 w-32 mb-1"></div><div class="rps-skeleton h-3 w-20"></div></td>
                        @if(!auth()->user()->isDosen())<td><div class="rps-skeleton h-4 w-24"></div></td>@endif
                        @if(auth()->user()->isSuperAdmin())<td><div class="rps-skeleton h-4 w-24"></div></td>@endif
                        <td><div class="rps-skeleton h-4 w-16"></div></td>
                        <td class="text-center"><div class="rps-skeleton h-4 w-6 mx-auto"></div></td>
                        <td class="text-center"><div class="rps-skeleton h-6 w-16 mx-auto rounded-full"></div></td>
                        <td class="text-center"><div class="rps-skeleton h-8 w-8 mx-auto rounded-lg"></div></td>
                    </tr>
                    @endfor
                </tbody>
                <tbody x-show="loaded" x-transition>
                    @forelse($rps as $r)
                    <tr class="group">
                        <td>
                            <span class="font-semibold text-white/90 text-sm">{{ $r->kode_rps }}</span>
                        </td>
                        <td>
                            <div class="font-semibold text-white/90 text-sm">{{ $r->mataKuliah?->nama_mk }}</div>
                            <div class="text-white/30 text-xs mt-0.5">{{ $r->mataKuliah?->kode_mk }} &middot; {{ $r->mataKuliah?->sks }} SKS</div>
                        </td>
                        @if(!auth()->user()->isDosen())<td class="text-white/70 text-sm">{{ $r->dosen?->nama_dosen }}</td>@endif
                        @if(auth()->user()->isSuperAdmin())<td class="text-white/70 text-sm">{{ $r->prodi?->nama_prodi }}</td>@endif
                        <td class="text-white/70 text-sm">{{ $r->tahun_akademik }}</td>
                        <td class="text-center text-white/70 text-sm">{{ $r->semester }}</td>
                        <td class="text-center">
                            <span class="rps-badge rps-badge-{{ $r->status }}">
                                <i class="bi bi-{{ $r->status=='disetujui'?'check-circle-fill':($r->status=='diajukan'?'clock-fill':($r->status=='revisi'?'exclamation-triangle-fill':'circle-fill')) }}"></i>
                                {{ ucfirst($r->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="{{ route('rps.show', $r) }}" class="rps-action-btn view" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if(auth()->user()->isDosen() && in_array($r->status, ['draft','revisi']))
                                <a href="{{ route('rps.edit', $r) }}" class="rps-action-btn edit" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endif
                                <a href="{{ route('export.rps.pdf', $r) }}" class="rps-action-btn pdf" title="PDF">
                                    <i class="bi bi-file-pdf"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="rps-empty">
                                <i class="bi bi-inbox"></i>
                                <p class="text-sm">Tidak ada data RPS</p>
                                <p class="text-xs text-white/20">Coba ubah filter pencarian atau buat RPS baru</p>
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

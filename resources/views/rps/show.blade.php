@extends('layouts.app')
@section('title', 'Detail RPS')
@push('styles')
<style>
    .rps-glass { background: rgba(255,255,255,0.03); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.06); border-radius: 16px; }
    .rps-glass-header { background: rgba(255,255,255,0.05); border-bottom: 1px solid rgba(255,255,255,0.06); border-radius: 16px 16px 0 0; padding: 20px 24px; }
    .rps-glass-body { padding: 24px; }
    .rps-info-item { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); border-radius: 12px; padding: 14px 16px; transition: all 0.2s; }
    .rps-info-item:hover { background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.08); }
    .rps-info-label { font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.06em; color: rgba(255,255,255,0.35); font-weight: 600; margin-bottom: 4px; }
    .rps-info-value { font-size: 0.85rem; color: rgba(255,255,255,0.9); font-weight: 600; }
    .rps-badge { padding: 4px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: 600; letter-spacing: 0.02em; display: inline-flex; align-items: center; gap: 5px; }
    .rps-badge-draft { background: rgba(148,163,184,0.15); color: #94a3b8; border: 1px solid rgba(148,163,184,0.2); }
    .rps-badge-diajukan { background: rgba(250,204,21,0.12); color: #facc15; border: 1px solid rgba(250,204,21,0.2); }
    .rps-badge-revisi { background: rgba(248,113,113,0.12); color: #f87171; border: 1px solid rgba(248,113,113,0.2); }
    .rps-badge-disetujui { background: rgba(74,222,128,0.12); color: #4ade80; border: 1px solid rgba(74,222,128,0.2); }
    .rps-action-btn { height: 36px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: 600; transition: all 0.2s; border: 1px solid rgba(255,255,255,0.08); background: rgba(255,255,255,0.04); color: rgba(255,255,255,0.7); text-decoration: none; padding: 0 16px; gap: 6px; }
    .rps-action-btn:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,0.3); }
    .rps-action-btn.edit { border-color: rgba(250,204,21,0.3); color: #facc15; }
    .rps-action-btn.edit:hover { background: rgba(250,204,21,0.12); }
    .rps-action-btn.submit { border-color: rgba(99,102,241,0.4); color: #818cf8; background: rgba(99,102,241,0.1); }
    .rps-action-btn.submit:hover { background: rgba(99,102,241,0.2); box-shadow: 0 4px 16px rgba(99,102,241,0.2); }
    .rps-action-btn.review { border-color: rgba(74,222,128,0.4); color: #4ade80; background: rgba(34,197,94,0.1); }
    .rps-action-btn.review:hover { background: rgba(34,197,94,0.2); }
    .rps-action-btn.pdf { border-color: rgba(248,113,113,0.3); color: #f87171; }
    .rps-action-btn.pdf:hover { background: rgba(248,113,113,0.12); }
    .rps-action-btn.word { border-color: rgba(59,130,246,0.3); color: #60a5fa; }
    .rps-action-btn.word:hover { background: rgba(59,130,246,0.12); }
    .rps-action-btn.ghost { border-color: rgba(255,255,255,0.1); color: rgba(255,255,255,0.5); }
    .rps-action-btn.ghost:hover { background: rgba(255,255,255,0.06); color: #fff; }
    .rps-table-detail thead th { background: rgba(99,102,241,0.08); color: rgba(255,255,255,0.6); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.06em; font-weight: 600; padding: 10px 12px; border-bottom: 1px solid rgba(255,255,255,0.06); }
    .rps-table-detail tbody td { padding: 10px 12px; border-bottom: 1px solid rgba(255,255,255,0.04); color: rgba(255,255,255,0.75); font-size: 0.78rem; }
    .rps-table-detail tbody tr:hover { background: rgba(99,102,241,0.04); }
    .rps-history-item { padding: 10px 16px; border-bottom: 1px solid rgba(255,255,255,0.04); transition: all 0.2s; }
    .rps-history-item:hover { background: rgba(255,255,255,0.02); }
    .rps-history-item:last-child { border-bottom: none; }
    .rps-comment-item { padding: 16px 20px; border-bottom: 1px solid rgba(255,255,255,0.04); transition: all 0.2s; }
    .rps-comment-item:hover { background: rgba(255,255,255,0.02); }
    .rps-comment-item.resolved { background: rgba(34,197,94,0.04); }
    .rps-search-input { background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); color: #fff; border-radius: 10px; padding: 10px 14px; font-size: 0.82rem; transition: all 0.2s; }
    .rps-search-input:focus { background: rgba(255,255,255,0.06); border-color: rgba(99,102,241,0.4); box-shadow: 0 0 0 3px rgba(99,102,241,0.1); outline: none; color: #fff; }
    .rps-search-input::placeholder { color: rgba(255,255,255,0.3); }
    .rps-select { background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); color: #fff; border-radius: 10px; padding: 10px 14px; font-size: 0.82rem; transition: all 0.2s; }
    .rps-select:focus { background: rgba(255,255,255,0.06); border-color: rgba(99,102,241,0.4); box-shadow: 0 0 0 3px rgba(99,102,241,0.1); outline: none; color: #fff; }
    .rps-btn-primary { background: linear-gradient(135deg, #6366f1, #4f46e5); border: none; color: #fff; border-radius: 10px; padding: 10px 20px; font-size: 0.82rem; font-weight: 600; transition: all 0.2s; cursor: pointer; }
    .rps-btn-primary:hover { transform: translateY(-1px); box-shadow: 0 4px 16px rgba(99,102,241,0.4); }
    .rps-skeleton { background: rgba(255,255,255,0.04); border-radius: 6px; animation: rps-pulse 2s ease-in-out infinite; }
    @keyframes rps-pulse { 0%,100%{opacity:0.4} 50%{opacity:0.8} }
    #rps-skeleton { }
    #rps-content { display: none; }
</style>
@endpush
@section('content')

<div id="rps-skeleton">
    <div class="mb-6 flex items-center justify-between flex-wrap gap-4">
        <div>
            <div class="rps-skeleton h-6 w-48 mb-2"></div>
            <div class="rps-skeleton h-4 w-64"></div>
        </div>
        <div class="flex gap-2">
            <div class="rps-skeleton h-9 w-20 rounded-lg"></div>
            <div class="rps-skeleton h-9 w-20 rounded-lg"></div>
            <div class="rps-skeleton h-9 w-20 rounded-lg"></div>
        </div>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 rps-glass"><div class="rps-glass-body">
            @for($i=0;$i<5;$i++)
            <div class="rps-skeleton h-4 mb-3" style="width:{{ [90,75,85,70,60][$i] }}%"></div>
            @endfor
        </div></div>
        <div class="rps-glass"><div class="rps-glass-body">
            @for($i=0;$i<4;$i++)
            <div class="rps-skeleton h-4 mb-3" style="width:{{ [80,65,70,55][$i] }}%"></div>
            @endfor
        </div></div>
    </div>
</div>

<div id="rps-content" x-data="{ activeTab: 'info' }">
    <div class="mb-6 flex items-center justify-between flex-wrap gap-4">
        <div>
            <h1 class="text-xl font-bold text-white flex items-center gap-2">
                <i class="bi bi-file-earmark-text text-indigo-400"></i> {{ $rps->kode_rps }}
            </h1>
            <p class="text-sm text-white/40 mt-1">{{ $rps->mataKuliah?->nama_mk }} &middot; {{ $rps->tahun_akademik }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            @if(auth()->user()->isDosen() && in_array($rps->status, ['draft','revisi']))
            <a href="{{ route('rps.edit', $rps) }}" class="rps-action-btn edit"><i class="bi bi-pencil"></i> Edit</a>
            @endif
            @if(auth()->user()->isDosen() && in_array($rps->status, ['draft','revisi']))
            <form action="{{ route('rps.submit', $rps) }}" method="POST" class="inline-flex">
                @csrf
                <button type="submit" class="rps-action-btn submit" onclick="return confirm('Ajukan RPS ini untuk review?')">
                    <i class="bi bi-send"></i> Ajukan
                </button>
            </form>
            @endif
            @if(in_array(auth()->user()->role, ['super_admin','admin_prodi']) && $rps->status === 'diajukan')
            <button class="rps-action-btn review" data-bs-toggle="modal" data-bs-target="#reviewModal">
                <i class="bi bi-check-circle"></i> Review
            </button>
            @endif
            <a href="{{ route('export.rps.pdf', $rps) }}" class="rps-action-btn pdf"><i class="bi bi-file-pdf"></i> PDF</a>
            <a href="{{ route('export.rps.word', $rps) }}" class="rps-action-btn word"><i class="bi bi-file-word"></i> Word</a>
            @if(!auth()->user()->isMahasiswa())
            <form action="{{ route('rps.duplicate', $rps) }}" method="POST" class="inline-flex">
                @csrf
                <button type="submit" class="rps-action-btn ghost" onclick="return confirm('Duplikat RPS ini?')"><i class="bi bi-copy"></i> Duplikat</button>
            </form>
            @endif
            @if(in_array(auth()->user()->role, ['super_admin','admin_prodi']) && $rps->status === 'disetujui' && !$rps->is_archived)
            <form action="{{ route('rps.archive.do', $rps) }}" method="POST" class="inline-flex">
                @csrf
                <button type="submit" class="rps-action-btn ghost" onclick="return confirm('Arsipkan RPS ini?')"><i class="bi bi-archive"></i> Arsipkan</button>
            </form>
            @endif
            <a href="{{ route('rps.index') }}" class="rps-action-btn ghost"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
    </div>

    <div class="rps-glass mb-4" x-data="{ show: false }" x-init="setTimeout(()=>show=true, 300)" x-show="show" x-transition>
        <div class="rps-glass-body">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                <div class="rps-info-item">
                    <div class="rps-info-label">Status</div>
                    <div class="rps-info-value">
                        <span class="rps-badge rps-badge-{{ $rps->status }}">
                            <i class="bi bi-{{ $rps->status=='disetujui'?'check-circle-fill':($rps->status=='diajukan'?'clock-fill':($rps->status=='revisi'?'exclamation-triangle-fill':'circle-fill')) }}"></i>
                            {{ ucfirst($rps->status) }}
                        </span>
                    </div>
                </div>
                <div class="rps-info-item">
                    <div class="rps-info-label">Program Studi</div>
                    <div class="rps-info-value">{{ $rps->prodi?->nama_prodi }}</div>
                </div>
                <div class="rps-info-item">
                    <div class="rps-info-label">Dosen</div>
                    <div class="rps-info-value">{{ $rps->dosen?->nama_lengkap }}</div>
                </div>
                <div class="rps-info-item">
                    <div class="rps-info-label">SKS</div>
                    <div class="rps-info-value">{{ $rps->mataKuliah?->sks }} SKS</div>
                </div>
                <div class="rps-info-item">
                    <div class="rps-info-label">Tahun Akademik</div>
                    <div class="rps-info-value">{{ $rps->tahun_akademik }}</div>
                </div>
                <div class="rps-info-item">
                    <div class="rps-info-label">Semester</div>
                    <div class="rps-info-value">{{ $rps->semester }}</div>
                </div>
                @if($rps->submitted_at)
                <div class="rps-info-item">
                    <div class="rps-info-label">Diajukan</div>
                    <div class="rps-info-value">{{ $rps->submitted_at->format('d/m/Y') }}</div>
                </div>
                @endif
                @if($rps->approved_at)
                <div class="rps-info-item">
                    <div class="rps-info-label">Disetujui</div>
                    <div class="rps-info-value">{{ $rps->approved_at->format('d/m/Y') }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>

    @if($rps->deskripsi)
    <div class="rps-glass mb-4" x-data="{ show: false }" x-init="setTimeout(()=>show=true, 400)" x-show="show" x-transition>
        <div class="rps-glass-header flex items-center gap-2">
            <i class="bi bi-info-circle text-indigo-400 text-sm"></i>
            <span class="text-xs font-semibold text-white/60 uppercase tracking-wider">Deskripsi Mata Kuliah</span>
        </div>
        <div class="rps-glass-body">
            <p class="text-sm text-white/70 leading-relaxed">{{ $rps->deskripsi }}</p>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-4">
        @if($rps->cpls->isNotEmpty())
        <div class="rps-glass" x-data="{ show: false }" x-init="setTimeout(()=>show=true, 450)" x-show="show" x-transition>
            <div class="rps-glass-header flex items-center gap-2">
                <i class="bi bi-bullseye text-indigo-400 text-sm"></i>
                <span class="text-xs font-semibold text-white/60 uppercase tracking-wider">CPL</span>
            </div>
            <div class="rps-glass-body space-y-2">
                @foreach($rps->cpls as $cpl)
                <div class="flex items-start gap-2">
                    <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-xs font-bold bg-indigo-500/15 text-indigo-400 border border-indigo-500/20 shrink-0">{{ $cpl->kode_cpl }}</span>
                    <span class="text-sm text-white/70">{{ $cpl->deskripsi }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
        @if($rps->cpmks->isNotEmpty())
        <div class="rps-glass" x-data="{ show: false }" x-init="setTimeout(()=>show=true, 500)" x-show="show" x-transition>
            <div class="rps-glass-header flex items-center gap-2">
                <i class="bi bi-diagram-3 text-cyan-400 text-sm"></i>
                <span class="text-xs font-semibold text-white/60 uppercase tracking-wider">CPMK</span>
            </div>
            <div class="rps-glass-body space-y-2">
                @foreach($rps->cpmks as $cpmk)
                <div class="flex items-start gap-2">
                    <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-xs font-bold bg-cyan-500/15 text-cyan-400 border border-cyan-500/20 shrink-0">{{ $cpmk->kode_cpmk }}</span>
                    <span class="text-sm text-white/70">{{ $cpmk->deskripsi }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
        @if($rps->subCpmks->isNotEmpty())
        <div class="rps-glass" x-data="{ show: false }" x-init="setTimeout(()=>show=true, 550)" x-show="show" x-transition>
            <div class="rps-glass-header flex items-center gap-2">
                <i class="bi bi-list-nested text-purple-400 text-sm"></i>
                <span class="text-xs font-semibold text-white/60 uppercase tracking-wider">Sub CPMK</span>
            </div>
            <div class="rps-glass-body space-y-2">
                @foreach($rps->subCpmks as $sub)
                <div class="flex items-start gap-2">
                    <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-xs font-bold bg-purple-500/15 text-purple-400 border border-purple-500/20 shrink-0">{{ $sub->kode_sub_cpmk }}</span>
                    <span class="text-sm text-white/70">{{ $sub->deskripsi }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    <div class="rps-glass mb-4" x-data="{ show: false }" x-init="setTimeout(()=>show=true, 600)" x-show="show" x-transition>
        <div class="rps-glass-header flex items-center gap-2">
            <i class="bi bi-table text-indigo-400 text-sm"></i>
            <span class="text-xs font-semibold text-white/60 uppercase tracking-wider">Detail 16 Pertemuan</span>
        </div>
        <div class="p-0 overflow-x-auto">
            <table class="w-full rps-table-detail">
                <thead>
                    <tr>
                        <th class="text-center">Ptm</th>
                        <th class="text-left">Kemampuan Akhir</th>
                        <th class="text-left">Materi</th>
                        <th class="text-left">Metode</th>
                        <th class="text-center">Waktu</th>
                        <th class="text-left">Pengalaman Belajar</th>
                        <th class="text-left">Indikator</th>
                        <th class="text-left">Kriteria</th>
                        <th class="text-center">Bobot</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rps->details as $d)
                    <tr>
                        <td class="text-center font-bold text-white/90">{{ $d->pertemuan_ke }}</td>
                        <td>{{ $d->kemampuan_akhir }}</td>
                        <td>{{ $d->materi }}</td>
                        <td>{{ $d->metode }}</td>
                        <td class="text-center">{{ $d->waktu }}</td>
                        <td>{{ $d->pengalaman_belajar }}</td>
                        <td>{{ $d->indikator }}</td>
                        <td>{{ $d->kriteria }}</td>
                        <td class="text-center font-semibold text-indigo-400">{{ $d->bobot }}%</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if($rps->referensi_utama || $rps->referensi_pendukung)
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
        @if($rps->referensi_utama)
        <div class="rps-glass" x-data="{ show: false }" x-init="setTimeout(()=>show=true, 650)" x-show="show" x-transition>
            <div class="rps-glass-header flex items-center gap-2">
                <i class="bi bi-book text-indigo-400 text-sm"></i>
                <span class="text-xs font-semibold text-white/60 uppercase tracking-wider">Referensi Utama</span>
            </div>
            <div class="rps-glass-body">
                <p class="text-sm text-white/70 whitespace-pre-line leading-relaxed">{{ $rps->referensi_utama }}</p>
            </div>
        </div>
        @endif
        @if($rps->referensi_pendukung)
        <div class="rps-glass" x-data="{ show: false }" x-init="setTimeout(()=>show=true, 700)" x-show="show" x-transition>
            <div class="rps-glass-header flex items-center gap-2">
                <i class="bi bi-book-half text-cyan-400 text-sm"></i>
                <span class="text-xs font-semibold text-white/60 uppercase tracking-wider">Referensi Pendukung</span>
            </div>
            <div class="rps-glass-body">
                <p class="text-sm text-white/70 whitespace-pre-line leading-relaxed">{{ $rps->referensi_pendukung }}</p>
            </div>
        </div>
        @endif
    </div>
    @endif

    @if(auth()->user()->canViewRpsWorkflow($rps))
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-4">
        <div class="lg:col-span-1 rps-glass" x-data="{ show: false }" x-init="setTimeout(()=>show=true, 750)" x-show="show" x-transition>
            <div class="rps-glass-header flex items-center gap-2">
                <i class="bi bi-clock-history text-indigo-400 text-sm"></i>
                <span class="text-xs font-semibold text-white/60 uppercase tracking-wider">Riwayat Status</span>
            </div>
            <div class="p-0 max-h-[250px] overflow-y-auto" style="scrollbar-width:thin;scrollbar-color:rgba(255,255,255,0.1) transparent;">
                @forelse($rps->revisions as $rev)
                <div class="rps-history-item">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="text-xs font-semibold text-white/80">{{ $rev->status_sebelumnya }}</span>
                        <i class="bi bi-arrow-right text-white/20 text-xs"></i>
                        <span class="text-xs font-semibold text-indigo-400">{{ $rev->status_baru }}</span>
                    </div>
                    <div class="text-xs text-white/30">{{ $rev->user?->name }} &middot; {{ $rev->created_at->format('d/m/Y H:i') }}</div>
                    @if($rev->catatan)
                    <div class="text-xs text-red-400 mt-1 italic">{{ $rev->catatan }}</div>
                    @endif
                </div>
                @empty
                <div class="p-4 text-center text-xs text-white/30">
                    <i class="bi bi-clock mb-1 block text-lg"></i>
                    Belum ada riwayat
                </div>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-2 rps-glass" x-data="{ show: false }" x-init="setTimeout(()=>show=true, 800)" x-show="show" x-transition>
            <div class="rps-glass-header flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="bi bi-chat-left-text text-indigo-400 text-sm"></i>
                    <span class="text-xs font-semibold text-white/60 uppercase tracking-wider">Komentar Review</span>
                </div>
                <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-full text-xs font-bold bg-white/10 text-white/50">{{ $rps->reviewComments->count() }}</span>
            </div>
            <div class="p-0 max-h-[300px] overflow-y-auto" style="scrollbar-width:thin;scrollbar-color:rgba(255,255,255,0.1) transparent;">
                @forelse($rps->reviewComments as $comment)
                <div class="rps-comment-item {{ $comment->status === 'resolved' ? 'resolved' : '' }}">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1.5">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-cyan-500/15 text-cyan-400 border border-cyan-500/20">{{ $comment->section }}</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold {{ $comment->status === 'resolved' ? 'bg-green-500/15 text-green-400 border border-green-500/20' : 'bg-yellow-500/12 text-yellow-400 border border-yellow-500/20' }}">
                                    {{ $comment->status === 'resolved' ? 'Selesai' : 'Open' }}
                                </span>
                                <span class="text-xs text-white/25">{{ $comment->user?->name }} &middot; {{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-white/70">{{ $comment->komentar }}</p>
                        </div>
                        <div class="flex gap-1 shrink-0">
                            @if($comment->status === 'open' && auth()->user()->canReviewRps($rps))
                            <form action="{{ route('rps.comments.resolve', $comment) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="rps-action-btn review" style="width:28px;height:28px;padding:0;border-radius:8px;font-size:0.7rem;" title="Tandai selesai"><i class="bi bi-check"></i></button>
                            </form>
                            @endif
                            <form action="{{ route('rps.comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('Hapus komentar?')">
                                @csrf @method('DELETE')
                                <button class="rps-action-btn pdf" style="width:28px;height:28px;padding:0;border-radius:8px;font-size:0.7rem;" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-6 text-center text-xs text-white/30">
                    <i class="bi bi-chat mb-1 block text-lg"></i>
                    Belum ada komentar
                </div>
                @endforelse
            </div>
            @if(auth()->user()->canReviewRps($rps))
            <div class="rps-glass-header border-top border-white/6 border-radius-0 0 16px 16px">
                <form action="{{ route('rps.comments.store', $rps) }}" method="POST" class="flex gap-3 items-end">
                    @csrf
                    <div class="min-w-[140px]">
                        <select name="section" class="rps-select w-full text-xs" required>
                            <option value="umum">Umum</option>
                            <option value="cpl_cpmk">CPL/CPMK</option>
                            <option value="bahan_kajian">Bahan Kajian</option>
                            <option value="metode">Metode</option>
                            @for($i=1;$i<=16;$i++)<option value="pertemuan_{{ $i }}">Ptm {{ $i }}</option>@endfor
                        </select>
                    </div>
                    <div class="flex-1">
                        <input type="text" name="komentar" class="rps-search-input w-full text-xs" placeholder="Tulis komentar revisi..." required>
                    </div>
                    <button type="submit" class="rps-btn-primary flex items-center gap-2 text-xs">
                        <i class="bi bi-send"></i> Kirim
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>
    @endif
</div>

@if(auth()->user()->canReviewRps($rps) && $rps->status === 'diajukan')
<div class="modal fade" id="reviewModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="background: rgba(15,15,30,0.95); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.08); border-radius: 16px;">
            <div class="modal-header" style="border-bottom: 1px solid rgba(255,255,255,0.06); padding: 20px 24px;">
                <h5 class="text-base font-bold text-white flex items-center gap-2"><i class="bi bi-check-circle text-green-400"></i> Review RPS</h5>
                <button type="button" class="text-white/40 hover:text-white text-xl" data-bs-dismiss="modal">&times;</button>
            </div>
            <form action="{{ route('rps.review', $rps) }}" method="POST">
                @csrf
                <div class="modal-body" style="padding: 24px;">
                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-white/50 uppercase tracking-wider mb-3">Keputusan</label>
                        <div class="flex gap-3">
                            <label class="flex items-center gap-2 p-3 rounded-xl border border-green-500/20 bg-green-500/5 cursor-pointer hover:bg-green-500/10 transition-all">
                                <input class="accent-green-500" type="radio" name="action" value="approve" id="approve" required>
                                <span class="text-sm font-semibold text-green-400"><i class="bi bi-check-circle me-1"></i>Setujui</span>
                            </label>
                            <label class="flex items-center gap-2 p-3 rounded-xl border border-red-500/20 bg-red-500/5 cursor-pointer hover:bg-red-500/10 transition-all">
                                <input class="accent-red-500" type="radio" name="action" value="revisi" id="revisi">
                                <span class="text-sm font-semibold text-red-400"><i class="bi bi-arrow-counterclockwise me-1"></i>Revisi</span>
                            </label>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-white/50 uppercase tracking-wider mb-2">Catatan</label>
                        <textarea name="catatan" class="rps-search-input w-full" rows="3" placeholder="Catatan untuk dosen..."></textarea>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid rgba(255,255,255,0.06); padding: 16px 24px;">
                    <button type="button" class="rps-action-btn ghost" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="rps-btn-primary">Simpan Keputusan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script>
setTimeout(function() {
    document.getElementById('rps-skeleton').style.display = 'none';
    document.getElementById('rps-content').style.display = 'block';
}, 400);
</script>
@endpush
@endsection

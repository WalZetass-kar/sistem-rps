@extends('layouts.app')
@section('title', 'Dashboard Mahasiswa')
@section('content')
<div class="p-4 lg:p-6 space-y-6">
    <div>
        <h1 class="text-xl lg:text-2xl font-bold text-white flex items-center gap-2">
            <i class="bi bi-book-open text-blue-400"></i> Daftar RPS Tersedia
        </h1>
        <p class="text-sm text-slate-400 mt-1">Selamat datang, {{ auth()->user()->name }}</p>
    </div>

    {{-- Search --}}
    <div class="rounded-2xl bg-white/[.04] border border-white/[.08] backdrop-blur-xl p-4">
        <form action="{{ route('dashboard') }}" method="GET">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1 relative">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-500"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari mata kuliah, dosen..." class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-white/[.06] border border-white/[.08] text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500/50 transition-all">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white text-sm font-semibold shadow-lg shadow-blue-500/20 hover:shadow-blue-500/30 hover:scale-[1.02] transition-all duration-200">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white/[.06] border border-white/[.08] text-sm text-slate-400 hover:bg-white/[.08] hover:text-white transition-all">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- RPS Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($rps as $r)
        <div x-data="{ hover: false }" @mouseenter="hover = true" @mouseleave="hover = false"
             class="rounded-2xl bg-white/[.04] border border-white/[.08] backdrop-blur-xl overflow-hidden hover:scale-[1.01] transition-all duration-200 hover:border-white/[.15] group">
            <div class="p-5">
                <div class="flex items-center justify-between mb-3">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-blue-500/10 text-blue-400 text-xs font-semibold border border-blue-500/20">{{ $r->prodi?->kode_prodi }}</span>
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-500/10 text-emerald-400 text-xs font-semibold border border-emerald-500/20">
                        <i class="bi bi-check-circle-fill text-[10px]"></i> Disetujui
                    </span>
                </div>
                <h3 class="text-base font-bold text-white mb-3 group-hover:text-blue-300 transition-colors">{{ $r->mataKuliah?->nama_mk }}</h3>
                <div class="space-y-2 mb-4">
                    <div class="flex items-center gap-2 text-sm text-slate-400">
                        <i class="bi bi-person text-xs text-slate-500"></i> {{ $r->dosen?->nama_lengkap }}
                    </div>
                    <div class="flex items-center gap-2 text-sm text-slate-400">
                        <i class="bi bi-calendar text-xs text-slate-500"></i> {{ $r->tahun_akademik }} | Semester {{ $r->semester }}
                    </div>
                    <div class="flex items-center gap-2 text-sm text-slate-400">
                        <i class="bi bi-book text-xs text-slate-500"></i> {{ $r->mataKuliah?->sks }} SKS
                    </div>
                </div>
            </div>
            <div class="flex border-t border-white/[.06]">
                <a href="{{ route('rps.show', $r) }}" class="flex-1 flex items-center justify-center gap-2 px-4 py-3 text-sm font-medium text-blue-400 hover:bg-blue-500/10 transition-colors">
                    <i class="bi bi-eye"></i> Lihat
                </a>
                <div class="w-px bg-white/[.06]"></div>
                <a href="{{ route('export.rps.pdf', $r) }}" class="flex-1 flex items-center justify-center gap-2 px-4 py-3 text-sm font-medium text-red-400 hover:bg-red-500/10 transition-colors">
                    <i class="bi bi-file-pdf"></i> PDF
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-full">
            <div class="rounded-2xl bg-white/[.04] border border-white/[.08] backdrop-blur-xl py-16 text-center">
                <div class="w-16 h-16 rounded-2xl bg-white/[.06] flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-inbox text-3xl text-slate-500"></i>
                </div>
                <p class="text-sm text-slate-500 mb-4">Belum ada RPS tersedia</p>
            </div>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="flex justify-center">
        {{ $rps->links() }}
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Riwayat Versi - ' . ($rps->mataKuliah?->nama_mk ?? 'RPS'))
@section('content')
<div class="px-4 lg:px-6 py-6 max-w-5xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-white tracking-tight flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-violet-500/15 border border-violet-500/20 flex items-center justify-center">
                    <i class="bi bi-clock-history text-violet-400"></i>
                </div>
                Riwayat Versi
            </h2>
            <p class="text-sm text-slate-400 mt-2 ml-[52px]">{{ $rps->mataKuliah?->nama_mk ?? 'RPS' }}</p>
        </div>
        <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/[.06] border border-white/[.08] text-slate-300 text-sm font-medium hover:bg-white/[.1] hover:text-white transition-all">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    @if(session('success'))
    <div class="mb-6 flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-sm font-medium">
        <i class="bi bi-check-circle-fill text-lg"></i> {{ session('success') }}
        <button type="button" class="ml-auto text-emerald-400/60 hover:text-emerald-400" data-bs-dismiss="alert"><i class="bi bi-x"></i></button>
    </div>
    @endif

    <div class="p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm mb-6">
        <form action="{{ route('versions.store', $rps) }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-3">
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Label Versi</label>
                    <input type="text" name="label" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm placeholder-slate-600 focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all" placeholder="cth: v1.0 Final">
                </div>
                <div class="md:col-span-6">
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Catatan Perubahan</label>
                    <input type="text" name="catatan" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm placeholder-slate-600 focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all" placeholder="Deskripsi singkat perubahan...">
                </div>
                <div class="md:col-span-3">
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-blue-500 text-white text-sm font-semibold hover:bg-blue-600 transition-all shadow-lg shadow-blue-500/20">
                        <i class="bi bi-save"></i> Simpan Versi
                    </button>
                </div>
            </div>
        </form>
    </div>

    @if($versions->isEmpty())
    <div class="flex flex-col items-center justify-center py-20 text-center">
        <div class="w-20 h-20 rounded-3xl bg-white/[.04] border border-white/[.06] flex items-center justify-center mb-4">
            <i class="bi bi-clock text-4xl text-slate-600"></i>
        </div>
        <p class="text-slate-500 font-medium text-lg">Belum ada riwayat versi</p>
        <p class="text-sm text-slate-600 mt-1">Buat versi pertama untuk memulai tracking perubahan</p>
    </div>
    @else
    <div class="space-y-3">
        @foreach($versions as $v)
        <div class="group p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm hover:bg-white/[.05] transition-all">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-blue-500/15 border border-blue-500/20 flex items-center justify-center">
                        <span class="text-sm font-bold text-blue-400">v{{ $v->versi }}</span>
                    </div>
                    <div class="min-w-0">
                        <h6 class="text-sm font-semibold text-white">{{ $v->label }}</h6>
                        <p class="text-xs text-slate-500 mt-0.5 flex items-center gap-1.5">
                            <i class="bi bi-person"></i> {{ $v->user->name ?? '-' }} &middot; {{ $v->created_at->format('d/m/Y H:i') }}
                        </p>
                        @if($v->catatan_perubahan)
                            <p class="text-xs text-slate-400 mt-1.5">{{ $v->catatan_perubahan }}</p>
                        @endif
                    </div>
                </div>
                <form action="{{ route('versions.restore', $v) }}" method="POST" onsubmit="return confirm('Restore RPS ke versi {{ $v->label }}?')" class="flex-shrink-0">
                    @csrf
                    <button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-amber-500/10 border border-amber-500/20 text-amber-400 text-xs font-semibold hover:bg-amber-500/20 transition-all">
                        <i class="bi bi-arrow-counterclockwise"></i> Restore
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection

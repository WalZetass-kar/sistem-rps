@extends('layouts.app')
@section('title', 'Dashboard Dosen')
@section('content')
<div class="p-4 lg:p-6 space-y-6">
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-xl lg:text-2xl font-bold text-white flex items-center gap-2">
                <i class="bi bi-speedometer2 text-blue-400"></i> Dashboard Dosen
            </h1>
            <p class="text-sm text-slate-400 mt-1">Selamat datang, {{ auth()->user()->name }}</p>
        </div>
        <a href="{{ route('rps.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 text-white text-sm font-semibold shadow-lg shadow-blue-500/20 hover:shadow-blue-500/30 hover:scale-[1.02] transition-all duration-200">
            <i class="bi bi-plus-lg"></i> Buat RPS Baru
        </a>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4" x-data="{ show: false }" x-init="setTimeout(() => show = true, 300)">
        @php
        $statCards = [
            ['label' => 'Total RPS', 'key' => 'total', 'icon' => 'bi-file-earmark-text', 'from' => 'from-blue-600', 'to' => 'to-blue-400', 'glow' => 'shadow-blue-500/20'],
            ['label' => 'Draft', 'key' => 'draft', 'icon' => 'bi-pencil', 'from' => 'from-slate-600', 'to' => 'to-slate-400', 'glow' => 'shadow-slate-500/20'],
            ['label' => 'Diajukan', 'key' => 'diajukan', 'icon' => 'bi-hourglass-split', 'from' => 'from-amber-600', 'to' => 'to-amber-400', 'glow' => 'shadow-amber-500/20'],
            ['label' => 'Revisi', 'key' => 'revisi', 'icon' => 'bi-arrow-counterclockwise', 'from' => 'from-red-600', 'to' => 'to-red-400', 'glow' => 'shadow-red-500/20'],
            ['label' => 'Disetujui', 'key' => 'disetujui', 'icon' => 'bi-check-circle', 'from' => 'from-emerald-600', 'to' => 'to-emerald-400', 'glow' => 'shadow-emerald-500/20'],
        ];
        @endphp
        @foreach($statCards as $s)
        <div x-show="show" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" style="display:none">
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br {{ $s['from'] }}/{{ 15 }} to-transparent border border-white/[.08] p-4 lg:p-5 hover:scale-[1.02] transition-transform duration-200 group">
                <div class="absolute inset-0 bg-gradient-to-br {{ $s['from'] }} {{ $s['to'] }} opacity-[.08] group-hover:opacity-[.12] transition-opacity"></div>
                <div class="relative flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">{{ $s['label'] }}</p>
                        <p class="text-2xl lg:text-3xl font-bold text-white mt-1">{{ $stats[$s['key']] ?? 0 }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br {{ $s['from'] }} {{ $s['to'] }} flex items-center justify-center shadow-lg {{ $s['glow'] }}">
                        <i class="bi {{ $s['icon'] }} text-white"></i>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- RPS Table --}}
    <div class="rounded-2xl bg-white/[.04] border border-white/[.08] backdrop-blur-xl overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-white/[.06]">
            <h3 class="text-sm font-semibold text-white flex items-center gap-2">
                <i class="bi bi-file-earmark-text text-blue-400"></i> RPS Saya
            </h3>
            <a href="{{ route('rps.index') }}" class="text-xs font-medium text-blue-400 hover:text-blue-300 transition-colors">Lihat Semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-white/[.06]">
                        <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wider px-5 py-3">Mata Kuliah</th>
                        <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wider px-5 py-3">Tahun Akademik</th>
                        <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wider px-5 py-3">Semester</th>
                        <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wider px-5 py-3">Status</th>
                        <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wider px-5 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rps_list as $rps)
                    <tr class="border-b border-white/[.04] hover:bg-white/[.03] transition-colors">
                        <td class="px-5 py-3">
                            <div class="text-sm font-medium text-white">{{ $rps->mataKuliah?->nama_mk }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ $rps->kode_rps }}</div>
                        </td>
                        <td class="px-5 py-3 text-sm text-slate-300">{{ $rps->tahun_akademik }}</td>
                        <td class="px-5 py-3 text-sm text-slate-300">{{ $rps->semester }}</td>
                        <td class="px-5 py-3">{!! $rps->status_badge !!}</td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('rps.show', $rps) }}" class="inline-flex items-center gap-1 text-xs font-medium text-blue-400 hover:text-blue-300 transition-colors">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                                @if(in_array($rps->status, ['draft','revisi']))
                                <a href="{{ route('rps.edit', $rps) }}" class="inline-flex items-center gap-1 text-xs font-medium text-amber-400 hover:text-amber-300 transition-colors">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-5 py-12 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-14 h-14 rounded-2xl bg-white/[.06] flex items-center justify-center">
                                    <i class="bi bi-inbox text-2xl text-slate-500"></i>
                                </div>
                                <p class="text-sm text-slate-500">Belum ada RPS</p>
                                <a href="{{ route('rps.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-500/10 text-blue-400 text-xs font-semibold hover:bg-blue-500/20 transition-colors">
                                    <i class="bi bi-plus-lg"></i> Buat sekarang
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

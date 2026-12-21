@extends('layouts.app')
@section('title', 'Dashboard Admin Prodi')
@section('content')
<div class="p-4 lg:p-6 space-y-6">
    <div>
        <h1 class="text-xl lg:text-2xl font-bold text-white flex items-center gap-2">
            <i class="bi bi-speedometer2 text-blue-400"></i> Dashboard Admin Prodi
        </h1>
        <p class="text-sm text-slate-400 mt-1">{{ auth()->user()->prodi?->nama_prodi }}</p>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4" x-data="{ show: false }" x-init="setTimeout(() => show = true, 300)">
        @php
        $statCards = [
            ['label' => 'Total RPS', 'key' => 'total_rps', 'icon' => 'bi-file-earmark-text', 'from' => 'from-blue-600', 'to' => 'to-blue-400', 'glow' => 'shadow-blue-500/20'],
            ['label' => 'Menunggu Review', 'key' => 'menunggu', 'icon' => 'bi-hourglass-split', 'from' => 'from-amber-600', 'to' => 'to-amber-400', 'glow' => 'shadow-amber-500/20'],
            ['label' => 'Perlu Revisi', 'key' => 'revisi', 'icon' => 'bi-arrow-counterclockwise', 'from' => 'from-red-600', 'to' => 'to-red-400', 'glow' => 'shadow-red-500/20'],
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
                        <p class="text-2xl lg:text-3xl font-bold text-white mt-1">{{ $stats[$s['key']] }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br {{ $s['from'] }} {{ $s['to'] }} flex items-center justify-center shadow-lg {{ $s['glow'] }}">
                        <i class="bi {{ $s['icon'] }} text-white"></i>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- RPS Menunggu Review --}}
        <div class="lg:col-span-2">
            <div class="rounded-2xl bg-white/[.04] border border-white/[.08] backdrop-blur-xl overflow-hidden">
                <div class="flex items-center justify-between px-5 py-4 border-b border-white/[.06]">
                    <h3 class="text-sm font-semibold text-white flex items-center gap-2">
                        <i class="bi bi-hourglass-split text-amber-400"></i> RPS Menunggu Review
                    </h3>
                    <a href="{{ route('rps.index', ['status'=>'diajukan']) }}" class="text-xs font-medium text-amber-400 hover:text-amber-300 transition-colors">Lihat Semua &rarr;</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-white/[.06]">
                                <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wider px-5 py-3">Mata Kuliah</th>
                                <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wider px-5 py-3">Dosen</th>
                                <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wider px-5 py-3">Diajukan</th>
                                <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wider px-5 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rps_menunggu as $rps)
                            <tr class="border-b border-white/[.04] hover:bg-white/[.03] transition-colors">
                                <td class="px-5 py-3">
                                    <div class="text-sm font-medium text-white">{{ $rps->mataKuliah?->nama_mk }}</div>
                                </td>
                                <td class="px-5 py-3 text-sm text-slate-300">{{ $rps->dosen?->nama_dosen }}</td>
                                <td class="px-5 py-3 text-sm text-slate-400">{{ $rps->submitted_at?->format('d/m/Y') }}</td>
                                <td class="px-5 py-3">
                                    <a href="{{ route('rps.show', $rps) }}" class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-amber-500/10 text-amber-400 text-xs font-semibold hover:bg-amber-500/20 transition-colors">
                                        <i class="bi bi-eye"></i> Review
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-5 py-12 text-center">
                                    <div class="flex flex-col items-center gap-2">
                                        <div class="w-12 h-12 rounded-2xl bg-white/[.06] flex items-center justify-center">
                                            <i class="bi bi-check-circle text-xl text-emerald-500"></i>
                                        </div>
                                        <p class="text-sm text-slate-500">Tidak ada RPS menunggu review</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Dosen Prodi --}}
        <div class="lg:col-span-1">
            <div class="rounded-2xl bg-white/[.04] border border-white/[.08] backdrop-blur-xl overflow-hidden">
                <div class="flex items-center justify-between px-5 py-4 border-b border-white/[.06]">
                    <h3 class="text-sm font-semibold text-white flex items-center gap-2">
                        <i class="bi bi-person-badge text-violet-400"></i> Dosen Prodi
                    </h3>
                </div>
                <div class="p-3 max-h-[400px] overflow-y-auto">
                    @forelse($dosen_prodi as $d)
                    <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/[.04] transition-colors">
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-violet-500/20 to-blue-500/20 border border-white/[.08] flex items-center justify-center flex-shrink-0">
                            <span class="text-xs font-bold text-violet-400">{{ strtoupper(substr($d->nama_lengkap, 0, 1)) }}</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-white truncate">{{ $d->nama_lengkap }}</p>
                            <p class="text-xs text-slate-500">NIDN: {{ $d->nidn }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="flex flex-col items-center gap-2 py-10">
                        <div class="w-12 h-12 rounded-2xl bg-white/[.06] flex items-center justify-center">
                            <i class="bi bi-person text-xl text-slate-500"></i>
                        </div>
                        <p class="text-sm text-slate-500">Belum ada dosen</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

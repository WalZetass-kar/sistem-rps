@extends('layouts.app')
@section('title', 'Dashboard Super Admin')
@section('content')
<div class="p-4 lg:p-6 space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl lg:text-2xl font-bold text-white flex items-center gap-2">
                <i class="bi bi-speedometer2 text-blue-400"></i> Dashboard Super Admin
            </h1>
            <p class="text-sm text-slate-400 mt-1">Selamat datang, {{ auth()->user()->name }}</p>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4" x-data="{ show: false }" x-init="setTimeout(() => show = true, 300)">
        @php
        $statCards = [
            ['label' => 'Total RPS', 'key' => 'total_rps', 'icon' => 'bi-file-earmark-text', 'from' => 'from-blue-600', 'to' => 'to-blue-400', 'glow' => 'shadow-blue-500/20', 'value' => $stats['total_rps']],
            ['label' => 'Dosen', 'key' => 'total_dosen', 'icon' => 'bi-person-badge', 'from' => 'from-emerald-600', 'to' => 'to-emerald-400', 'glow' => 'shadow-emerald-500/20', 'value' => $stats['total_dosen']],
            ['label' => 'Mahasiswa', 'key' => 'total_mahasiswa', 'icon' => 'bi-people', 'from' => 'from-violet-600', 'to' => 'to-violet-400', 'glow' => 'shadow-violet-500/20', 'value' => $stats['total_mahasiswa']],
            ['label' => 'Mata Kuliah', 'key' => 'total_mk', 'icon' => 'bi-book', 'from' => 'from-amber-600', 'to' => 'to-amber-400', 'glow' => 'shadow-amber-500/20', 'value' => $stats['total_mk']],
            ['label' => 'Program Studi', 'key' => 'total_prodi', 'icon' => 'bi-building', 'from' => 'from-red-600', 'to' => 'to-red-400', 'glow' => 'shadow-red-500/20', 'value' => $stats['total_prodi']],
        ];
        @endphp
        @foreach($statCards as $s)
        <div x-show="show" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" style="display:none">
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br {{ $s['from'] }}/{{ 15 }} to-transparent border border-white/[.08] p-4 lg:p-5 hover:scale-[1.02] transition-transform duration-200 group">
                <div class="absolute inset-0 bg-gradient-to-br {{ $s['from'] }} {{ $s['to'] }} opacity-[.08] group-hover:opacity-[.12] transition-opacity"></div>
                <div class="relative flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium text-slate-400 uppercase tracking-wider">{{ $s['label'] }}</p>
                        <p class="text-2xl lg:text-3xl font-bold text-white mt-1">{{ $s['value'] }}</p>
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
        {{-- RPS Terbaru --}}
        <div class="lg:col-span-2">
            <div class="rounded-2xl bg-white/[.04] border border-white/[.08] backdrop-blur-xl overflow-hidden" x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 500)">
                <div class="flex items-center justify-between px-5 py-4 border-b border-white/[.06]">
                    <h3 class="text-sm font-semibold text-white flex items-center gap-2">
                        <i class="bi bi-clock-history text-blue-400"></i> RPS Terbaru
                    </h3>
                    <a href="{{ route('rps.index') }}" class="text-xs font-medium text-blue-400 hover:text-blue-300 transition-colors">Lihat Semua &rarr;</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-white/[.06]">
                                <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wider px-5 py-3">Mata Kuliah</th>
                                <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wider px-5 py-3">Dosen</th>
                                <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wider px-5 py-3">Status</th>
                                <th class="text-left text-[11px] font-semibold text-slate-400 uppercase tracking-wider px-5 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rps_terbaru as $rps)
                            <tr class="border-b border-white/[.04] hover:bg-white/[.03] transition-colors">
                                <td class="px-5 py-3">
                                    <div class="text-sm font-medium text-white">{{ $rps->mataKuliah?->nama_mk }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $rps->tahun_akademik }} | Sem {{ $rps->semester }}</div>
                                </td>
                                <td class="px-5 py-3 text-sm text-slate-300">{{ $rps->dosen?->nama_dosen }}</td>
                                <td class="px-5 py-3">{!! $rps->status_badge !!}</td>
                                <td class="px-5 py-3">
                                    <a href="{{ route('rps.show', $rps) }}" class="inline-flex items-center gap-1 text-xs font-medium text-blue-400 hover:text-blue-300 transition-colors">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-5 py-12 text-center">
                                    <div class="flex flex-col items-center gap-2">
                                        <div class="w-12 h-12 rounded-2xl bg-white/[.06] flex items-center justify-center">
                                            <i class="bi bi-inbox text-xl text-slate-500"></i>
                                        </div>
                                        <p class="text-sm text-slate-500">Belum ada RPS</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Aktivitas --}}
        <div class="lg:col-span-1">
            <div class="rounded-2xl bg-white/[.04] border border-white/[.08] backdrop-blur-xl overflow-hidden" x-data="{ loaded: false }" x-init="setTimeout(() => loaded = true, 500)">
                <div class="flex items-center justify-between px-5 py-4 border-b border-white/[.06]">
                    <h3 class="text-sm font-semibold text-white flex items-center gap-2">
                        <i class="bi bi-activity text-violet-400"></i> Aktivitas Terbaru
                    </h3>
                </div>
                <div class="p-3">
                    @forelse($aktivitas as $log)
                    <div class="flex items-start gap-3 p-3 rounded-xl hover:bg-white/[.04] transition-colors group">
                        <div class="relative flex-shrink-0">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-500/20 to-violet-500/20 border border-white/[.08] flex items-center justify-center">
                                <i class="bi bi-person text-xs text-blue-400"></i>
                            </div>
                            <div class="absolute -bottom-3 left-1/2 -translate-x-1/2 w-[1px] h-3 bg-white/[.08]"></div>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm text-slate-200 font-medium leading-snug">{{ $log->aktivitas }}</p>
                            <p class="text-xs text-slate-500 mt-1">{{ $log->user?->name }} &bull; {{ $log->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="flex flex-col items-center gap-2 py-10">
                        <div class="w-12 h-12 rounded-2xl bg-white/[.06] flex items-center justify-center">
                            <i class="bi bi-activity text-xl text-slate-500"></i>
                        </div>
                        <p class="text-sm text-slate-500">Belum ada aktivitas</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

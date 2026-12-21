@extends('layouts.app')
@section('title', 'Plagiarism Checker')

@section('content')
<div class="px-4 lg:px-6 py-6 max-w-7xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-white tracking-tight flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-orange-500/15 border border-orange-500/20 flex items-center justify-center">
                <i class="bi bi-shield-check text-orange-400"></i>
            </div>
            Plagiarism Checker
        </h2>
        <p class="text-sm text-slate-400 mt-2 ml-[52px]">Cek kemiripan konten RPS dengan RPS lain yang sudah disetujui</p>
    </div>

    <div class="p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm mb-6">
        <h3 class="text-sm font-semibold text-white mb-4 flex items-center gap-2">
            <div class="w-6 h-6 rounded-lg bg-blue-500/15 border border-blue-500/20 flex items-center justify-center">
                <i class="bi bi-search text-blue-400 text-xs"></i>
            </div>
            Cek RPS
        </h3>
        <form action="{{ route('plagiarism.check') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-8">
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Pilih RPS yang akan dicek</label>
                    <select name="rps_id" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all" required>
                        <option value="">-- Pilih RPS --</option>
                        @foreach(\App\Models\Rps::with('mataKuliah')->where('status','disetujui')->get() as $r)
                        <option value="{{ $r->id }}">{{ $r->mataKuliah?->nama_mk }} - {{ $r->tahun_akademik }} {{ $r->semester }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-4">
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-blue-500 text-white text-sm font-semibold hover:bg-blue-600 transition-all shadow-lg shadow-blue-500/20">
                        <i class="bi bi-play-circle"></i> Cek Plagiarism
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-white/[.04]">
            <h3 class="text-sm font-semibold text-white flex items-center gap-2">
                <div class="w-6 h-6 rounded-lg bg-violet-500/15 border border-violet-500/20 flex items-center justify-center">
                    <i class="bi bi-table text-violet-400 text-xs"></i>
                </div>
                Riwayat Pengecekan
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-white/[.06]">
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">RPS / Mata Kuliah</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Checker</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Similarity Score</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Status</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Tanggal</th>
                        <th class="text-left px-5 py-3.5 text-xs font-semibold text-slate-400 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/[.04]">
                    @forelse($reports as $report)
                    <tr class="hover:bg-white/[.03] transition-colors">
                        <td class="px-5 py-3.5 text-white font-medium">{{ $report->rps?->mataKuliah?->nama_mk ?? '-' }}</td>
                        <td class="px-5 py-3.5 text-slate-300">{{ $report->checker?->name ?? '-' }}</td>
                        <td class="px-5 py-3.5" style="min-width:200px;">
                            @php
                                $score = $report->similarity_score;
                                $barColor = $score < 30 ? 'bg-emerald-500' : ($score < 60 ? 'bg-amber-500' : 'bg-red-500');
                                $textColor = $score < 30 ? 'text-emerald-400' : ($score < 60 ? 'text-amber-400' : 'text-red-400');
                            @endphp
                            <div class="flex items-center gap-3">
                                <div class="flex-1 h-2 rounded-full bg-white/[.06] overflow-hidden">
                                    <div class="h-full {{ $barColor }} rounded-full transition-all" style="width:{{ min($score, 100) }}%"></div>
                                </div>
                                <span class="text-xs font-bold {{ $textColor }} whitespace-nowrap">{{ round($score, 1) }}%</span>
                            </div>
                        </td>
                        <td class="px-5 py-3.5">
                            @if($report->status === 'aman')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-500/15 text-emerald-400 border border-emerald-500/20">Aman</span>
                            @elseif($report->status === 'peringatan')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-amber-500/15 text-amber-400 border border-amber-500/20">Peringatan</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-red-500/15 text-red-400 border border-red-500/20">Plagiat</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-slate-500 text-xs">{{ $report->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-3.5">
                            <button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-blue-500/10 border border-blue-500/20 text-blue-400 text-xs font-semibold hover:bg-blue-500/20 transition-all" data-bs-toggle="modal" data-bs-target="#detailModal{{ $report->id }}">
                                <i class="bi bi-eye"></i> Detail
                            </button>
                        </td>
                    </tr>

                    <div class="modal fade" id="detailModal{{ $report->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content rounded-2xl bg-[#14161e] border border-white/[.08] shadow-2xl">
                                <div class="modal-header border-b border-white/[.06] px-6 py-4">
                                    <h5 class="modal-title text-base font-semibold text-white">Detail Kemiripan - {{ $report->rps?->mataKuliah?->nama_mk }}</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body px-6 py-4">
                                    @php $details = is_array($report->detail_hasil) ? $report->detail_hasil : json_decode($report->detail_hasil, true); @endphp
                                    @if(!empty($details))
                                    <div class="space-y-2">
                                        @foreach($details as $d)
                                        <div class="flex items-center justify-between p-3 rounded-xl bg-white/[.03] border border-white/[.04]">
                                            <span class="text-sm text-slate-300">{{ $d['nama_mk'] ?? '-' }}</span>
                                            @php $sc = $d['similarity'] ?? 0; $cl = $sc < 30 ? 'bg-emerald-500/15 text-emerald-400 border-emerald-500/20' : ($sc < 60 ? 'bg-amber-500/15 text-amber-400 border-amber-500/20' : 'bg-red-500/15 text-red-400 border-red-500/20'); @endphp
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold border {{ $cl }}">{{ $sc }}%</span>
                                        </div>
                                        @endforeach
                                    </div>
                                    @else
                                    <p class="text-slate-500 text-center py-4 mb-0">Tidak ditemukan kemiripan signifikan.</p>
                                    @endif
                                </div>
                                <div class="modal-footer border-t border-white/[.06] px-6 py-4">
                                    <button type="button" class="px-4 py-2 rounded-xl bg-white/[.06] border border-white/[.08] text-slate-300 text-sm font-medium hover:bg-white/[.1] transition-all" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-16">
                            <div class="flex flex-col items-center">
                                <div class="w-14 h-14 rounded-2xl bg-white/[.04] border border-white/[.06] flex items-center justify-center mb-3">
                                    <i class="bi bi-shield-check text-2xl text-slate-600"></i>
                                </div>
                                <p class="text-slate-500 font-medium">Belum ada riwayat pengecekan</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($reports->hasPages())
        <div class="px-5 py-4 border-t border-white/[.04]">{{ $reports->links() }}</div>
        @endif
    </div>
</div>
@endsection

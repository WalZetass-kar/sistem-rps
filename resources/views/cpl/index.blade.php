@extends('layouts.app')
@section('title', 'CPL & CPMK')
@section('content')
<div class="px-4 lg:px-8 py-8 max-w-[1400px] mx-auto space-y-6">

    {{-- Page Header --}}
    <div>
        <h1 class="text-2xl lg:text-3xl font-extrabold bg-gradient-to-r from-teal-400 via-cyan-400 to-blue-400 bg-clip-text text-transparent">
            <i class="bi bi-bullseye mr-2 text-teal-400"></i>Manajemen CPL, CPMK & Sub CPMK
        </h1>
        <p class="text-sm text-slate-500 mt-1">Kelola Capaian Pembelajaran Lulusan dan Capaian Pembelajaran Mata Kuliah</p>
    </div>

    @if(session('success'))
    <div class="flex items-center gap-3 px-4 py-3 backdrop-blur-xl bg-emerald-500/10 border border-emerald-500/20 rounded-2xl text-emerald-400 text-sm font-medium">
        <i class="bi bi-check-circle-fill text-lg"></i>{{ session('success') }}
    </div>
    @endif

    {{-- Tabs --}}
    <div class="backdrop-blur-xl bg-white/[0.03] border border-white/[0.06] rounded-2xl p-1.5 inline-flex gap-1">
        <button onclick="switchTab('cpl')" id="tab-btn-cpl" class="tab-btn px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 bg-teal-500/15 text-teal-400 border border-teal-500/20">
            <i class="bi bi-bullseye mr-1.5"></i>CPL
        </button>
        <button onclick="switchTab('cpmk')" id="tab-btn-cpmk" class="tab-btn px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 text-slate-500 hover:text-slate-300 hover:bg-white/[0.04]">
            <i class="bi bi-diagram-3 mr-1.5"></i>CPMK
        </button>
    </div>

    {{-- CPL Tab --}}
    <div id="tab-cpl" class="tab-content space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            {{-- Form --}}
            <div class="lg:col-span-4">
                <div class="backdrop-blur-xl bg-white/[0.03] border border-white/[0.06] rounded-2xl overflow-hidden">
                    <div class="px-5 py-4 border-b border-white/[0.06]">
                        <h3 class="text-sm font-bold text-slate-200 flex items-center gap-2">
                            <span class="w-8 h-8 rounded-lg bg-teal-500/10 flex items-center justify-center"><i class="bi bi-plus-circle text-teal-400 text-sm"></i></span>
                            Tambah CPL
                        </h3>
                    </div>
                    <div class="p-5">
                        <form action="{{ route('cpl.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5 block">Kode CPL</label>
                                <input type="text" name="kode_cpl" class="w-full px-4 py-2.5 bg-white/[0.04] border border-white/[0.08] rounded-xl text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-teal-500/50 focus:ring-1 focus:ring-teal-500/20 transition-all" placeholder="CPL-1" required>
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5 block">Deskripsi</label>
                                <textarea name="deskripsi" class="w-full px-4 py-2.5 bg-white/[0.04] border border-white/[0.08] rounded-xl text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-teal-500/50 focus:ring-1 focus:ring-teal-500/20 transition-all resize-none" rows="3" required></textarea>
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5 block">Program Studi</label>
                                <select name="prodi_id" class="w-full px-4 py-2.5 bg-white/[0.04] border border-white/[0.08] rounded-xl text-sm text-slate-200 focus:outline-none focus:border-teal-500/50 focus:ring-1 focus:ring-teal-500/20 transition-all appearance-none" required>
                                    <option value="">-- Pilih --</option>
                                    @foreach($prodi as $p)<option value="{{ $p->id }}">{{ $p->nama_prodi }}</option>@endforeach
                                </select>
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5 block">Kurikulum</label>
                                <select name="kurikulum_id" class="w-full px-4 py-2.5 bg-white/[0.04] border border-white/[0.08] rounded-xl text-sm text-slate-200 focus:outline-none focus:border-teal-500/50 focus:ring-1 focus:ring-teal-500/20 transition-all appearance-none">
                                    <option value="">-- Pilih --</option>
                                    @foreach($kurikulum as $k)<option value="{{ $k->id }}">{{ $k->nama_kurikulum }}</option>@endforeach
                                </select>
                            </div>
                            <button type="submit" class="w-full px-5 py-2.5 bg-gradient-to-r from-teal-600 to-cyan-600 hover:from-teal-500 hover:to-cyan-500 text-white text-sm font-semibold rounded-xl shadow-lg shadow-teal-500/20 transition-all duration-200 hover:shadow-teal-500/40">
                                <i class="bi bi-save mr-1"></i>Simpan CPL
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Table --}}
            <div class="lg:col-span-8">
                <div class="backdrop-blur-xl bg-white/[0.03] border border-white/[0.06] rounded-2xl overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-white/[0.06]">
                                    <th class="sticky top-0 backdrop-blur-xl bg-[#0c0e14]/80 px-5 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Kode</th>
                                    <th class="sticky top-0 backdrop-blur-xl bg-[#0c0e14]/80 px-5 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Deskripsi</th>
                                    <th class="sticky top-0 backdrop-blur-xl bg-[#0c0e14]/80 px-5 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Prodi</th>
                                    <th class="sticky top-0 backdrop-blur-xl bg-[#0c0e14]/80 px-5 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Kurikulum</th>
                                    <th class="sticky top-0 backdrop-blur-xl bg-[#0c0e14]/80 px-5 py-3.5 text-center text-xs font-semibold text-slate-400 uppercase tracking-wider"></th>
                                </tr>
                            </thead>
                            <tbody data-skeleton>
                                @for($sk=0;$sk<5;$sk++)
                                <tr class="border-b border-white/[0.04] sk-row">
                                    <td class="px-5 py-4"><span class="skeleton sk-line w60"></span></td>
                                    <td class="px-5 py-4"><span class="skeleton sk-line w80"></span></td>
                                    <td class="px-5 py-4"><span class="skeleton sk-line w40"></span></td>
                                    <td class="px-5 py-4"><span class="skeleton sk-line w60"></span></td>
                                    <td class="px-5 py-4"><span class="skeleton sk-btn"></span></td>
                                </tr>
                                @endfor
                            </tbody>
                            <tbody data-real style="display:none">
                                @forelse($cpls as $cpl)
                                <tr class="border-b border-white/[0.04] hover:bg-white/[0.03] transition-colors duration-150">
                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-teal-500/10 text-teal-400 border border-teal-500/20">{{ $cpl->kode_cpl }}</span>
                                    </td>
                                    <td class="px-5 py-4 text-sm text-slate-300">{{ Str::limit($cpl->deskripsi, 60) }}</td>
                                    <td class="px-5 py-4 text-sm text-slate-400">{{ $cpl->prodi?->kode_prodi }}</td>
                                    <td class="px-5 py-4 text-sm text-slate-400">{{ $cpl->kurikulum?->kode_kurikulum ?? '-' }}</td>
                                    <td class="px-5 py-4 text-center">
                                        <form action="{{ route('cpl.destroy', $cpl) }}" method="POST" class="inline" onsubmit="return confirm('Hapus CPL ini?')">
                                            @csrf @method('DELETE')
                                            <button class="p-2 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 hover:text-red-300 transition-all duration-200" title="Hapus">
                                                <i class="bi bi-trash text-sm"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-16 text-center">
                                        <div class="flex flex-col items-center gap-3">
                                            <div class="w-14 h-14 rounded-2xl bg-slate-800/50 border border-white/[0.06] flex items-center justify-center">
                                                <i class="bi bi-bullseye text-2xl text-slate-600"></i>
                                            </div>
                                            <p class="text-sm font-semibold text-slate-400">Belum ada CPL</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($cpls->hasPages())
                    <div class="px-5 py-4 border-t border-white/[0.06] flex justify-center">
                        {{ $cpls->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- CPMK Tab --}}
    <div id="tab-cpmk" class="tab-content space-y-6 hidden">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            {{-- Form --}}
            <div class="lg:col-span-4">
                <div class="backdrop-blur-xl bg-white/[0.03] border border-white/[0.06] rounded-2xl overflow-hidden">
                    <div class="px-5 py-4 border-b border-white/[0.06]">
                        <h3 class="text-sm font-bold text-slate-200 flex items-center gap-2">
                            <span class="w-8 h-8 rounded-lg bg-cyan-500/10 flex items-center justify-center"><i class="bi bi-plus-circle text-cyan-400 text-sm"></i></span>
                            Tambah CPMK
                        </h3>
                    </div>
                    <div class="p-5">
                        <form action="{{ route('cpmk.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5 block">Kode CPMK</label>
                                <input type="text" name="kode_cpmk" class="w-full px-4 py-2.5 bg-white/[0.04] border border-white/[0.08] rounded-xl text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-cyan-500/50 focus:ring-1 focus:ring-cyan-500/20 transition-all" placeholder="CPMK-1" required>
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5 block">Deskripsi</label>
                                <textarea name="deskripsi" class="w-full px-4 py-2.5 bg-white/[0.04] border border-white/[0.08] rounded-xl text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-cyan-500/50 focus:ring-1 focus:ring-cyan-500/20 transition-all resize-none" rows="3" required></textarea>
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5 block">Mata Kuliah</label>
                                <select name="mata_kuliah_id" class="w-full px-4 py-2.5 bg-white/[0.04] border border-white/[0.08] rounded-xl text-sm text-slate-200 focus:outline-none focus:border-cyan-500/50 focus:ring-1 focus:ring-cyan-500/20 transition-all appearance-none" required>
                                    <option value="">-- Pilih --</option>
                                    @foreach($mataKuliah as $mk)<option value="{{ $mk->id }}">{{ $mk->kode_mk }} - {{ $mk->nama_mk }}</option>@endforeach
                                </select>
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5 block">Relasi CPL</label>
                                <select name="cpl_id" class="w-full px-4 py-2.5 bg-white/[0.04] border border-white/[0.08] rounded-xl text-sm text-slate-200 focus:outline-none focus:border-cyan-500/50 focus:ring-1 focus:ring-cyan-500/20 transition-all appearance-none">
                                    <option value="">-- Pilih CPL --</option>
                                    @foreach($cpls as $c)<option value="{{ $c->id }}">{{ $c->kode_cpl }}</option>@endforeach
                                </select>
                            </div>
                            <button type="submit" class="w-full px-5 py-2.5 bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white text-sm font-semibold rounded-xl shadow-lg shadow-cyan-500/20 transition-all duration-200 hover:shadow-cyan-500/40">
                                <i class="bi bi-save mr-1"></i>Simpan CPMK
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Table --}}
            <div class="lg:col-span-8">
                <div class="backdrop-blur-xl bg-white/[0.03] border border-white/[0.06] rounded-2xl overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-white/[0.06]">
                                    <th class="sticky top-0 backdrop-blur-xl bg-[#0c0e14]/80 px-5 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Kode</th>
                                    <th class="sticky top-0 backdrop-blur-xl bg-[#0c0e14]/80 px-5 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Deskripsi</th>
                                    <th class="sticky top-0 backdrop-blur-xl bg-[#0c0e14]/80 px-5 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Mata Kuliah</th>
                                    <th class="sticky top-0 backdrop-blur-xl bg-[#0c0e14]/80 px-5 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">CPL</th>
                                    <th class="sticky top-0 backdrop-blur-xl bg-[#0c0e14]/80 px-5 py-3.5 text-center text-xs font-semibold text-slate-400 uppercase tracking-wider">Sub CPMK</th>
                                    <th class="sticky top-0 backdrop-blur-xl bg-[#0c0e14]/80 px-5 py-3.5 text-center text-xs font-semibold text-slate-400 uppercase tracking-wider"></th>
                                </tr>
                            </thead>
                            <tbody data-skeleton>
                                @for($sk=0;$sk<5;$sk++)
                                <tr class="border-b border-white/[0.04] sk-row">
                                    <td class="px-5 py-4"><span class="skeleton sk-line w60"></span></td>
                                    <td class="px-5 py-4"><span class="skeleton sk-line w80"></span></td>
                                    <td class="px-5 py-4"><span class="skeleton sk-line w40"></span></td>
                                    <td class="px-5 py-4"><span class="skeleton sk-line w40"></span></td>
                                    <td class="px-5 py-4"><span class="skeleton sk-line w40"></span></td>
                                    <td class="px-5 py-4"><span class="skeleton sk-btn"></span></td>
                                </tr>
                                @endfor
                            </tbody>
                            <tbody data-real style="display:none">
                                @forelse($cpmks as $cpmk)
                                <tr class="border-b border-white/[0.04] hover:bg-white/[0.03] transition-colors duration-150">
                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-cyan-500/10 text-cyan-400 border border-cyan-500/20">{{ $cpmk->kode_cpmk }}</span>
                                    </td>
                                    <td class="px-5 py-4 text-sm text-slate-300">{{ Str::limit($cpmk->deskripsi, 50) }}</td>
                                    <td class="px-5 py-4 text-sm text-slate-400">{{ $cpmk->mataKuliah?->kode_mk }}</td>
                                    <td class="px-5 py-4 text-sm text-slate-400">{{ $cpmk->cpl?->kode_cpl ?? '-' }}</td>
                                    <td class="px-5 py-4 text-center">
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-500/10 text-blue-400 text-xs font-bold">{{ $cpmk->subCpmk->count() }}</span>
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <form action="{{ route('cpmk.destroy', $cpmk) }}" method="POST" class="inline" onsubmit="return confirm('Hapus CPMK ini?')">
                                            @csrf @method('DELETE')
                                            <button class="p-2 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 hover:text-red-300 transition-all duration-200" title="Hapus">
                                                <i class="bi bi-trash text-sm"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-16 text-center">
                                        <div class="flex flex-col items-center gap-3">
                                            <div class="w-14 h-14 rounded-2xl bg-slate-800/50 border border-white/[0.06] flex items-center justify-center">
                                                <i class="bi bi-diagram-3 text-2xl text-slate-600"></i>
                                            </div>
                                            <p class="text-sm font-semibold text-slate-400">Belum ada CPMK</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($cpmks->hasPages())
                    <div class="px-5 py-4 border-t border-white/[0.06] flex justify-center">
                        {{ $cpmks->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function switchTab(tab) {
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    document.querySelectorAll('.tab-btn').forEach(el => {
        el.classList.remove('bg-teal-500/15', 'text-teal-400', 'border', 'border-teal-500/20', 'bg-cyan-500/15', 'text-cyan-400', 'border-cyan-500/20');
        el.classList.add('text-slate-500');
    });
    document.getElementById('tab-' + tab).classList.remove('hidden');
    var btn = document.getElementById('tab-btn-' + tab);
    btn.classList.add('text-slate-500');
    if (tab === 'cpl') {
        btn.classList.add('bg-teal-500/15', 'text-teal-400', 'border', 'border-teal-500/20');
        btn.classList.remove('text-slate-500');
    } else {
        btn.classList.add('bg-cyan-500/15', 'text-cyan-400', 'border', 'border-cyan-500/20');
        btn.classList.remove('text-slate-500');
    }
}
</script>
@endpush
@push('styles')
<style>
.pagination { gap: 6px; }
.pagination .page-item .page-link { background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); color: #94a3b8; border-radius: 10px; padding: 6px 14px; font-size: 13px; font-weight: 500; transition: all 0.2s; }
.pagination .page-item .page-link:hover { background: rgba(255,255,255,0.08); color: #e2e8f0; border-color: rgba(255,255,255,0.12); }
.pagination .page-item.active .page-link { background: linear-gradient(135deg, #14b8a6, #06b6d4); border-color: transparent; color: #fff; box-shadow: 0 4px 12px rgba(20,184,166,0.3); }
.pagination .page-item.disabled .page-link { opacity: 0.3; }
</style>
@endpush
@endsection

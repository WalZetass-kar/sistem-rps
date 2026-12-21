@extends('layouts.app')
@section('title', 'Mata Kuliah')
@section('content')
<div class="px-4 lg:px-8 py-8 max-w-[1400px] mx-auto space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-extrabold bg-gradient-to-r from-violet-400 via-purple-400 to-fuchsia-400 bg-clip-text text-transparent">
                <i class="bi bi-book mr-2 text-violet-400"></i>Daftar Mata Kuliah
            </h1>
            <p class="text-sm text-slate-500 mt-1">Kelola data mata kuliah dan kurikulum akademik</p>
        </div>
        <a href="{{ route('mata-kuliah.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-violet-600 to-purple-600 hover:from-violet-500 hover:to-purple-500 text-white text-sm font-semibold rounded-xl shadow-lg shadow-violet-500/20 transition-all duration-200 hover:shadow-violet-500/40 hover:scale-[1.02]">
            <i class="bi bi-plus-lg text-sm"></i>Tambah
        </a>
    </div>

    {{-- Search & Filter --}}
    <div class="backdrop-blur-xl bg-white/[0.03] border border-white/[0.06] rounded-2xl p-4">
        <form action="{{ route('mata-kuliah.index') }}" method="GET" class="flex flex-col md:flex-row gap-3 items-end">
            <div class="flex-1 w-full">
                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5 block">Pencarian</label>
                <div class="relative">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm"></i>
                    <input type="text" name="search" class="w-full pl-9 pr-4 py-2.5 bg-white/[0.04] border border-white/[0.08] rounded-xl text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:border-violet-500/50 focus:ring-1 focus:ring-violet-500/20 transition-all" placeholder="Cari nama/kode MK..." value="{{ request('search') }}">
                </div>
            </div>
            @if(auth()->user()->isSuperAdmin())
            <div class="w-full md:w-56">
                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5 block">Program Studi</label>
                <select name="prodi_id" class="w-full px-4 py-2.5 bg-white/[0.04] border border-white/[0.08] rounded-xl text-sm text-slate-200 focus:outline-none focus:border-violet-500/50 focus:ring-1 focus:ring-violet-500/20 transition-all appearance-none">
                    <option value="">Semua Prodi</option>
                    @foreach($prodi as $p)<option value="{{ $p->id }}" {{ request('prodi_id')==$p->id?'selected':'' }}>{{ $p->nama_prodi }}</option>@endforeach
                </select>
            </div>
            @endif
            <div class="w-full md:w-44">
                <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1.5 block">Semester</label>
                <select name="semester" class="w-full px-4 py-2.5 bg-white/[0.04] border border-white/[0.08] rounded-xl text-sm text-slate-200 focus:outline-none focus:border-violet-500/50 focus:ring-1 focus:ring-violet-500/20 transition-all appearance-none">
                    <option value="">Semua Semester</option>
                    @for($i=1;$i<=8;$i++)<option value="{{ $i }}" {{ request('semester')==$i?'selected':'' }}>Semester {{ $i }}</option>@endfor
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2.5 bg-violet-600 hover:bg-violet-500 text-white text-sm font-medium rounded-xl transition-all duration-200 hover:shadow-lg hover:shadow-violet-500/20">
                    <i class="bi bi-search"></i>
                </button>
                <a href="{{ route('mata-kuliah.index') }}" class="px-4 py-2.5 bg-white/[0.04] hover:bg-white/[0.08] border border-white/[0.08] text-slate-400 hover:text-slate-200 text-sm font-medium rounded-xl transition-all duration-200">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="backdrop-blur-xl bg-white/[0.03] border border-white/[0.06] rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-white/[0.06]">
                        <th class="sticky top-0 backdrop-blur-xl bg-[#0c0e14]/80 px-5 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Kode MK</th>
                        <th class="sticky top-0 backdrop-blur-xl bg-[#0c0e14]/80 px-5 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Nama Mata Kuliah</th>
                        <th class="sticky top-0 backdrop-blur-xl bg-[#0c0e14]/80 px-5 py-3.5 text-center text-xs font-semibold text-slate-400 uppercase tracking-wider">SKS</th>
                        <th class="sticky top-0 backdrop-blur-xl bg-[#0c0e14]/80 px-5 py-3.5 text-center text-xs font-semibold text-slate-400 uppercase tracking-wider">Semester</th>
                        <th class="sticky top-0 backdrop-blur-xl bg-[#0c0e14]/80 px-5 py-3.5 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Program Studi</th>
                        <th class="sticky top-0 backdrop-blur-xl bg-[#0c0e14]/80 px-5 py-3.5 text-center text-xs font-semibold text-slate-400 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody data-skeleton>
                    @for($sk=0;$sk<5;$sk++)
                    <tr class="border-b border-white/[0.04] sk-row">
                        <td class="px-5 py-4"><span class="skeleton sk-line w40"></span></td>
                        <td class="px-5 py-4"><span class="skeleton sk-line w80"></span></td>
                        <td class="px-5 py-4"><span class="skeleton sk-line w40"></span></td>
                        <td class="px-5 py-4"><span class="skeleton sk-line w40"></span></td>
                        <td class="px-5 py-4"><span class="skeleton sk-line w60"></span></td>
                        <td class="px-5 py-4"><span class="skeleton sk-btn"></span></td>
                    </tr>
                    @endfor
                </tbody>
                <tbody data-real style="display:none">
                    @forelse($mataKuliah as $mk)
                    <tr class="border-b border-white/[0.04] hover:bg-white/[0.03] transition-colors duration-150 group">
                        <td class="px-5 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-violet-500/10 text-violet-400 border border-violet-500/20">{{ $mk->kode_mk }}</span>
                        </td>
                        <td class="px-5 py-4 text-sm font-semibold text-slate-200">{{ $mk->nama_mk }}</td>
                        <td class="px-5 py-4 text-center">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-500/10 text-blue-400 text-xs font-bold">{{ $mk->sks }}</span>
                        </td>
                        <td class="px-5 py-4 text-center">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-fuchsia-500/10 text-fuchsia-400 border border-fuchsia-500/20">Sem {{ $mk->semester }}</span>
                        </td>
                        <td class="px-5 py-4 text-sm text-slate-400">{{ $mk->prodi?->nama_prodi }}</td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-center gap-1.5">
                                <a href="{{ route('mata-kuliah.edit', $mk) }}" class="p-2 rounded-lg bg-amber-500/10 text-amber-400 hover:bg-amber-500/20 hover:text-amber-300 transition-all duration-200" title="Edit">
                                    <i class="bi bi-pencil text-sm"></i>
                                </a>
                                <form action="{{ route('mata-kuliah.destroy', $mk) }}" method="POST" class="inline" onsubmit="return confirm('Hapus mata kuliah ini?')">
                                    @csrf @method('DELETE')
                                    <button class="p-2 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 hover:text-red-300 transition-all duration-200" title="Hapus">
                                        <i class="bi bi-trash text-sm"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-16 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-16 h-16 rounded-2xl bg-slate-800/50 border border-white/[0.06] flex items-center justify-center">
                                    <i class="bi bi-book text-3xl text-slate-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-slate-400">Tidak ada data mata kuliah</p>
                                    <p class="text-xs text-slate-600 mt-1">Mulai dengan menambahkan mata kuliah baru</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($mataKuliah->hasPages())
        <div class="px-5 py-4 border-t border-white/[0.06] flex justify-center">
            {{ $mataKuliah->links() }}
        </div>
        @endif
    </div>
</div>
@push('styles')
<style>
.pagination { gap: 6px; }
.pagination .page-item .page-link { background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); color: #94a3b8; border-radius: 10px; padding: 6px 14px; font-size: 13px; font-weight: 500; transition: all 0.2s; }
.pagination .page-item .page-link:hover { background: rgba(255,255,255,0.08); color: #e2e8f0; border-color: rgba(255,255,255,0.12); }
.pagination .page-item.active .page-link { background: linear-gradient(135deg, #8b5cf6, #a855f7); border-color: transparent; color: #fff; box-shadow: 0 4px 12px rgba(139,92,246,0.3); }
.pagination .page-item.disabled .page-link { opacity: 0.3; }
</style>
@endpush
@endsection

@extends('layouts.app')
@section('title', 'Import Data')
@section('content')
<div class="px-4 lg:px-6 py-6 max-w-6xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-white tracking-tight flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-cyan-500/15 border border-cyan-500/20 flex items-center justify-center">
                <i class="bi bi-file-earmark-arrow-up text-cyan-400"></i>
            </div>
            Import Data Excel
        </h2>
        <p class="text-sm text-slate-400 mt-2 ml-[52px]">Import data mahasiswa, dosen, dan mata kuliah dari file Excel</p>
    </div>

    @if(session('import_errors'))
    <div class="mb-6 px-4 py-4 rounded-xl bg-amber-500/10 border border-amber-500/20">
        <div class="flex items-start gap-3">
            <i class="bi bi-exclamation-triangle text-amber-400 mt-0.5"></i>
            <div class="flex-1">
                <p class="text-sm font-semibold text-amber-400 mb-1">Error Import:</p>
                <ul class="space-y-1">@foreach(session('import_errors') as $e)<li class="text-xs text-amber-400/80">{{ $e }}</li>@endforeach</ul>
            </div>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
        <div class="p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm hover:bg-white/[.05] transition-all flex flex-col">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-blue-500/15 border border-blue-500/20 flex items-center justify-center">
                    <i class="bi bi-people text-blue-400"></i>
                </div>
                <h3 class="text-sm font-semibold text-white">Import Mahasiswa</h3>
            </div>
            <p class="text-xs text-slate-400 mb-4 flex-1">Upload file Excel berisi data mahasiswa.</p>
            <a href="{{ route('import.template', 'mahasiswa') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-semibold hover:bg-emerald-500/20 transition-all mb-3">
                <i class="bi bi-download"></i> Download Template CSV
            </a>
            <form action="{{ route('import.mahasiswa') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="file" name="file" class="w-full px-3 py-2 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-300 text-xs file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-500/15 file:text-blue-400 focus:outline-none focus:border-blue-500/50 mb-3" accept=".xlsx,.xls,.csv" required>
                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-blue-500 text-white text-xs font-semibold hover:bg-blue-600 transition-all shadow-lg shadow-blue-500/20">
                    <i class="bi bi-upload"></i> Import Mahasiswa
                </button>
            </form>
        </div>

        <div class="p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm hover:bg-white/[.05] transition-all flex flex-col">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-violet-500/15 border border-violet-500/20 flex items-center justify-center">
                    <i class="bi bi-person-badge text-violet-400"></i>
                </div>
                <h3 class="text-sm font-semibold text-white">Import Dosen</h3>
            </div>
            <p class="text-xs text-slate-400 mb-4 flex-1">Upload file Excel berisi data dosen.</p>
            <a href="{{ route('import.template', 'dosen') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-semibold hover:bg-emerald-500/20 transition-all mb-3">
                <i class="bi bi-download"></i> Download Template CSV
            </a>
            <form action="{{ route('import.dosen') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="file" name="file" class="w-full px-3 py-2 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-300 text-xs file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-500/15 file:text-blue-400 focus:outline-none focus:border-blue-500/50 mb-3" accept=".xlsx,.xls,.csv" required>
                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-blue-500 text-white text-xs font-semibold hover:bg-blue-600 transition-all shadow-lg shadow-blue-500/20">
                    <i class="bi bi-upload"></i> Import Dosen
                </button>
            </form>
        </div>

        <div class="p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm hover:bg-white/[.05] transition-all flex flex-col">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-amber-500/15 border border-amber-500/20 flex items-center justify-center">
                    <i class="bi bi-book text-amber-400"></i>
                </div>
                <h3 class="text-sm font-semibold text-white">Import Mata Kuliah</h3>
            </div>
            <p class="text-xs text-slate-400 mb-4 flex-1">Upload file Excel berisi data mata kuliah.</p>
            <a href="{{ route('import.template', 'mata_kuliah') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-semibold hover:bg-emerald-500/20 transition-all mb-3">
                <i class="bi bi-download"></i> Download Template CSV
            </a>
            <form action="{{ route('import.mata-kuliah') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="file" name="file" class="w-full px-3 py-2 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-300 text-xs file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-500/15 file:text-blue-400 focus:outline-none focus:border-blue-500/50 mb-3" accept=".xlsx,.xls,.csv" required>
                <button type="submit" class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-blue-500 text-white text-xs font-semibold hover:bg-blue-600 transition-all shadow-lg shadow-blue-500/20">
                    <i class="bi bi-upload"></i> Import Mata Kuliah
                </button>
            </form>
        </div>
    </div>

    <div class="p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm">
        <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3 flex items-center gap-2">
            <div class="w-6 h-6 rounded-lg bg-blue-500/15 border border-blue-500/20 flex items-center justify-center">
                <i class="bi bi-info-circle text-blue-400 text-xs"></i>
            </div>
            Petunjuk Import
        </h3>
        <ol class="space-y-2 text-xs text-slate-400 ml-8 list-decimal">
            <li>Download template CSV terlebih dahulu</li>
            <li>Isi data sesuai format kolom yang tersedia</li>
            <li>Kode Prodi harus sesuai dengan data prodi yang ada (contoh: TI, MI, AK)</li>
            <li>Email harus unik dan belum terdaftar di sistem</li>
            <li>Upload file dan klik tombol Import</li>
        </ol>
    </div>
</div>
@endsection

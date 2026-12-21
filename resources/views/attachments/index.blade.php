@extends('layouts.app')
@section('title', 'Lampiran RPS - ' . ($rps->mataKuliah?->nama_mk ?? 'RPS'))
@section('content')
<div class="px-4 lg:px-6 py-6 max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-white tracking-tight flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-teal-500/15 border border-teal-500/20 flex items-center justify-center">
                    <i class="bi bi-paperclip text-teal-400"></i>
                </div>
                Lampiran RPS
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
        <form action="{{ route('attachments.store', $rps) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-5">
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">File</label>
                    <div class="border-2 border-dashed border-white/[.08] rounded-xl p-4 text-center hover:border-white/[.15] transition-colors cursor-pointer relative" id="drop-zone" onclick="document.getElementById('file-input').click()">
                        <i class="bi bi-cloud-arrow-up text-2xl text-slate-600 mb-1"></i>
                        <p class="text-xs text-slate-500 mb-2">Drag & drop atau klik untuk memilih file</p>
                        <input type="file" name="file" class="absolute inset-0 opacity-0 cursor-pointer @error('file') border-red-500 @enderror" id="file-input" required>
                    </div>
                    @error('file')<p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>@enderror
                    <p class="text-[11px] text-slate-600 mt-1.5">Maks 10MB. Format: PDF, DOC, PPT, XLS, JPG, PNG, ZIP</p>
                </div>
                <div class="md:col-span-4">
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Kategori</label>
                    <select name="kategori" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all @error('kategori') border-red-500/50 @enderror" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="sap">SAP</option>
                        <option value="modul">Modul</option>
                        <option value="ppt">PPT</option>
                        <option value="kontrak">Kontrak Kuliah</option>
                        <option value="rubrik">Rubrik Penilaian</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                    @error('kategori')<p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-3">
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-blue-500 text-white text-sm font-semibold hover:bg-blue-600 transition-all shadow-lg shadow-blue-500/20">
                        <i class="bi bi-upload"></i> Upload
                    </button>
                </div>
            </div>
        </form>
    </div>

    @if($attachments->isEmpty())
    <div class="flex flex-col items-center justify-center py-20 text-center">
        <div class="w-20 h-20 rounded-3xl bg-white/[.04] border border-white/[.06] flex items-center justify-center mb-4">
            <i class="bi bi-folder2-open text-4xl text-slate-600"></i>
        </div>
        <p class="text-slate-500 font-medium text-lg">Belum ada lampiran</p>
        <p class="text-sm text-slate-600 mt-1">Upload file lampiran untuk RPS ini</p>
    </div>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($attachments as $att)
        @php
            $ext = pathinfo($att->nama_file, PATHINFO_EXTENSION);
            if(in_array($ext,['pdf'])) { $icon='bi-file-earmark-pdf'; $color='text-red-400'; $bg='bg-red-500/15 border-red-500/20'; }
            elseif(in_array($ext,['doc','docx'])) { $icon='bi-file-earmark-word'; $color='text-blue-400'; $bg='bg-blue-500/15 border-blue-500/20'; }
            elseif(in_array($ext,['ppt','pptx'])) { $icon='bi-file-earmark-ppt'; $color='text-amber-400'; $bg='bg-amber-500/15 border-amber-500/20'; }
            elseif(in_array($ext,['jpg','jpeg','png'])) { $icon='bi-file-earmark-image'; $color='text-emerald-400'; $bg='bg-emerald-500/15 border-emerald-500/20'; }
            else { $icon='bi-file-earmark'; $color='text-slate-400'; $bg='bg-slate-500/15 border-slate-500/20'; }
            $kategoriLabel = ['sap'=>'SAP','modul'=>'Modul','ppt'=>'PPT','kontrak'=>'Kontrak Kuliah','rubrik'=>'Rubrik Penilaian','lainnya'=>'Lainnya'];
        @endphp
        <div class="group p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm hover:bg-white/[.05] transition-all">
            <div class="flex items-start gap-4 mb-4">
                <div class="flex-shrink-0 w-12 h-12 rounded-xl {{ $bg }} border flex items-center justify-center">
                    <i class="bi {{ $icon }} text-xl {{ $color }}"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <h6 class="text-sm font-semibold text-white truncate" title="{{ $att->nama_file }}">{{ $att->nama_file }}</h6>
                    <p class="text-xs text-slate-500 mt-0.5">{{ number_format($att->ukuran/1024, 1) }} KB &middot; <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-white/[.05] text-slate-400 border border-white/[.06]">{{ $kategoriLabel[$att->kategori] ?? $att->kategori }}</span></p>
                    <p class="text-[11px] text-slate-600 mt-1"><i class="bi bi-person me-0.5"></i>{{ $att->user->name ?? '-' }} &middot; {{ $att->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2 pt-3 border-t border-white/[.04]">
                <a href="{{ route('attachments.download', $att) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-500/10 border border-blue-500/20 text-blue-400 text-xs font-semibold hover:bg-blue-500/20 transition-all">
                    <i class="bi bi-download"></i> Download
                </a>
                @if(auth()->id() === $att->user_id || in_array(auth()->user()->role ?? '', ['super_admin','admin_prodi']))
                <form action="{{ route('attachments.destroy', $att) }}" method="POST" onsubmit="return confirm('Hapus lampiran ini?')" class="ml-auto">
                    @csrf @method('DELETE')
                    <button class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-red-500/10 border border-red-500/20 text-red-400 text-xs font-semibold hover:bg-red-500/20 transition-all">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
                @endif
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection

@extends('layouts.app')
@section('title', 'Tanda Tangan Digital')
@section('content')
<div class="px-4 lg:px-6 py-6 max-w-3xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-white tracking-tight flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-pink-500/15 border border-pink-500/20 flex items-center justify-center">
                <i class="bi bi-pen text-pink-400"></i>
            </div>
            Tanda Tangan Digital
        </h2>
        <p class="text-sm text-slate-400 mt-2 ml-[52px]">Kelola tanda tangan digital untuk dokumen RPS</p>
    </div>

    <div class="p-6 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm">
        @if($signature)
        <div class="text-center mb-8">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-4">Tanda Tangan Saat Ini</p>
            <div class="inline-block p-6 rounded-2xl bg-white/[.04] border border-white/[.06]">
                <img src="{{ Storage::url($signature->file_ttd) }}" alt="Tanda Tangan" style="max-height:100px;max-width:300px" class="mx-auto">
            </div>
            <div class="mt-4">
                <form action="{{ route('signature.destroy') }}" method="POST" class="inline" onsubmit="return confirm('Hapus tanda tangan ini?')">
                    @csrf @method('DELETE')
                    <button class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 text-xs font-semibold hover:bg-red-500/20 transition-all">
                        <i class="bi bi-trash"></i> Hapus Tanda Tangan
                    </button>
                </form>
            </div>
        </div>
        <div class="border-t border-white/[.06] pt-6">
        @else
        <div class="flex flex-col items-center justify-center py-10 text-center mb-6">
            <div class="w-16 h-16 rounded-2xl bg-white/[.04] border border-white/[.06] flex items-center justify-center mb-4">
                <i class="bi bi-pen text-3xl text-slate-600"></i>
            </div>
            <p class="text-slate-500 font-medium">Belum ada tanda tangan digital</p>
            <p class="text-sm text-slate-600 mt-1">Upload tanda tangan untuk digunakan di dokumen</p>
        </div>
        @endif

        <form action="{{ route('signature.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Upload Tanda Tangan (PNG Transparan)</label>
                <input type="file" name="file_ttd" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-500/15 file:text-blue-400 file:border file:border-blue-500/20 hover:file:bg-blue-500/25 focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all @error('file_ttd') border-red-500/50 @enderror" accept=".png" required>
                @error('file_ttd')<p class="text-xs text-red-400 mt-1.5">{{ $message }}</p>@enderror
                <p class="text-[11px] text-slate-600 mt-1.5">Format: PNG dengan background transparan. Maks 1MB.</p>
            </div>
            <div id="preview-container" class="mb-4 d-none">
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Preview</label>
                <div class="inline-block p-4 rounded-xl bg-white/[.04] border border-white/[.06]">
                    <img id="preview-img" src="" alt="Preview" style="max-height:80px">
                </div>
            </div>
            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-blue-500 text-white text-sm font-semibold hover:bg-blue-600 transition-all shadow-lg shadow-blue-500/20">
                <i class="bi bi-save"></i> Simpan Tanda Tangan
            </button>
        </form>
        @if($signature)
        </div>
        @endif
    </div>
</div>
@endsection
@push('scripts')
<script>
document.querySelector('input[name="file_ttd"]').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(ev) {
            document.getElementById('preview-img').src = ev.target.result;
            document.getElementById('preview-container').classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endpush

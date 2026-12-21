@extends('layouts.app')
@section('title', 'Buat Pengumuman')
@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-cyan-500 to-blue-600 flex items-center justify-center">
                <i class="bi bi-megaphone text-white text-lg"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-white">Buat Pengumuman</h1>
                <p class="text-sm text-gray-400">Publikasikan pengumuman baru</p>
            </div>
        </div>
        <a href="{{ route('announcements.index') }}" class="text-gray-400 hover:text-white border border-white/10 hover:border-white/20 px-4 py-2 rounded-xl text-sm transition-all flex items-center gap-2">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-6">
        <form action="{{ route('announcements.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Judul <span class="text-red-400">*</span></label>
                <input type="text" id="judul" name="judul" value="{{ old('judul') }}" required
                    class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/30 focus:outline-none transition-all @error('judul') border-red-500 @enderror">
                @error('judul')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Isi Pengumuman <span class="text-red-400">*</span></label>
                <textarea id="isi" name="isi" rows="5" required
                    class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/30 focus:outline-none transition-all resize-none @error('isi') border-red-500 @enderror">{{ old('isi') }}</textarea>
                @error('isi')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Kategori <span class="text-red-400">*</span></label>
                <select id="kategori" name="kategori" required
                    class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white focus:border-cyan-500 focus:ring-2 focus:ring-cyan-500/30 focus:outline-none transition-all appearance-none cursor-pointer @error('kategori') border-red-500 @enderror">
                    <option value="" class="bg-gray-900">-- Pilih Kategori --</option>
                    <option value="akademik" {{ old('kategori')=='akademik'?'selected':'' }} class="bg-gray-900">Akademik</option>
                    <option value="deadline" {{ old('kategori')=='deadline'?'selected':'' }} class="bg-gray-900">Deadline</option>
                    <option value="sistem" {{ old('kategori')=='sistem'?'selected':'' }} class="bg-gray-900">Sistem</option>
                    <option value="semester" {{ old('kategori')=='semester'?'selected':'' }} class="bg-gray-900">Semester</option>
                </select>
                @error('kategori')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
            </div>

            <div class="mb-5">
                <label class="relative inline-flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" id="is_pinned" name="is_pinned" value="1" {{ old('is_pinned') ? 'checked' : '' }} class="sr-only peer">
                    <div class="w-10 h-5 bg-white/10 rounded-full peer peer-checked:bg-gradient-to-r peer-checked:from-cyan-500 peer-checked:to-blue-500 transition-all duration-300 after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:w-4 after:h-4 after:transition-all peer-checked:after:translate-x-5 shadow-inner"></div>
                    <span class="text-sm text-gray-300">Sematkan di atas (Pin)</span>
                </label>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Lampiran (opsional, maks 5MB)</label>
                <label class="block cursor-pointer">
                    <div class="border-2 border-dashed border-white/20 rounded-xl p-6 text-center hover:border-cyan-500/50 hover:bg-white/5 transition-all duration-300 group">
                        <i class="bi bi-cloud-arrow-up text-3xl text-gray-500 group-hover:text-cyan-400 transition-colors"></i>
                        <p class="text-sm text-gray-400 mt-2 group-hover:text-gray-300">Klik untuk upload lampiran</p>
                    </div>
                    <input type="file" id="lampiran" name="lampiran" class="hidden">
                </label>
                @error('lampiran')<p class="text-red-400 text-xs mt-1.5">{{ $message }}</p>@enderror
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white font-semibold py-3 rounded-xl shadow-lg shadow-cyan-500/25 transition-all duration-300 hover:shadow-cyan-500/40">
                <i class="bi bi-send me-2"></i>Publikasikan
            </button>
        </form>
    </div>
</div>
@endsection

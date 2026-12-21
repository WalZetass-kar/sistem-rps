@extends('layouts.app')
@section('title', 'Tambah Dosen')
@section('content')
<div class="min-h-full">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h1 class="text-xl font-bold text-white flex items-center gap-2">
            <i class="bi bi-person-plus text-blue-400"></i> Tambah Dosen
        </h1>
        <a href="{{ route('dosen.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-400 hover:text-white transition-colors">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="mx-auto max-w-2xl">
        <div class="rounded-2xl border border-white/10 bg-white/5 p-6 sm:p-8 shadow-2xl backdrop-blur-xl">
            @if($errors->any())
                <div class="mb-6 rounded-lg border border-red-500/30 bg-red-500/10 p-4">
                    <ul class="space-y-1 text-sm text-red-300 list-disc list-inside">
                        @foreach($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('dosen.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-gray-400">NIDN <span class="text-red-400">*</span></label>
                        <input type="text" name="nidn"
                            class="w-full rounded-lg border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white placeholder-gray-500 outline-none transition-all @error('nidn') border-red-500/50 shadow-[0_0_12px_rgba(239,68,68,0.25)] @else focus:border-blue-500/50 focus:shadow-[0_0_12px_rgba(59,130,246,0.25)] @enderror"
                            value="{{ old('nidn') }}" required placeholder="Masukkan NIDN">
                        @error('nidn')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-gray-400">Nama Dosen <span class="text-red-400">*</span></label>
                        <input type="text" name="nama_dosen"
                            class="w-full rounded-lg border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white placeholder-gray-500 outline-none transition-all @error('nama_dosen') border-red-500/50 shadow-[0_0_12px_rgba(239,68,68,0.25)] @else focus:border-blue-500/50 focus:shadow-[0_0_12px_rgba(59,130,246,0.25)] @enderror"
                            value="{{ old('nama_dosen') }}" required placeholder="Masukkan nama">
                        @error('nama_dosen')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-gray-400">Gelar</label>
                        <input type="text" name="gelar"
                            class="w-full rounded-lg border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white placeholder-gray-500 outline-none transition-all focus:border-blue-500/50 focus:shadow-[0_0_12px_rgba(59,130,246,0.25)]"
                            value="{{ old('gelar') }}" placeholder="Dr., M.Kom., dll">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-gray-400">Program Studi <span class="text-red-400">*</span></label>
                        <select name="prodi_id" required
                            class="w-full rounded-lg border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white outline-none transition-all @error('prodi_id') border-red-500/50 shadow-[0_0_12px_rgba(239,68,68,0.25)] @else focus:border-blue-500/50 focus:shadow-[0_0_12px_rgba(59,130,246,0.25)] @enderror">
                            <option value="">-- Pilih Prodi --</option>
                            @foreach($prodi as $p)
                                <option value="{{ $p->id }}" {{ old('prodi_id') == $p->id ? 'selected' : '' }}>{{ $p->nama_prodi }}</option>
                            @endforeach
                        </select>
                        @error('prodi_id')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-gray-400">Email Login <span class="text-red-400">*</span></label>
                        <input type="email" name="email"
                            class="w-full rounded-lg border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white placeholder-gray-500 outline-none transition-all @error('email') border-red-500/50 shadow-[0_0_12px_rgba(239,68,68,0.25)] @else focus:border-blue-500/50 focus:shadow-[0_0_12px_rgba(59,130,246,0.25)] @enderror"
                            value="{{ old('email') }}" required placeholder="email@univ.ac.id">
                        @error('email')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-gray-400">Password <span class="text-red-400">*</span></label>
                        <input type="password" name="password"
                            class="w-full rounded-lg border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white placeholder-gray-500 outline-none transition-all @error('password') border-red-500/50 shadow-[0_0_12px_rgba(239,68,68,0.25)] @else focus:border-blue-500/50 focus:shadow-[0_0_12px_rgba(59,130,246,0.25)] @enderror"
                            required placeholder="Minimal 8 karakter">
                        @error('password')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="mt-6 flex flex-col sm:flex-row items-center gap-3">
                    <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 transition-all hover:from-blue-500 hover:to-blue-600 hover:shadow-blue-500/40">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                    <a href="{{ route('dosen.index') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-lg border border-white/10 bg-white/5 px-6 py-2.5 text-sm font-medium text-gray-300 transition-all hover:border-white/20 hover:bg-white/10 hover:text-white">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

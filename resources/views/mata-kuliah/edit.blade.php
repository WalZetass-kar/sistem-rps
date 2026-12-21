@extends('layouts.app')
@section('title', 'Edit Mata Kuliah')
@section('content')
<div class="min-h-full">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h1 class="text-xl font-bold text-white flex items-center gap-2">
            <i class="bi bi-pencil text-blue-400"></i> Edit Mata Kuliah
        </h1>
        <a href="{{ route('mata-kuliah.index') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-400 hover:text-white transition-colors">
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
            <form action="{{ route('mata-kuliah.update', $mata_kuliah) }}" method="POST">
                @csrf @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-gray-400">Kode MK</label>
                        <input type="text" name="kode_mk"
                            class="w-full rounded-lg border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white placeholder-gray-500 outline-none transition-all @error('kode_mk') border-red-500/50 shadow-[0_0_12px_rgba(239,68,68,0.25)] @else focus:border-blue-500/50 focus:shadow-[0_0_12px_rgba(59,130,246,0.25)] @enderror"
                            value="{{ old('kode_mk', $mata_kuliah->kode_mk) }}" required>
                        @error('kode_mk')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-gray-400">Nama Mata Kuliah</label>
                        <input type="text" name="nama_mk"
                            class="w-full rounded-lg border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white placeholder-gray-500 outline-none transition-all @error('nama_mk') border-red-500/50 shadow-[0_0_12px_rgba(239,68,68,0.25)] @else focus:border-blue-500/50 focus:shadow-[0_0_12px_rgba(59,130,246,0.25)] @enderror"
                            value="{{ old('nama_mk', $mata_kuliah->nama_mk) }}" required>
                        @error('nama_mk')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2 grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-gray-400">SKS</label>
                            <input type="number" name="sks"
                                class="w-full rounded-lg border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white placeholder-gray-500 outline-none transition-all @error('sks') border-red-500/50 shadow-[0_0_12px_rgba(239,68,68,0.25)] @else focus:border-blue-500/50 focus:shadow-[0_0_12px_rgba(59,130,246,0.25)] @enderror"
                                value="{{ old('sks', $mata_kuliah->sks) }}" min="1" max="6" required>
                            @error('sks')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-gray-400">Semester</label>
                            <select name="semester" required
                                class="w-full rounded-lg border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white outline-none transition-all @error('semester') border-red-500/50 shadow-[0_0_12px_rgba(239,68,68,0.25)] @else focus:border-blue-500/50 focus:shadow-[0_0_12px_rgba(59,130,246,0.25)] @enderror">
                                @for($i = 1; $i <= 8; $i++)
                                    <option value="{{ $i }}" {{ old('semester', $mata_kuliah->semester) == $i ? 'selected' : '' }}>Semester {{ $i }}</option>
                                @endfor
                            </select>
                            @error('semester')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-gray-400">Program Studi</label>
                            <select name="prodi_id" required
                                class="w-full rounded-lg border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white outline-none transition-all @error('prodi_id') border-red-500/50 shadow-[0_0_12px_rgba(239,68,68,0.25)] @else focus:border-blue-500/50 focus:shadow-[0_0_12px_rgba(59,130,246,0.25)] @enderror">
                                @foreach($prodi as $p)
                                    <option value="{{ $p->id }}" {{ old('prodi_id', $mata_kuliah->prodi_id) == $p->id ? 'selected' : '' }}>{{ $p->nama_prodi }}</option>
                                @endforeach
                            </select>
                            @error('prodi_id')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
                <div class="mt-6 flex flex-col sm:flex-row items-center gap-3">
                    <button type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-500/25 transition-all hover:from-blue-500 hover:to-blue-600 hover:shadow-blue-500/40">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                    <a href="{{ route('mata-kuliah.index') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-lg border border-white/10 bg-white/5 px-6 py-2.5 text-sm font-medium text-gray-300 transition-all hover:border-white/20 hover:bg-white/10 hover:text-white">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

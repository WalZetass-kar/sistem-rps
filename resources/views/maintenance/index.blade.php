@extends('layouts.app')
@section('title', 'Pengaturan Maintenance Mode')
@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-red-500 to-rose-600 flex items-center justify-center">
                <i class="bi bi-tools text-white text-lg"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-white">Pengaturan Maintenance Mode</h1>
                <p class="text-sm text-gray-400">Kontrol akses sistem saat pemeliharaan</p>
            </div>
        </div>
        @if($setting->is_active)
            <span class="px-4 py-2 rounded-xl text-sm font-bold bg-red-500/20 text-red-300 border border-red-500/30 animate-pulse">AKTIF</span>
        @else
            <span class="px-4 py-2 rounded-xl text-sm font-bold bg-green-500/20 text-green-300 border border-green-500/30">NONAKTIF</span>
        @endif
    </div>

    @if(session('success'))
    <div class="backdrop-blur-xl bg-green-500/10 border border-green-500/20 rounded-2xl p-4 mb-6 flex items-center gap-3">
        <div class="w-8 h-8 rounded-lg bg-green-500/20 flex items-center justify-center shrink-0">
            <i class="bi bi-check-circle text-green-400"></i>
        </div>
        <span class="text-green-300 text-sm">{{ session('success') }}</span>
    </div>
    @endif

    <div class="backdrop-blur-xl bg-amber-500/10 border border-amber-500/20 rounded-2xl p-4 mb-6 flex items-start gap-3">
        <div class="w-8 h-8 rounded-lg bg-amber-500/20 flex items-center justify-center shrink-0 mt-0.5">
            <i class="bi bi-exclamation-triangle text-amber-400 text-sm"></i>
        </div>
        <p class="text-sm text-amber-300/80">Saat maintenance aktif, semua user kecuali Super Admin tidak bisa mengakses sistem.</p>
    </div>

    <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-6">
        <form action="{{ route('maintenance.settings.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label class="relative inline-flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" id="is_active" name="is_active" value="1" {{ $setting->is_active ? 'checked' : '' }} class="sr-only peer">
                    <div class="w-14 h-7 bg-white/10 rounded-full peer peer-checked:bg-gradient-to-r peer-checked:from-red-500 peer-checked:to-rose-500 transition-all duration-300 after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:w-6 after:h-6 after:transition-all peer-checked:after:translate-x-7 shadow-inner"></div>
                    <span class="text-sm text-white font-semibold">Aktifkan Maintenance Mode</span>
                </label>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-300 mb-1.5">Pesan untuk User</label>
                <textarea id="pesan" name="pesan" rows="3" placeholder="Sistem sedang dalam pemeliharaan..."
                    class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:border-red-500 focus:ring-2 focus:ring-red-500/30 focus:outline-none transition-all resize-none">{{ old('pesan', $setting->pesan) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1.5">Jadwal Mulai</label>
                    <input type="datetime-local" id="jadwal_mulai" name="jadwal_mulai" value="{{ old('jadwal_mulai', $setting->jadwal_mulai ? \Carbon\Carbon::parse($setting->jadwal_mulai)->format('Y-m-d\TH:i') : '') }}"
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white focus:border-red-500 focus:ring-2 focus:ring-red-500/30 focus:outline-none transition-all">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-1.5">Jadwal Selesai</label>
                    <input type="datetime-local" id="jadwal_selesai" name="jadwal_selesai" value="{{ old('jadwal_selesai', $setting->jadwal_selesai ? \Carbon\Carbon::parse($setting->jadwal_selesai)->format('Y-m-d\TH:i') : '') }}"
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white focus:border-red-500 focus:ring-2 focus:ring-red-500/30 focus:outline-none transition-all">
                </div>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-500 hover:to-rose-500 text-white font-semibold py-3 rounded-xl shadow-lg shadow-red-500/25 transition-all duration-300 hover:shadow-red-500/40">
                <i class="bi bi-save me-2"></i>Simpan Pengaturan
            </button>
        </form>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Pengaturan Kampus')
@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex items-center gap-3 mb-8">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
            <i class="bi bi-gear text-white text-lg"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-white">Pengaturan Identitas Kampus</h1>
            <p class="text-sm text-gray-400">Kelola informasi profil kampus</p>
        </div>
    </div>

    <form action="{{ route('settings.campus.update') }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-6">
                    <h3 class="text-white font-semibold mb-4 flex items-center gap-2">
                        <i class="bi bi-building text-blue-400"></i> Informasi Utama
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Nama Kampus <span class="text-red-400">*</span></label>
                            <input type="text" name="nama_kampus" value="{{ old('nama_kampus', $setting->nama_kampus) }}" required
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Telepon</label>
                            <input type="text" name="telepon" value="{{ old('telepon', $setting->telepon) }}"
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Email</label>
                            <input type="email" name="email" value="{{ old('email', $setting->email) }}"
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Website</label>
                            <input type="url" name="website" value="{{ old('website', $setting->website) }}" placeholder="https://"
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Tahun Akademik Aktif</label>
                            <input type="text" name="tahun_aktif" value="{{ old('tahun_aktif', $setting->tahun_aktif) }}" placeholder="2024/2025"
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none transition-all">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Alamat</label>
                            <textarea name="alamat" rows="2"
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none transition-all resize-none">{{ old('alamat', $setting->alamat) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Nama Direktur</label>
                            <input type="text" name="nama_direktur" value="{{ old('nama_direktur', $setting->nama_direktur) }}"
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Nama Kaprodi</label>
                            <input type="text" name="nama_kaprodi" value="{{ old('nama_kaprodi', $setting->nama_kaprodi) }}"
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Header PDF</label>
                            <input type="text" name="header_pdf" value="{{ old('header_pdf', $setting->header_pdf) }}"
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1.5">Footer PDF</label>
                            <input type="text" name="footer_pdf" value="{{ old('footer_pdf', $setting->footer_pdf) }}"
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30 focus:outline-none transition-all">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 text-white font-semibold px-8 py-3 rounded-xl shadow-lg shadow-blue-500/25 transition-all duration-300 hover:shadow-blue-500/40">
                        <i class="bi bi-save me-2"></i>Simpan Pengaturan
                    </button>
                </div>
            </div>

            <div class="space-y-6">
                <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-6">
                    <h3 class="text-white font-semibold mb-4 flex items-center gap-2">
                        <i class="bi bi-image text-purple-400"></i> Logo Kampus
                    </h3>
                    @if($setting->logo)
                    <div class="mb-4 rounded-xl overflow-hidden border border-white/10 bg-white/5 p-2">
                        <img src="{{ Storage::url($setting->logo) }}" alt="Logo" class="max-h-24 mx-auto object-contain">
                    </div>
                    @endif
                    <label class="block w-full cursor-pointer">
                        <div class="border-2 border-dashed border-white/20 rounded-xl p-6 text-center hover:border-purple-500/50 hover:bg-white/5 transition-all duration-300 group">
                            <i class="bi bi-cloud-arrow-up text-3xl text-gray-500 group-hover:text-purple-400 transition-colors"></i>
                            <p class="text-sm text-gray-400 mt-2 group-hover:text-gray-300">Klik untuk upload logo</p>
                            <p class="text-xs text-gray-600 mt-1">JPG, PNG. Maks 2MB.</p>
                        </div>
                        <input type="file" name="logo" accept="image/*" class="hidden" onchange="this.nextElementSibling.querySelector('p').textContent = this.files[0]?.name || 'Klik untuk upload logo'">
                    </label>
                    @error('logo')<p class="text-red-400 text-xs mt-2">{{ $message }}</p>@enderror
                </div>

                <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl p-6">
                    <h3 class="text-white font-semibold mb-4 flex items-center gap-2">
                        <i class="bi bi-aspect-ratio text-green-400"></i> Hero Image
                    </h3>
                    @if($setting->hero_image)
                    <div class="mb-4 rounded-xl overflow-hidden border border-white/10" style="height:80px">
                        <img src="{{ Storage::url($setting->hero_image) }}" alt="Hero" class="w-full h-full object-cover">
                    </div>
                    @endif
                    <label class="block w-full cursor-pointer">
                        <div class="border-2 border-dashed border-white/20 rounded-xl p-6 text-center hover:border-green-500/50 hover:bg-white/5 transition-all duration-300 group">
                            <i class="bi bi-cloud-arrow-up text-3xl text-gray-500 group-hover:text-green-400 transition-colors"></i>
                            <p class="text-sm text-gray-400 mt-2 group-hover:text-gray-300">Klik untuk upload hero</p>
                            <p class="text-xs text-gray-600 mt-1">Background landing page. Maks 5MB. Rekomendasi: 1920x1080px.</p>
                        </div>
                        <input type="file" name="hero_image" accept="image/*" class="hidden" onchange="this.nextElementSibling.querySelector('p').textContent = this.files[0]?.name || 'Klik untuk upload hero'">
                    </label>
                    @error('hero_image')<p class="text-red-400 text-xs mt-2">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Theme Customizer')
@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex items-center gap-3 mb-8">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-pink-500 to-orange-500 flex items-center justify-center">
            <i class="bi bi-palette text-white text-lg"></i>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-white">Theme Customizer</h1>
            <p class="text-sm text-gray-400">Sesuaikan tampilan visual aplikasi</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
        <div class="lg:col-span-3 space-y-6">
            <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
                    <h3 class="text-white font-semibold flex items-center gap-2">
                        <i class="bi bi-sliders text-pink-400"></i> Pengaturan Tema
                    </h3>
                    <form action="{{ route('theme.reset') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="text-xs text-yellow-400 hover:text-yellow-300 border border-yellow-500/30 hover:border-yellow-400/50 rounded-lg px-3 py-1.5 transition-all" onclick="return confirm('Reset tema ke default?')">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Default
                        </button>
                    </form>
                </div>
                <div class="p-6">
                    <form action="{{ route('theme.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Primary Color</label>
                                <div class="relative">
                                    <input type="color" name="primary_color" id="primaryColor" value="{{ $theme->primary_color ?? '#1e40af' }}"
                                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                    <div class="flex items-center gap-3 bg-white/5 border border-white/10 rounded-xl px-4 py-3 hover:border-white/20 transition-all">
                                        <div class="w-8 h-8 rounded-lg border border-white/20 shadow-inner" id="primaryPreview" style="background:{{ $theme->primary_color ?? '#1e40af' }}"></div>
                                        <span class="text-white text-sm" id="primaryHex">{{ $theme->primary_color ?? '#1e40af' }}</span>
                                        <i class="bi bi-chevron-down text-gray-500 ml-auto text-xs"></i>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Secondary Color</label>
                                <div class="relative">
                                    <input type="color" name="secondary_color" id="secondaryColor" value="{{ $theme->secondary_color ?? '#f97316' }}"
                                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                    <div class="flex items-center gap-3 bg-white/5 border border-white/10 rounded-xl px-4 py-3 hover:border-white/20 transition-all">
                                        <div class="w-8 h-8 rounded-lg border border-white/20 shadow-inner" id="secondaryPreview" style="background:{{ $theme->secondary_color ?? '#f97316' }}"></div>
                                        <span class="text-white text-sm" id="secondaryHex">{{ $theme->secondary_color ?? '#f97316' }}</span>
                                        <i class="bi bi-chevron-down text-gray-500 ml-auto text-xs"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-300 mb-2">Font Family</label>
                            <select name="font_family" id="fontFamily"
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white focus:border-pink-500 focus:ring-2 focus:ring-pink-500/30 focus:outline-none transition-all appearance-none cursor-pointer">
                                @foreach(['Segoe UI','Roboto','Inter','Poppins'] as $font)
                                <option value="{{ $font }}" {{ ($theme->font_family ?? 'Segoe UI') == $font ? 'selected' : '' }}>{{ $font }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-300 mb-2">Dark Mode</label>
                            <div class="flex items-center gap-3">
                                <button type="button" id="darkMode" name="darkMode"
                                    class="relative w-14 h-7 rounded-full transition-all duration-300 {{ $theme->dark_mode ? 'bg-gradient-to-r from-pink-500 to-orange-500' : 'bg-white/10' }}"
                                    onclick="this.classList.toggle('bg-gradient-to-r');this.classList.toggle('from-pink-500');this.classList.toggle('to-orange-500');this.classList.toggle('bg-white/10');this.querySelector('input').checked = !this.querySelector('input').checked;">
                                    <input type="checkbox" name="dark_mode" value="1" {{ $theme->dark_mode ? 'checked' : '' }} class="hidden">
                                    <span class="absolute top-0.5 left-0.5 w-6 h-6 bg-white rounded-full shadow-lg transition-transform duration-300 {{ $theme->dark_mode ? 'translate-x-7' : '' }}"></span>
                                </button>
                                <span class="text-sm text-gray-400">{{ $theme->dark_mode ? 'Aktif' : 'Nonaktif' }}</span>
                            </div>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-300 mb-2">Footer Text</label>
                            <input type="text" name="footer_text" value="{{ $theme->footer_text }}" placeholder="© {{ date('Y') }} Sistem RPS"
                                class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-white placeholder-gray-500 focus:border-pink-500 focus:ring-2 focus:ring-pink-500/30 focus:outline-none transition-all">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Logo</label>
                                <label class="block cursor-pointer">
                                    <div class="border-2 border-dashed border-white/20 rounded-xl p-4 text-center hover:border-pink-500/50 hover:bg-white/5 transition-all duration-300 group">
                                        <i class="bi bi-cloud-arrow-up text-2xl text-gray-500 group-hover:text-pink-400 transition-colors"></i>
                                        <p class="text-xs text-gray-400 mt-1 group-hover:text-gray-300">Upload Logo</p>
                                    </div>
                                    <input type="file" name="logo" accept="image/*" class="hidden">
                                </label>
                                @if($theme->logo)
                                <img src="{{ Storage::url($theme->logo) }}" class="mt-2 h-10 object-contain">
                                @endif
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-300 mb-2">Favicon</label>
                                <label class="block cursor-pointer">
                                    <div class="border-2 border-dashed border-white/20 rounded-xl p-4 text-center hover:border-orange-500/50 hover:bg-white/5 transition-all duration-300 group">
                                        <i class="bi bi-cloud-arrow-up text-2xl text-gray-500 group-hover:text-orange-400 transition-colors"></i>
                                        <p class="text-xs text-gray-400 mt-1 group-hover:text-gray-300">Upload Favicon</p>
                                    </div>
                                    <input type="file" name="favicon" accept="image/*" class="hidden">
                                </label>
                                @if($theme->favicon)
                                <img src="{{ Storage::url($theme->favicon) }}" class="mt-2 h-8 object-contain">
                                @endif
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-gradient-to-r from-pink-600 to-orange-600 hover:from-pink-500 hover:to-orange-500 text-white font-semibold py-3 rounded-xl shadow-lg shadow-pink-500/25 transition-all duration-300 hover:shadow-pink-500/40">
                            <i class="bi bi-check-lg me-2"></i>Simpan Tema
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="backdrop-blur-xl bg-white/5 border border-white/10 rounded-2xl overflow-hidden sticky top-6">
                <div class="px-6 py-4 border-b border-white/10">
                    <h3 class="text-white font-semibold flex items-center gap-2">
                        <i class="bi bi-eye text-green-400"></i> Live Preview
                    </h3>
                </div>
                <div class="p-6" id="previewPanel">
                    <div id="previewSidebar" style="background:{{ $theme->primary_color ?? '#1e40af' }};border-radius:12px;padding:1rem;color:#fff;margin-bottom:1rem;transition:all .3s">
                        <div class="flex items-center gap-2 mb-3">
                            <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center">
                                <i class="bi bi-grid-1x2 text-sm"></i>
                            </div>
                            <span class="font-semibold text-sm">Sidebar Preview</span>
                        </div>
                        <div class="border-l-3 border-l-4 rounded-r-lg py-1.5 px-3 text-sm mb-1" id="sidebarActive" style="border-color:{{ $theme->secondary_color ?? '#f97316' }};background:rgba(255,255,255,0.1)">
                            Menu Item Active
                        </div>
                        <div class="py-1.5 px-3 text-sm opacity-60">Menu Item</div>
                    </div>
                    <div class="flex gap-2 mb-4" id="previewButton">
                        <button class="px-4 py-2 rounded-lg text-white text-sm font-medium transition-all" id="btnPreviewPrimary" style="background:{{ $theme->primary_color ?? '#1e40af' }}">Primary</button>
                        <button class="px-4 py-2 rounded-lg text-white text-sm font-medium transition-all" id="btnPreviewSecondary" style="background:{{ $theme->secondary_color ?? '#f97316' }}">Secondary</button>
                    </div>
                    <p id="previewText" class="text-sm text-gray-300 leading-relaxed" style="font-family:{{ $theme->font_family ?? 'Segoe UI' }}">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Preview teks dengan font yang dipilih.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const pc = document.getElementById('primaryColor');
const sc = document.getElementById('secondaryColor');

pc.addEventListener('input', function(e) {
    document.getElementById('previewSidebar').style.background = e.target.value;
    document.getElementById('btnPreviewPrimary').style.background = e.target.value;
    document.getElementById('primaryPreview').style.background = e.target.value;
    document.getElementById('primaryHex').textContent = e.target.value;
});
sc.addEventListener('input', function(e) {
    document.getElementById('sidebarActive').style.borderColor = e.target.value;
    document.getElementById('btnPreviewSecondary').style.background = e.target.value;
    document.getElementById('secondaryPreview').style.background = e.target.value;
    document.getElementById('secondaryHex').textContent = e.target.value;
});
document.getElementById('fontFamily').addEventListener('change', function(e) {
    document.getElementById('previewText').style.fontFamily = e.target.value;
});
</script>
@endpush

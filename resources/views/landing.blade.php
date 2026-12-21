<!DOCTYPE html>
<html lang="id" x-data="{ mobileMenu: false }">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $setting->nama_kampus ?? 'Sistem RPS' }} — Sistem RPS</title>
  <meta name="description" content="Sistem Informasi Rencana Pembelajaran Semester {{ $setting->nama_kampus ?? 'Sistem RPS' }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { 'inter': ['Inter', 'sans-serif'] },
          colors: {
            dark: { 50:'#f8fafc',100:'#f1f5f9',200:'#e2e8f0',300:'#cbd5e1',400:'#94a3b8',500:'#64748b',600:'#475569',700:'#334155',800:'#1e293b',900:'#0f172a',950:'#020617' }
          }
        }
      }
    }
  </script>
  <style>
    [x-cloak] { display: none !important; }
    html { scroll-behavior: smooth; }
    body { font-family: 'Inter', sans-serif; }

    /* Animated gradient mesh background */
    .gradient-mesh {
      background:
        radial-gradient(ellipse 80% 50% at 20% 40%, rgba(99, 102, 241, 0.4), transparent),
        radial-gradient(ellipse 60% 60% at 80% 20%, rgba(139, 92, 246, 0.35), transparent),
        radial-gradient(ellipse 50% 80% at 60% 80%, rgba(14, 165, 233, 0.3), transparent),
        radial-gradient(ellipse 70% 40% at 10% 90%, rgba(236, 72, 153, 0.25), transparent),
        #020617;
      background-size: 200% 200%;
      animation: meshMove 20s ease-in-out infinite alternate;
    }
    @keyframes meshMove {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    /* Gradient text */
    .gradient-text {
      background: linear-gradient(135deg, #818cf8, #c084fc, #38bdf8);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    /* Animated gradient border for CTA */
    .gradient-border {
      position: relative;
      background: transparent;
      z-index: 1;
    }
    .gradient-border::before {
      content: '';
      position: absolute;
      inset: -2px;
      border-radius: inherit;
      background: linear-gradient(135deg, #818cf8, #c084fc, #38bdf8, #818cf8);
      background-size: 300% 300%;
      animation: borderGlow 3s ease infinite;
      z-index: -1;
    }
    .gradient-border::after {
      content: '';
      position: absolute;
      inset: 0;
      border-radius: inherit;
      background: #0f172a;
      z-index: -1;
    }
    @keyframes borderGlow {
      0%, 100% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
    }

    /* Glass morphism */
    .glass {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* Scroll animations */
    .fade-up {
      opacity: 1;
      transform: translateY(0);
      transition: opacity 0.7s ease, transform 0.7s ease;
    }
    .fade-up.pre-animate {
      opacity: 0;
      transform: translateY(30px);
    }

    /* Counter animation */
    .counter-value {
      font-variant-numeric: tabular-nums;
    }

    /* Bento grid */
    .bento-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      grid-template-rows: auto auto;
      gap: 1rem;
    }
    .bento-item:nth-child(1) { grid-column: span 2; }
    .bento-item:nth-child(4) { grid-column: span 2; }
    @media (max-width: 768px) {
      .bento-grid {
        grid-template-columns: 1fr;
      }
      .bento-item:nth-child(1),
      .bento-item:nth-child(4) { grid-column: span 1; }
    }

    /* Skeleton loading */
    .sk {
      background: linear-gradient(90deg, rgba(255,255,255,.05) 25%, rgba(255,255,255,.1) 50%, rgba(255,255,255,.05) 75%);
      background-size: 200% 100%;
      animation: skeleton 1.4s infinite;
      border-radius: 6px;
    }
    @keyframes skeleton {
      0% { background-position: 200% 0; }
      100% { background-position: -200% 0; }
    }
  </style>
</head>
<body class="bg-dark-950 text-white font-inter">

  {{-- ═══ NAVBAR ═══ --}}
  <nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300"
       x-data="{ scrolled: false }"
       x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 50)"
       :class="scrolled ? 'bg-dark-950/90 backdrop-blur-xl border-b border-white/10 shadow-2xl' : ''">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16 lg:h-20">
        <a href="{{ route('landing') }}" class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-500 flex items-center justify-center overflow-hidden">
            @if($setting->logo)
              <img src="{{ Storage::url($setting->logo) }}" alt="Logo" class="w-full h-full object-cover">
            @else
              <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3.001zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0z"/>
              </svg>
            @endif
          </div>
          <div class="hidden sm:block">
            <div class="text-white font-bold text-sm leading-tight">{{ $setting->nama_kampus ?? 'Sistem RPS' }}</div>
            <div class="text-white/40 text-xs">Sistem Informasi RPS</div>
          </div>
        </a>

        <div class="hidden lg:flex items-center gap-1">
          <a href="#search-section" class="px-4 py-2 text-sm text-white/70 hover:text-white transition-colors rounded-lg hover:bg-white/5">Cari RPS</a>
          <a href="#features" class="px-4 py-2 text-sm text-white/70 hover:text-white transition-colors rounded-lg hover:bg-white/5">Fitur</a>
          <a href="#stats" class="px-4 py-2 text-sm text-white/70 hover:text-white transition-colors rounded-lg hover:bg-white/5">Statistik</a>
          <a href="#faq" class="px-4 py-2 text-sm text-white/70 hover:text-white transition-colors rounded-lg hover:bg-white/5">FAQ</a>
          @auth
            <a href="{{ route('dashboard') }}" class="ml-4 px-5 py-2.5 bg-gradient-to-r from-indigo-500 to-purple-500 hover:from-indigo-600 hover:to-purple-600 text-white text-sm font-semibold rounded-xl transition-all duration-200 shadow-lg shadow-indigo-500/25">
              Dashboard
            </a>
          @endauth
        </div>

        <button @click="mobileMenu = !mobileMenu" class="lg:hidden p-2 text-white/70 hover:text-white">
          <svg x-show="!mobileMenu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
          <svg x-show="mobileMenu" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>
    </div>

    <div x-show="mobileMenu" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2" class="lg:hidden bg-dark-900/95 backdrop-blur-xl border-t border-white/10">
      <div class="px-4 py-4 space-y-2">
        <a href="#search-section" @click="mobileMenu = false" class="block px-4 py-3 text-white/70 hover:text-white hover:bg-white/5 rounded-xl transition-colors">Cari RPS</a>
        <a href="#features" @click="mobileMenu = false" class="block px-4 py-3 text-white/70 hover:text-white hover:bg-white/5 rounded-xl transition-colors">Fitur</a>
        <a href="#stats" @click="mobileMenu = false" class="block px-4 py-3 text-white/70 hover:text-white hover:bg-white/5 rounded-xl transition-colors">Statistik</a>
        <a href="#faq" @click="mobileMenu = false" class="block px-4 py-3 text-white/70 hover:text-white hover:bg-white/5 rounded-xl transition-colors">FAQ</a>
        @auth
          <a href="{{ route('dashboard') }}" class="block px-4 py-3 bg-gradient-to-r from-indigo-500 to-purple-500 text-white text-center font-semibold rounded-xl mt-2">Dashboard</a>
        @endauth
      </div>
    </div>
  </nav>

  {{-- ═══ HERO SECTION ═══ --}}
  <section class="relative min-h-screen flex items-center overflow-hidden">
    {{-- Background: gradient mesh + campus image overlay --}}
    <div class="absolute inset-0">
      <div class="absolute inset-0 bg-gradient-to-br from-dark-950 via-dark-900 to-dark-950"></div>
      @if($setting->hero_image)
        <img src="{{ Storage::url($setting->hero_image) }}" alt="Campus" class="absolute inset-0 w-full h-full object-cover opacity-20">
      @else
        <img src="https://images.unsplash.com/photo-1562774053-701939374585?w=1920&q=80" alt="Kampus" class="absolute inset-0 w-full h-full object-cover opacity-15">
      @endif
      <div class="absolute inset-0 bg-gradient-to-t from-dark-950 via-dark-950/60 to-dark-950/40"></div>
      <div class="absolute inset-0 bg-gradient-to-r from-indigo-900/30 via-transparent to-purple-900/30"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-32 pb-20 relative z-10 w-full">
      <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center min-h-[calc(100vh-10rem)]">

        <div>
          <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass text-sm text-white/80 mb-8">
            <span class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></span>
            {{ $setting->tahun_aktif ? 'T.A. '.$setting->tahun_aktif : 'Sistem Informasi Akademik' }}
          </div>

          <h1 class="text-4xl sm:text-5xl lg:text-7xl font-black leading-[1.05] mb-6">
            <span class="gradient-text">Rencana Pembelajaran</span><br>
            <span class="text-white">Semester Digital</span>
          </h1>

          <p class="text-lg text-white/60 max-w-xl mb-10 leading-relaxed">
            Akses, unduh, dan kelola RPS kapan saja dan di mana saja. Platform modern untuk pengelolaan dokumen akademik yang efisien.
          </p>

          <div class="flex flex-col sm:flex-row gap-4 mb-12">
            <a href="#search-section" class="gradient-border inline-flex items-center justify-center gap-2 px-8 py-4 rounded-2xl text-white font-bold text-lg transition-transform hover:scale-105">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
              Cari RPS
            </a>
            @guest
              <a href="{{ route('login') }}" class="hidden inline-flex items-center justify-center gap-2 px-8 py-4 rounded-2xl bg-white/5 border border-white/10 text-white font-semibold text-lg hover:bg-white/10 transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                Masuk ke Sistem
              </a>
            @endguest
          </div>

          <div class="grid grid-cols-3 gap-4 max-w-md">
            <div class="glass rounded-2xl p-4 text-center">
              <div class="text-2xl font-black text-white" x-data="counter({{ $stats['total_rps'] }})" x-init="start()" x-text="count" x-cloak>0</div>
              <div class="text-xs text-white/40 uppercase tracking-wider mt-1">RPS Aktif</div>
            </div>
            <div class="glass rounded-2xl p-4 text-center">
              <div class="text-2xl font-black text-white" x-data="counter({{ $stats['total_prodi'] }})" x-init="start()" x-text="count" x-cloak>0</div>
              <div class="text-xs text-white/40 uppercase tracking-wider mt-1">Prodi</div>
            </div>
            <div class="glass rounded-2xl p-4 text-center">
              <div class="text-2xl font-black text-white" x-data="counter({{ $stats['total_dosen'] }})" x-init="start()" x-text="count" x-cloak>0</div>
              <div class="text-xs text-white/40 uppercase tracking-wider mt-1">Dosen</div>
            </div>
          </div>
        </div>

        <div class="hidden lg:block">
          <div class="glass rounded-3xl p-6 relative">
            <div class="flex items-center gap-2 mb-6">
              <div class="flex gap-1.5">
                <div class="w-3 h-3 rounded-full bg-red-400"></div>
                <div class="w-3 h-3 rounded-full bg-amber-400"></div>
                <div class="w-3 h-3 rounded-full bg-emerald-400"></div>
              </div>
              <span class="text-xs text-white/40 ml-2">RPS Terbaru — Disetujui</span>
            </div>

            @php
              $preview = \App\Models\Rps::where('status','disetujui')->with(['mataKuliah','dosen','prodi'])->latest()->take(4)->get();
            @endphp

            <div class="space-y-3">
              @forelse($preview as $p)
                <div class="flex items-center gap-4 p-4 rounded-2xl bg-white/5 hover:bg-white/10 transition-colors group">
                  <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500/20 to-purple-500/20 border border-white/10 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                  </div>
                  <div class="flex-1 min-w-0">
                    <div class="text-white font-semibold text-sm truncate">{{ $p->mataKuliah?->nama_mk }}</div>
                    <div class="text-white/40 text-xs">{{ $p->dosen?->nama_dosen }} · Sem {{ $p->semester }}</div>
                  </div>
                  <div class="px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-medium flex-shrink-0">
                    Disetujui
                  </div>
                </div>
              @empty
                <div class="text-center py-8 text-white/30 text-sm">Belum ada RPS disetujui</div>
              @endforelse
            </div>

            <div class="mt-6 text-center">
              <a href="#search-section" class="text-sm text-white/40 hover:text-white/70 transition-colors">
                Lihat semua RPS →
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
      <a href="#search-section" class="text-white/30 hover:text-white/60 transition-colors">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
      </a>
    </div>
  </section>

  {{-- ═══ SEARCH SECTION ═══ --}}
  <section id="search-section" class="py-24 lg:py-32 bg-dark-950 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div x-data class="text-center mb-12 fade-up">
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 text-sm font-medium mb-6">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          Pencarian RPS
        </div>
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white mb-4">Temukan RPS Anda</h2>
        <p class="text-lg text-white/50 max-w-2xl mx-auto">Cari Rencana Pembelajaran Semester berdasarkan mata kuliah, dosen, atau program studi</p>
      </div>

      <div x-data class="glass rounded-3xl p-6 lg:p-8 max-w-5xl mx-auto mb-8 fade-up">
        <form action="{{ route('landing') }}#search-section" method="GET">
          <div class="relative mb-6">
            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
              <svg class="w-5 h-5 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama mata kuliah, kode MK, atau nama dosen..." class="w-full pl-14 pr-32 py-5 bg-white/5 border border-white/10 rounded-2xl text-white placeholder-white/30 focus:outline-none focus:border-indigo-500/50 focus:ring-2 focus:ring-indigo-500/20 transition-all text-lg">
            <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 px-6 py-3 bg-gradient-to-r from-indigo-500 to-purple-500 hover:from-indigo-600 hover:to-purple-600 text-white font-semibold rounded-xl transition-all duration-200 shadow-lg shadow-indigo-500/25">
              Cari
            </button>
          </div>

          <div class="grid grid-cols-2 lg:grid-cols-5 gap-3">
            <select name="prodi_id" class="col-span-2 lg:col-span-1 px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white/70 focus:outline-none focus:border-indigo-500/50 transition-all text-sm appearance-none cursor-pointer">
              <option value="" class="bg-dark-900">Semua Prodi</option>
              @foreach($prodi as $p)
                <option value="{{ $p->id }}" {{ request('prodi_id')==$p->id?'selected':'' }} class="bg-dark-900">{{ $p->nama_prodi }}</option>
              @endforeach
            </select>
            <select name="semester" class="px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white/70 focus:outline-none focus:border-indigo-500/50 transition-all text-sm appearance-none cursor-pointer">
              <option value="" class="bg-dark-900">Semua Semester</option>
              @for($i=1;$i<=8;$i++)
                <option value="{{ $i }}" {{ request('semester')==$i?'selected':'' }} class="bg-dark-900">Semester {{ $i }}</option>
              @endfor
            </select>
            <select name="tahun_akademik" class="px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white/70 focus:outline-none focus:border-indigo-500/50 transition-all text-sm appearance-none cursor-pointer">
              <option value="" class="bg-dark-900">Semua Tahun</option>
              @foreach($tahunList as $t)
                <option value="{{ $t }}" {{ request('tahun_akademik')==$t?'selected':'' }} class="bg-dark-900">{{ $t }}</option>
              @endforeach
            </select>
            <select name="dosen_id" class="px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white/70 focus:outline-none focus:border-indigo-500/50 transition-all text-sm appearance-none cursor-pointer">
              <option value="" class="bg-dark-900">Semua Dosen</option>
              @foreach($dosen as $d)
                <option value="{{ $d->id }}" {{ request('dosen_id')==$d->id?'selected':'' }} class="bg-dark-900">{{ $d->nama_dosen }}</option>
              @endforeach
            </select>
            @if($hasFilter)
              <a href="{{ route('landing') }}#search-section" class="px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white/50 hover:text-white hover:bg-white/10 transition-all text-sm text-center font-medium">
                Reset
              </a>
            @endif
          </div>
        </form>
      </div>

      @if($hasFilter)
        @if($rps->count())
          <div class="flex items-center justify-between mb-6 max-w-5xl mx-auto">
            <span class="text-white/40 text-sm">{{ $rps->total() }} RPS ditemukan</span>
          </div>

          <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4 max-w-5xl mx-auto">
            @foreach($rps as $r)
              <div class="fade-up" style="transition-delay: {{ $loop->index * 80 }}ms">
                <div class="glass rounded-2xl overflow-hidden hover:border-indigo-500/30 transition-all duration-300 group h-full flex flex-col">
                  <div class="bg-gradient-to-r from-indigo-500/20 to-purple-500/20 px-5 py-3 flex items-center justify-between border-b border-white/5">
                    <span class="text-sm font-semibold text-indigo-300">{{ $r->prodi?->kode_prodi ?? $r->prodi?->nama_prodi }}</span>
                    <span class="px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-medium">
                      <svg class="w-3 h-3 inline mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                      Disetujui
                    </span>
                  </div>
                  <div class="p-5 flex-1 flex flex-col">
                    <h3 class="text-white font-bold text-lg mb-3 group-hover:text-indigo-300 transition-colors">{{ $r->mataKuliah?->nama_mk }}</h3>
                    <div class="space-y-2 mb-4 flex-1">
                      <div class="flex items-center gap-2 text-white/50 text-sm">
                        <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                        {{ $r->mataKuliah?->kode_mk }} · {{ $r->mataKuliah?->sks }} SKS
                      </div>
                      <div class="flex items-center gap-2 text-white/50 text-sm">
                        <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        {{ $r->dosen?->nama_dosen }}
                      </div>
                      <div class="flex items-center gap-2 text-white/50 text-sm">
                        <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        {{ $r->prodi?->nama_prodi }}
                      </div>
                      <div class="flex items-center gap-2 text-white/50 text-sm">
                        <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        {{ $r->tahun_akademik }} · Sem {{ $r->semester }}
                      </div>
                    </div>
                    <div class="flex gap-2">
                      @auth
                        <a href="{{ route('rps.show', $r) }}" class="flex-1 px-4 py-2.5 bg-white/5 hover:bg-white/10 border border-white/10 text-white text-sm font-medium rounded-xl text-center transition-all">
                          Detail
                        </a>
                        <a href="{{ route('export.rps.pdf', $r) }}" class="flex-1 px-4 py-2.5 bg-gradient-to-r from-red-500/20 to-pink-500/20 hover:from-red-500/30 hover:to-pink-500/30 border border-red-500/20 text-red-300 text-sm font-medium rounded-xl text-center transition-all">
                          PDF
                        </a>
                      @else
                        <a href="{{ route('login') }}" class="flex-1 px-4 py-2.5 bg-white/5 hover:bg-indigo-500/20 border border-white/10 hover:border-indigo-500/30 text-white/50 hover:text-indigo-300 text-sm font-medium rounded-xl text-center transition-all">
                          <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                          Login untuk Download
                        </a>
                      @endauth
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>

          <div class="mt-10 flex justify-center">{{ $rps->links() }}</div>
        @else
          <div class="glass rounded-2xl p-12 text-center max-w-2xl mx-auto">
            <svg class="w-16 h-16 mx-auto text-white/10 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
            <h3 class="text-white font-bold text-xl mb-2">Tidak ada RPS ditemukan</h3>
            <p class="text-white/40">Coba ubah kata kunci atau filter pencarian Anda.</p>
          </div>
        @endif
      @else
        <div class="glass rounded-2xl p-12 text-center max-w-2xl mx-auto">
          <svg class="w-16 h-16 mx-auto text-white/10 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
          <p class="text-white/40">Masukkan kata kunci atau pilih filter untuk mencari RPS.</p>
        </div>
      @endif
    </div>
  </section>

  {{-- ═══ FEATURES SECTION ═══ --}}
  <section id="features" class="py-24 lg:py-32 bg-dark-900 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-indigo-500/5 via-transparent to-transparent"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
      <div class="text-center mb-16 fade-up">
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-purple-500/10 border border-purple-500/20 text-purple-400 text-sm font-medium mb-6">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
          Fitur Unggulan
        </div>
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white mb-4">Semua yang Anda Butuhkan</h2>
        <p class="text-lg text-white/50 max-w-2xl mx-auto">Platform lengkap untuk pengelolaan Rencana Pembelajaran Semester yang modern dan terintegrasi</p>
      </div>

      @php $feats = [
        ['icon'=>'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z','title'=>'Digitalisasi Dokumen RPS','desc'=>'Semua dokumen RPS tersimpan digital, terstruktur, dan mudah diakses kapan saja tanpa perlu arsip fisik.','color'=>'from-indigo-500 to-blue-500','wide'=>true],
        ['icon'=>'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z','title'=>'Pencarian Cepat','desc'=>'Cari RPS berdasarkan mata kuliah, dosen, prodi, atau tahun akademik dalam hitungan detik.','color'=>'from-emerald-500 to-teal-500'],
        ['icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4','title'=>'Validasi Berjenjang','desc'=>'Alur validasi: Dosen → Admin Prodi → Super Admin memastikan kualitas setiap RPS.','color'=>'from-amber-500 to-orange-500'],
        ['icon'=>'M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4','title'=>'Arsip Semester','desc'=>'Riwayat RPS setiap semester tersimpan rapi. Dosen dapat menduplikasi sebagai template.','color'=>'from-violet-500 to-purple-500'],
        ['icon'=>'M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z','title'=>'Download PDF Resmi','desc'=>'Unduh RPS dalam format PDF resmi lengkap dengan kop dan nomor dokumen.','color'=>'from-red-500 to-pink-500'],
        ['icon'=>'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z','title'=>'Keamanan Data','desc'=>'Sistem berbasis role dengan hak akses yang tepat untuk setiap pengguna.','color'=>'from-cyan-500 to-blue-500'],
      ]; @endphp

      <div class="bento-grid">
        @foreach($feats as $i => $f)
          <div class="bento-item fade-up" style="transition-delay: {{ $i * 100 }}ms">
            <div class="glass rounded-2xl p-6 lg:p-8 h-full hover:border-white/20 transition-all duration-300 group relative overflow-hidden min-h-[180px]">
              <div class="absolute inset-0 bg-gradient-to-br {{ $f['color'] }} opacity-0 group-hover:opacity-5 transition-opacity duration-500"></div>
              <div class="relative z-10">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br {{ $f['color'] }} flex items-center justify-center mb-4 shadow-lg">
                  <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $f['icon'] }}"/></svg>
                </div>
                <h3 class="text-white font-bold text-lg mb-2">{{ $f['title'] }}</h3>
                <p class="text-white/50 text-sm leading-relaxed">{{ $f['desc'] }}</p>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ═══ STATS SECTION ═══ --}}
  <section id="stats" class="py-24 lg:py-32 bg-dark-950 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/10 via-purple-500/5 to-transparent"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
      <div class="text-center mb-16 fade-up">
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-sky-500/10 border border-sky-500/20 text-sky-400 text-sm font-medium mb-6">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
          Statistik Sistem
        </div>
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white mb-4">Data Terkini</h2>
        <p class="text-lg text-white/50">{{ $setting->nama_kampus ?? 'Sistem RPS' }}</p>
      </div>

      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 max-w-5xl mx-auto">
        <div class="glass rounded-2xl p-6 text-center hover:border-indigo-500/30 transition-all duration-300 fade-up" style="transition-delay: 0ms">
          <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-indigo-500/20 to-blue-500/20 border border-indigo-500/20 flex items-center justify-center">
            <svg class="w-7 h-7 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
          </div>
          <div class="text-3xl lg:text-4xl font-black text-white counter-value" x-data="counter({{ $stats['total_rps'] }})" x-init="start()" x-text="count" x-cloak>0</div>
          <div class="text-sm text-white/40 mt-2 uppercase tracking-wider">Total RPS</div>
        </div>
        <div class="glass rounded-2xl p-6 text-center hover:border-purple-500/30 transition-all duration-300 fade-up" style="transition-delay: 100ms">
          <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-purple-500/20 to-pink-500/20 border border-purple-500/20 flex items-center justify-center">
            <svg class="w-7 h-7 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
          </div>
          <div class="text-3xl lg:text-4xl font-black text-white counter-value" x-data="counter({{ $stats['total_prodi'] }})" x-init="start()" x-text="count" x-cloak>0</div>
          <div class="text-sm text-white/40 mt-2 uppercase tracking-wider">Program Studi</div>
        </div>
        <div class="glass rounded-2xl p-6 text-center hover:border-cyan-500/30 transition-all duration-300 fade-up" style="transition-delay: 200ms">
          <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-cyan-500/20 to-teal-500/20 border border-cyan-500/20 flex items-center justify-center">
            <svg class="w-7 h-7 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
          </div>
          <div class="text-3xl lg:text-4xl font-black text-white counter-value" x-data="counter({{ $stats['total_dosen'] }})" x-init="start()" x-text="count" x-cloak>0</div>
          <div class="text-sm text-white/40 mt-2 uppercase tracking-wider">Dosen Aktif</div>
        </div>
        <div class="glass rounded-2xl p-6 text-center hover:border-emerald-500/30 transition-all duration-300 fade-up" style="transition-delay: 300ms">
          <div class="w-14 h-14 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-emerald-500/20 to-green-500/20 border border-emerald-500/20 flex items-center justify-center">
            <svg class="w-7 h-7 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
          </div>
          <div class="text-3xl lg:text-4xl font-black text-white counter-value" x-data="counter({{ $stats['total_mk'] }})" x-init="start()" x-text="count" x-cloak>0</div>
          <div class="text-sm text-white/40 mt-2 uppercase tracking-wider">Mata Kuliah</div>
        </div>
      </div>
    </div>
  </section>

  {{-- ═══ FAQ SECTION ═══ --}}
  <section id="faq" class="py-24 lg:py-32 bg-dark-900 relative">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-16 fade-up">
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 text-sm font-medium mb-6">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          FAQ
        </div>
        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white mb-4">Pertanyaan Umum</h2>
        <p class="text-lg text-white/50">Jawaban untuk pertanyaan yang sering ditanyakan</p>
      </div>

      <div class="space-y-4" x-data="{ openFaq: null }">
        @php $faqs = [
          ['q'=>'Bagaimana cara mencari RPS?','a'=>'Anda dapat menggunakan kolom pencarian di bagian atas halaman. Ketik nama mata kuliah, kode mata kuliah, atau nama dosen. Anda juga dapat menggunakan filter prodi, semester, dan tahun akademik untuk hasil yang lebih spesifik.'],
          ['q'=>'Bagaimana cara mengunduh RPS dalam format PDF?','a'=>'Untuk mengunduh RPS dalam format PDF, Anda perlu login terlebih dahulu. Setelah login, klik tombol "PDF" pada kartu RPS yang ingin diunduh. File PDF akan langsung diunduh ke perangkat Anda.'],
          ['q'=>'Siapa yang dapat mengakses sistem ini?','a'=>'Sistem ini dapat diakses oleh mahasiswa, dosen, dan administrator. Mahasiswa dapat mencari dan mengunduh RPS yang sudah disetujui. Dosen dapat membuat dan mengelola RPS. Administrator dapat melakukan validasi dan pengelolaan data.'],
          ['q'=>'Bagaimana jika RPS yang saya cari tidak ditemukan?','a'=>'Jika RPS tidak ditemukan, coba ubah kata kunci pencarian atau filter yang digunakan. Pastikan ejaan benar dan gunakan kata kunci yang lebih umum. Jika masih tidak ditemukan, hubungi administrator program studi Anda.'],
          ['q'=>'Bagaimana alur validasi RPS?','a'=>'RPS akan melalui tahap validasi berjenjang: pertama oleh Dosen pemilik RPS, kemudian oleh Admin Program Studi, dan terakhir oleh Super Admin. Setiap tahap memiliki kriteria validasi tertentu untuk memastikan kualitas dokumen.'],
        ]; @endphp

        @foreach($faqs as $i => $faq)
          <div class="fade-up" style="transition-delay: {{ $i * 80 }}ms">
            <div class="glass rounded-2xl overflow-hidden" :class="openFaq === {{ $i }} ? 'border-indigo-500/30' : ''">
              <button @click="openFaq = openFaq === {{ $i }} ? null : {{ $i }}" class="w-full px-6 py-5 flex items-center justify-between text-left hover:bg-white/5 transition-colors">
                <span class="text-white font-semibold pr-4">{{ $faq['q'] }}</span>
                <svg class="w-5 h-5 text-white/40 flex-shrink-0 transition-transform duration-300" :class="openFaq === {{ $i }} ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
              </button>
              <div x-show="openFaq === {{ $i }}" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 max-h-0" x-transition:enter-end="opacity-100 max-h-40" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 max-h-40" x-transition:leave-end="opacity-0 max-h-0" class="overflow-hidden">
                <div class="px-6 pb-5 text-white/50 text-sm leading-relaxed border-t border-white/5 pt-4">
                  {{ $faq['a'] }}
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ═══ FOOTER ═══ --}}
  <footer class="bg-dark-950 border-t border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-20">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-12">
        <div class="lg:col-span-1">
          <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-500 flex items-center justify-center overflow-hidden">
              @if($setting->logo)
                <img src="{{ Storage::url($setting->logo) }}" alt="Logo" class="w-full h-full object-cover">
              @else
                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3.001zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0z"/>
                </svg>
              @endif
            </div>
            <div>
              <div class="text-white font-bold">{{ $setting->nama_kampus ?? 'Sistem RPS' }}</div>
              <div class="text-white/40 text-xs">Sistem Informasi RPS</div>
            </div>
          </div>
          @if($setting->alamat)
            <p class="text-white/40 text-sm leading-relaxed mb-4">{{ $setting->alamat }}</p>
          @endif
          <div class="flex gap-3">
            @if($setting->website)<a href="{{ $setting->website }}" target="_blank" class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-white/40 hover:text-white hover:bg-white/10 transition-all"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg></a>@endif
            @if($setting->email)<a href="mailto:{{ $setting->email }}" class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-white/40 hover:text-white hover:bg-white/10 transition-all"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg></a>@endif
            @if($setting->telepon)<a href="tel:{{ $setting->telepon }}" class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-white/40 hover:text-white hover:bg-white/10 transition-all"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg></a>@endif
          </div>
        </div>

        <div>
          <h3 class="text-white font-semibold mb-6">Navigasi</h3>
          <ul class="space-y-3">
            <li><a href="#hero" class="text-white/40 hover:text-white text-sm transition-colors">Beranda</a></li>
            <li><a href="#search-section" class="text-white/40 hover:text-white text-sm transition-colors">Cari RPS</a></li>
            <li><a href="#features" class="text-white/40 hover:text-white text-sm transition-colors">Fitur</a></li>
            <li><a href="#stats" class="text-white/40 hover:text-white text-sm transition-colors">Statistik</a></li>
            <li><a href="#faq" class="text-white/40 hover:text-white text-sm transition-colors">FAQ</a></li>
            <li><a href="{{ route('login') }}" class="text-white/40 hover:text-white text-sm transition-colors">Login</a></li>
          </ul>
        </div>

        <div>
          <h3 class="text-white font-semibold mb-6">Kontak</h3>
          <ul class="space-y-3">
            @if($setting->telepon)
              <li class="flex items-center gap-3 text-white/40 text-sm">
                <svg class="w-4 h-4 text-indigo-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                {{ $setting->telepon }}
              </li>
            @endif
            @if($setting->email)
              <li class="flex items-center gap-3 text-white/40 text-sm">
                <svg class="w-4 h-4 text-indigo-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                {{ $setting->email }}
              </li>
            @endif
            @if($setting->website)
              <li class="flex items-center gap-3 text-white/40 text-sm">
                <svg class="w-4 h-4 text-indigo-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                {{ $setting->website }}
              </li>
            @endif
          </ul>
        </div>

        <div>
          <h3 class="text-white font-semibold mb-6">Pimpinan</h3>
          <ul class="space-y-3">
            @if($setting->nama_direktur)
              <li class="text-white/40 text-sm">
                <span class="text-white/60">Direktur</span><br>
                {{ $setting->nama_direktur }}
              </li>
            @endif
            @if($setting->nama_kaprodi)
              <li class="text-white/40 text-sm">
                <span class="text-white/60">Kaprodi</span><br>
                {{ $setting->nama_kaprodi }}
              </li>
            @endif
            @if($setting->tahun_aktif)
              <li class="text-white/40 text-sm">
                <span class="text-white/60">Tahun Akademik</span><br>
                {{ $setting->tahun_aktif }}
              </li>
            @endif
          </ul>
        </div>
      </div>
    </div>

    <div class="border-t border-white/5">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
          <p class="text-white/30 text-sm">&copy; {{ date('Y') }} {{ $setting->nama_kampus ?? 'Sistem RPS' }}. All rights reserved.</p>
          <p class="text-white/30 text-sm">Sistem Informasi Rencana Pembelajaran Semester</p>
        </div>
      </div>
    </div>
  </footer>

  <script>
    // Counter animation function
    function counter(target) {
      return {
        count: 0,
        started: false,
        start() {
          if (this.started) return;
          this.started = true;
          const duration = 2000;
          const steps = 60;
          const increment = target / steps;
          let current = 0;
          const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
              this.count = target;
              clearInterval(timer);
            } else {
              this.count = Math.floor(current);
            }
          }, duration / steps);
        }
      }
    }
  </script>

</body>
</html>

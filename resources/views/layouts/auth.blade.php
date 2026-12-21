<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Login') - Sistem RPS</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        * { font-family: 'Inter', sans-serif; }

        .auth-left {
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 40%, #16213e 100%);
            position: relative;
            overflow: hidden;
        }

        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.4;
        }
        .orb-1 {
            width: 400px; height: 400px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            top: -100px; left: -100px;
            animation: orbFloat1 12s ease-in-out infinite;
        }
        .orb-2 {
            width: 300px; height: 300px;
            background: linear-gradient(135deg, #f97316, #ef4444);
            bottom: -50px; right: -50px;
            animation: orbFloat2 15s ease-in-out infinite;
        }
        .orb-3 {
            width: 200px; height: 200px;
            background: linear-gradient(135deg, #06b6d4, #3b82f6);
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            animation: orbFloat3 10s ease-in-out infinite;
        }

        @keyframes orbFloat1 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(40px, 30px) scale(1.1); }
            66% { transform: translate(-20px, 50px) scale(0.95); }
        }
        @keyframes orbFloat2 {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(-50px, -30px) scale(1.15); }
            66% { transform: translate(30px, -40px) scale(0.9); }
        }
        @keyframes orbFloat3 {
            0%, 100% { transform: translate(-50%, -50%) scale(1); }
            50% { transform: translate(-50%, -50%) scale(1.2); }
        }

        .grid-pattern {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: radial-gradient(ellipse at center, black 30%, transparent 70%);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        .animate-slide-up {
            animation: slideUp 0.6s ease-out both;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-in {
            animation: fadeIn 0.8s ease-out both;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</head>
<body class="min-h-screen bg-black">
    <!-- Desktop: Split Screen -->
    <div class="hidden lg:flex min-h-screen">
        <!-- Left Branding Panel -->
        <div class="auth-left w-1/2 flex items-center justify-center p-12">
            <div class="grid-pattern"></div>
            <div class="orb orb-1"></div>
            <div class="orb orb-2"></div>
            <div class="orb orb-3"></div>

            <div class="relative z-10 text-center animate-fade-in">
                @php $setting = \App\Models\CampusSetting::get(); @endphp
                <div class="w-20 h-20 mx-auto mb-8 rounded-2xl bg-gradient-to-br from-orange-500 to-orange-600 flex items-center justify-center shadow-lg shadow-orange-500/30">
                    @if($setting->logo)
                        <img src="{{ Storage::url($setting->logo) }}" alt="Logo" class="w-14 h-14 object-contain">
                    @else
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/>
                        </svg>
                    @endif
                </div>
                <h1 class="text-3xl font-bold text-white mb-3">
                    {{ $setting->nama_kampus ?? 'Sistem RPS' }}
                </h1>
                <p class="text-gray-400 text-lg max-w-sm mx-auto leading-relaxed">
                    Sistem Informasi Rencana Pembelajaran Semester
                </p>
                <div class="mt-10 flex items-center justify-center gap-8 text-sm text-gray-500">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                        <span>Secure Login</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                        <span>24/7 Access</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Form Panel -->
        <div class="w-1/2 flex items-center justify-center p-12 bg-[#09090b]">
            <div class="w-full max-w-md animate-slide-up">
                <div class="glass-card rounded-3xl p-8 lg:p-10">
                    @yield('content')
                </div>
                <div class="text-center mt-6">
                    <a href="{{ route('landing') }}" class="text-gray-500 hover:text-gray-300 text-sm transition-colors duration-200">
                        &larr; Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile: Full Screen Form -->
    <div class="lg:hidden min-h-screen flex items-center justify-center p-6 bg-[#09090b] relative">
        <div class="orb orb-1 opacity-20"></div>
        <div class="orb orb-2 opacity-20"></div>

        <div class="relative z-10 w-full max-w-md animate-slide-up">
            <!-- Mobile Branding -->
            <div class="text-center mb-8 animate-fade-in">
                @php $setting = \App\Models\CampusSetting::get(); @endphp
                <div class="w-16 h-16 mx-auto mb-4 rounded-xl bg-gradient-to-br from-orange-500 to-orange-600 flex items-center justify-center shadow-lg shadow-orange-500/30">
                    @if($setting->logo)
                        <img src="{{ Storage::url($setting->logo) }}" alt="Logo" class="w-10 h-10 object-contain">
                    @else
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/>
                        </svg>
                    @endif
                </div>
                <h1 class="text-2xl font-bold text-white mb-1">
                    {{ $setting->nama_kampus ?? 'Sistem RPS' }}
                </h1>
                <p class="text-gray-500 text-sm">Sistem Informasi Rencana Pembelajaran Semester</p>
            </div>

            <div class="glass-card rounded-3xl p-6 sm:p-8">
                @yield('content')
            </div>
            <div class="text-center mt-6">
                <a href="{{ route('landing') }}" class="text-gray-500 hover:text-gray-300 text-sm transition-colors duration-200">
                    &larr; Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>

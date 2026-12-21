<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installer - Sistem RPS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #08090d; min-height: 100vh; font-family: 'Inter', sans-serif; }
        .aurora { position: fixed; border-radius: 50%; filter: blur(120px); will-change: transform; }
        .a1 { width: 600px; height: 600px; background: radial-gradient(circle, rgba(59,130,246,.12), transparent 70%); top: -15%; left: -8%; animation: af 24s ease-in-out infinite; }
        .a2 { width: 500px; height: 500px; background: radial-gradient(circle, rgba(139,92,246,.1), transparent 70%); bottom: -10%; right: -8%; animation: af 28s ease-in-out infinite reverse; }
        @keyframes af { 0%,100%{transform:translate(0,0) scale(1)} 50%{transform:translate(50px,-35px) scale(1.08)} }
        .glass { background: rgba(255,255,255,.03); backdrop-filter: blur(40px); border: 1px solid rgba(255,255,255,.06); border-radius: 24px; }
        .step-badge { width: 32px; height: 32px; border-radius: 10px; background: linear-gradient(135deg,#3b82f6,#8b5cf6); color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: .8rem; font-weight: 700; }
        .check-ok { color: #10b981; }
        .check-fail { color: #ef4444; }
        .btn-primary-glow { background: linear-gradient(135deg,#3b82f6,#8b5cf6); box-shadow: 0 4px 24px rgba(59,130,246,.3); transition: all .2s; }
        .btn-primary-glow:hover { transform: translateY(-2px); box-shadow: 0 8px 32px rgba(59,130,246,.4); }
    </style>
</head>
<body class="py-8 px-4">
    <div class="aurora a1"></div>
    <div class="aurora a2"></div>

    <div class="relative z-10 max-w-2xl mx-auto">
        <div class="text-center mb-8">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-orange-500 to-amber-600 flex items-center justify-center mx-auto mb-4 shadow-lg shadow-orange-500/20">
                <i class="bi bi-mortarboard-fill text-white text-xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-white">Installer Sistem RPS</h1>
            <p class="text-sm text-slate-500 mt-1">Sistem Rencana Pembelajaran Semester</p>
        </div>

        <div class="glass p-6 md:p-8">
            @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20">
                @foreach($errors->all() as $e)
                <div class="flex items-center gap-2 text-sm text-red-400">
                    <i class="bi bi-exclamation-circle flex-shrink-0"></i> {{ $e }}
                </div>
                @endforeach
            </div>
            @endif

            {{-- Requirements Check --}}
            <div class="mb-6">
                <h6 class="text-sm font-semibold text-white mb-4 flex items-center gap-3">
                    <span class="step-badge">1</span>
                    Cek Persyaratan Server
                </h6>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($checks as $check)
                    <div class="flex items-center gap-3 p-3 rounded-xl {{ $check['ok'] ? 'bg-emerald-500/5 border border-emerald-500/15' : 'bg-red-500/5 border border-red-500/15' }}">
                        <div class="w-8 h-8 rounded-lg {{ $check['ok'] ? 'bg-emerald-500/15 border border-emerald-500/20' : 'bg-red-500/15 border border-red-500/20' }} flex items-center justify-center flex-shrink-0">
                            <i class="bi {{ $check['ok'] ? 'bi-check-circle-fill check-ok' : 'bi-x-circle-fill check-fail' }} text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-white">{{ $check['label'] }}</div>
                            <div class="text-[11px] text-slate-500 truncate">{{ $check['value'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            @php $allOk = !collect($checks)->contains('ok', false); @endphp
            @if(!$allOk)
            <div class="mb-6 p-4 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-start gap-3">
                <i class="bi bi-exclamation-triangle text-amber-400 mt-0.5 flex-shrink-0"></i>
                <p class="text-xs text-amber-400">Beberapa persyaratan tidak terpenuhi. Hubungi hosting provider untuk mengaktifkan ekstensi yang diperlukan.</p>
            </div>
            @endif

            <div class="border-t border-white/[.06] pt-6 mb-6"></div>

            {{-- Installation Form --}}
            <div class="mb-6">
                <h6 class="text-sm font-semibold text-white mb-4 flex items-center gap-3">
                    <span class="step-badge">2</span>
                    Konfigurasi Instalasi
                </h6>
            </div>

            <form action="{{ route('installer.install') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Database</p>
                    <div class="grid grid-cols-1 sm:grid-cols-6 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Host Database</label>
                            <input type="text" name="db_host" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all" value="{{ old('db_host', 'localhost') }}" required>
                        </div>
                        <div class="sm:col-span-1">
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Port</label>
                            <input type="text" name="db_port" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all" value="{{ old('db_port', '3306') }}">
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Nama Database</label>
                            <input type="text" name="db_name" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all" value="{{ old('db_name') }}" required>
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Username Database</label>
                            <input type="text" name="db_user" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all" value="{{ old('db_user') }}" required>
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Password Database</label>
                            <input type="password" name="db_password" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm placeholder-slate-600 focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all" placeholder="Kosongkan jika tidak ada">
                        </div>
                        <div class="sm:col-span-6">
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">URL Aplikasi</label>
                            <input type="url" name="app_url" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all" value="{{ old('app_url', url('/')) }}" required>
                        </div>
                    </div>

                    <div class="pt-4">
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-4">Akun Super Admin</p>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Nama Admin</label>
                            <input type="text" name="admin_name" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all" value="{{ old('admin_name', 'Super Admin') }}" required>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Email Admin</label>
                            <input type="email" name="admin_email" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all" value="{{ old('admin_email', 'admin@sistem-rps.local') }}" required>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-400 mb-1.5">Password Admin</label>
                            <input type="password" name="admin_pass" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm placeholder-slate-600 focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all" required minlength="8">
                            <p class="text-[11px] text-slate-600 mt-1">Minimal 8 karakter</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8">
                    <button type="submit" class="btn-primary-glow w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl text-white text-sm font-bold {{ !$allOk ? 'opacity-50 cursor-not-allowed' : '' }}" {{ !$allOk ? 'disabled' : '' }}>
                        <i class="bi bi-rocket-takeoff"></i> Mulai Instalasi
                    </button>
                    @if(!$allOk)<p class="text-xs text-red-400 text-center mt-2">Perbaiki persyaratan server terlebih dahulu</p>@endif
                </div>
            </form>
        </div>
    </div>
</body>
</html>

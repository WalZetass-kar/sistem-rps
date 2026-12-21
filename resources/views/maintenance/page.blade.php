<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance - Sistem RPS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #08090d; min-height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Inter', sans-serif; overflow: hidden; }
        .aurora { position: fixed; border-radius: 50%; filter: blur(120px); will-change: transform; }
        .a1 { width: 600px; height: 600px; background: radial-gradient(circle, rgba(249,115,22,.12), transparent 70%); top: -10%; left: -8%; animation: af 24s ease-in-out infinite; }
        .a2 { width: 500px; height: 500px; background: radial-gradient(circle, rgba(59,130,246,.1), transparent 70%); bottom: -8%; right: -5%; animation: af 28s ease-in-out infinite reverse; }
        .a3 { width: 400px; height: 400px; background: radial-gradient(circle, rgba(139,92,246,.08), transparent 70%); top: 40%; left: 50%; animation: af 32s ease-in-out infinite; }
        @keyframes af { 0%,100%{transform:translate(0,0) scale(1)} 50%{transform:translate(50px,-35px) scale(1.08)} }
        .glass { background: rgba(255,255,255,.03); backdrop-filter: blur(40px); border: 1px solid rgba(255,255,255,.06); border-radius: 24px; }
        .gear-spin { animation: gearSpin 8s linear infinite; display: inline-block; }
        @keyframes gearSpin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        .gear-spin-slow { animation: gearSpin 12s linear infinite reverse; display: inline-block; }
        .pulse-ring { animation: pulseRing 3s ease-in-out infinite; }
        @keyframes pulseRing { 0%,100%{transform:scale(1);opacity:.4} 50%{transform:scale(1.2);opacity:.15} }
        .badge-glow { background: rgba(249,115,22,.12); border: 1px solid rgba(249,115,22,.25); color: #f97316; }
        .btn-ghost { background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.08); transition: all .2s; }
        .btn-ghost:hover { background: rgba(255,255,255,.1); transform: translateY(-1px); }
    </style>
</head>
<body>
    <div class="aurora a1"></div>
    <div class="aurora a2"></div>
    <div class="aurora a3"></div>

    <div class="relative z-10 text-center px-6 py-12 max-w-lg w-full">
        <div class="glass p-10 md:p-14">
            <div class="relative inline-block mb-8">
                <div class="absolute inset-0 w-24 h-24 rounded-full bg-orange-500/10 pulse-ring mx-auto" style="top:-12px"></div>
                <div class="relative w-20 h-20 rounded-3xl bg-orange-500/15 border border-orange-500/20 flex items-center justify-center mx-auto">
                    <i class="bi bi-gear-fill text-4xl text-orange-400 gear-spin"></i>
                </div>
                <div class="absolute -top-1 -right-1 w-8 h-8 rounded-lg bg-blue-500/15 border border-blue-500/20 flex items-center justify-center">
                    <i class="bi bi-gear text-sm text-blue-400 gear-spin-slow"></i>
                </div>
            </div>

            <h1 class="text-2xl font-bold text-white mb-3">Sistem Sedang Dalam Pemeliharaan</h1>
            <p class="text-sm text-slate-400 mb-6 max-w-sm mx-auto leading-relaxed">
                {{ $setting->pesan ?? 'Kami sedang melakukan pemeliharaan sistem untuk meningkatkan layanan. Silakan kembali beberapa saat lagi.' }}
            </p>

            @if($setting->jadwal_selesai)
            <div class="mb-8">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl badge-glow text-xs font-semibold">
                    <i class="bi bi-clock"></i>
                    Estimasi selesai: {{ \Carbon\Carbon::parse($setting->jadwal_selesai)->format('d M Y, H:i') }} WIB
                </span>
            </div>
            @endif

            <div class="border-t border-white/[.06] pt-6 space-y-2">
                <p class="text-xs text-slate-500 flex items-center justify-center gap-1.5">
                    <i class="bi bi-building"></i> {{ $setting->nama_kampus ?? 'Sistem RPS' }}
                </p>
                <p class="text-xs text-slate-500 flex items-center justify-center gap-1.5">
                    <i class="bi bi-envelope"></i> {{ $setting->email ?? 'admin@sistem-rps.local' }}
                </p>
            </div>

            <div class="mt-6">
                <a href="{{ route('login') }}" class="btn-ghost inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-slate-300 text-sm font-semibold">
                    <i class="bi bi-box-arrow-in-right"></i> Login Admin
                </a>
            </div>
        </div>
    </div>
</body>
</html>

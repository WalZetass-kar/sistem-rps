<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>404 - Halaman Tidak Ditemukan</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
body{background:#08090d;min-height:100vh;display:flex;align-items:center;justify-content:center;font-family:'Inter',sans-serif;overflow:hidden}
.aurora{position:fixed;border-radius:50%;filter:blur(120px);will-change:transform}
.a1{width:600px;height:600px;background:radial-gradient(circle,rgba(59,130,246,.15),transparent 70%);top:-10%;left:-8%;animation:af 22s ease-in-out infinite}
.a2{width:500px;height:500px;background:radial-gradient(circle,rgba(249,115,22,.1),transparent 70%);bottom:-8%;right:-5%;animation:af 28s ease-in-out infinite reverse}
@keyframes af{0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(50px,-35px) scale(1.08)}}
.glass{background:rgba(255,255,255,.03);backdrop-filter:blur(40px);border:1px solid rgba(255,255,255,.06);border-radius:24px}
.err-num{font-size:clamp(5rem,15vw,10rem);font-weight:900;line-height:1;background:linear-gradient(135deg,#3b82f6,#8b5cf6,#f97316);background-size:200% 200%;-webkit-background-clip:text;-webkit-text-fill-color:transparent;animation:float 6s ease-in-out infinite}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-12px)}}
.btn-primary-glow{background:linear-gradient(135deg,#3b82f6,#8b5cf6);box-shadow:0 4px 24px rgba(59,130,246,.3);transition:all .2s}
.btn-primary-glow:hover{transform:translateY(-2px);box-shadow:0 8px 32px rgba(59,130,246,.4)}
.btn-ghost{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);transition:all .2s}
.btn-ghost:hover{background:rgba(255,255,255,.1);transform:translateY(-1px)}
</style>
</head>
<body>
<div class="aurora a1"></div>
<div class="aurora a2"></div>
<div class="relative z-10 text-center px-6 py-12 max-w-lg w-full">
    <div class="glass p-10 md:p-14">
        <div class="err-num mb-2">404</div>
        <div class="flex justify-center mb-6">
            <div class="w-16 h-16 rounded-2xl bg-blue-500/15 border border-blue-500/20 flex items-center justify-center">
                <i class="bi bi-map text-3xl text-blue-400"></i>
            </div>
        </div>
        <h2 class="text-2xl font-bold text-white mb-3">Halaman Tidak Ditemukan</h2>
        <p class="text-sm text-slate-400 mb-8 max-w-xs mx-auto leading-relaxed">Halaman yang Anda cari tidak ada atau telah dipindahkan ke lokasi lain.</p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="{{ route('landing') }}" class="btn-primary-glow inline-flex items-center gap-2 px-6 py-3 rounded-xl text-white text-sm font-bold">
                <i class="bi bi-house"></i> Beranda
            </a>
            <a href="javascript:history.back()" class="btn-ghost inline-flex items-center gap-2 px-6 py-3 rounded-xl text-slate-300 text-sm font-semibold">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>
</body>
</html>

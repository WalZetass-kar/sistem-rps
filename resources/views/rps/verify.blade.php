<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Dokumen RPS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #08090d; min-height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Inter', sans-serif; }
        .aurora { position: fixed; border-radius: 50%; filter: blur(120px); will-change: transform; }
        .a1 { width: 500px; height: 500px; background: radial-gradient(circle, rgba(59,130,246,.1), transparent 70%); top: -10%; left: -8%; animation: af 24s ease-in-out infinite; }
        .a2 { width: 400px; height: 400px; background: radial-gradient(circle, rgba(16,185,129,.08), transparent 70%); bottom: -5%; right: -5%; animation: af 28s ease-in-out infinite reverse; }
        @keyframes af { 0%,100%{transform:translate(0,0) scale(1)} 50%{transform:translate(40px,-30px) scale(1.06)} }
        .glass { background: rgba(255,255,255,.03); backdrop-filter: blur(40px); border: 1px solid rgba(255,255,255,.06); border-radius: 24px; }
        .btn-primary-glow { background: linear-gradient(135deg,#3b82f6,#8b5cf6); box-shadow: 0 4px 24px rgba(59,130,246,.3); transition: all .2s; }
        .btn-primary-glow:hover { transform: translateY(-2px); box-shadow: 0 8px 32px rgba(59,130,246,.4); }
        .status-valid { background: rgba(16,185,129,.08); border: 1px solid rgba(16,185,129,.2); }
        .status-invalid { background: rgba(245,158,11,.08); border: 1px solid rgba(245,158,11,.2); }
    </style>
</head>
<body>
    <div class="aurora a1"></div>
    <div class="aurora a2"></div>

    <div class="relative z-10 w-full max-w-md px-6 py-12">
        <div class="text-center mb-8">
            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-violet-600 flex items-center justify-center mx-auto mb-4 shadow-lg shadow-blue-500/20">
                <i class="bi bi-shield-check text-white text-xl"></i>
            </div>
            <h1 class="text-xl font-bold text-white">Verifikasi Dokumen RPS</h1>
            <p class="text-xs text-slate-500 mt-1">Sistem Rencana Pembelajaran Semester</p>
        </div>

        @if($rps)
        <div class="glass p-6">
            <div class="flex items-center gap-4 p-4 rounded-xl {{ $rps->status === 'disetujui' ? 'status-valid' : 'status-invalid' }} mb-6">
                <div class="w-12 h-12 rounded-xl {{ $rps->status === 'disetujui' ? 'bg-emerald-500/15 border border-emerald-500/20' : 'bg-amber-500/15 border border-amber-500/20' }} flex items-center justify-center flex-shrink-0">
                    <i class="bi {{ $rps->status === 'disetujui' ? 'bi-check-circle-fill text-emerald-400' : 'bi-exclamation-circle-fill text-amber-400' }} text-xl"></i>
                </div>
                <div>
                    <div class="text-sm font-bold text-white">{{ $rps->status === 'disetujui' ? 'DOKUMEN VALID' : 'DOKUMEN BELUM DISETUJUI' }}</div>
                    <div class="text-xs text-slate-400 mt-0.5">Status: {{ strtoupper($rps->status) }}</div>
                </div>
            </div>

            <div class="space-y-3">
                @foreach([
                    ['Nomor Dokumen', $rps->nomor_dokumen ?? $rps->kode_rps, true],
                    ['Mata Kuliah', $rps->mataKuliah?->nama_mk, true],
                    ['Kode MK', $rps->mataKuliah?->kode_mk, false],
                    ['Dosen Pengampu', $rps->dosen?->nama_lengkap, false],
                    ['Program Studi', $rps->prodi?->nama_prodi, false],
                    ['Tahun Akademik', $rps->tahun_akademik, false],
                ] as [$label, $value, $bold])
                <div class="flex items-center justify-between py-2 border-b border-white/[.04] last:border-0">
                    <span class="text-xs text-slate-500">{{ $label }}</span>
                    <span class="text-sm {{ $bold ? 'font-semibold text-white' : 'text-slate-300' }}">{{ $value }}</span>
                </div>
                @endforeach

                @if($rps->approved_at)
                <div class="flex items-center justify-between py-2 border-b border-white/[.04]">
                    <span class="text-xs text-slate-500">Tanggal Disetujui</span>
                    <span class="text-sm text-slate-300">{{ $rps->approved_at->format('d/m/Y') }}</span>
                </div>
                <div class="flex items-center justify-between py-2">
                    <span class="text-xs text-slate-500">Disetujui Oleh</span>
                    <span class="text-sm text-slate-300">{{ $rps->approvedBy?->name ?? '-' }}</span>
                </div>
                @endif
            </div>
        </div>
        @else
        <div class="glass p-6 text-center">
            <div class="w-16 h-16 rounded-2xl bg-red-500/15 border border-red-500/20 flex items-center justify-center mx-auto mb-4">
                <i class="bi bi-x-circle-fill text-3xl text-red-400"></i>
            </div>
            <h6 class="text-base font-bold text-white mb-2">DOKUMEN TIDAK VALID</h6>
            <p class="text-sm text-slate-400">Kode dokumen <code class="px-2 py-0.5 rounded-lg bg-white/[.05] text-red-400 font-mono text-xs">{{ $kode }}</code> tidak ditemukan dalam sistem.</p>
        </div>
        @endif

        <div class="text-center mt-6">
            <a href="{{ route('landing') }}" class="btn-primary-glow inline-flex items-center gap-2 px-6 py-3 rounded-xl text-white text-sm font-bold">
                <i class="bi bi-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>

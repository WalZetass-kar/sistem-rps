@extends('layouts.app')
@section('title', 'AI Assistant - ' . ($rps->mataKuliah?->nama_mk ?? 'RPS'))

@section('content')
<div class="px-4 lg:px-6 py-6 max-w-7xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-white tracking-tight flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500/20 to-violet-500/20 border border-blue-500/20 flex items-center justify-center">
                    <i class="bi bi-robot text-blue-400"></i>
                </div>
                AI Assistant
            </h2>
            <p class="text-sm text-slate-400 mt-2 ml-[52px]">{{ $rps->mataKuliah?->nama_mk ?? '-' }}</p>
        </div>
        <a href="{{ route('rps.edit', $rps->id) }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/[.06] border border-white/[.08] text-slate-300 text-sm font-medium hover:bg-white/[.1] hover:text-white transition-all">
            <i class="bi bi-arrow-left"></i> Kembali ke RPS
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <div class="lg:col-span-1 space-y-4">
            <div class="p-4 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm">
                <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                    <div class="w-6 h-6 rounded-lg bg-blue-500/15 border border-blue-500/20 flex items-center justify-center">
                        <i class="bi bi-lightning-charge text-blue-400 text-xs"></i>
                    </div>
                    Fitur AI
                </h3>
                <div class="space-y-2">
                    <button class="w-full text-left flex items-center gap-3 px-3.5 py-3 rounded-xl bg-white/[.04] border border-white/[.06] text-slate-300 text-sm font-medium hover:bg-blue-500/10 hover:border-blue-500/20 hover:text-blue-400 transition-all ai-btn" data-tipe="generate_cpmk">
                        <i class="bi bi-bullseye text-base w-5 text-center"></i> Generate CPMK
                    </button>
                    <button class="w-full text-left flex items-center gap-3 px-3.5 py-3 rounded-xl bg-white/[.04] border border-white/[.06] text-slate-300 text-sm font-medium hover:bg-blue-500/10 hover:border-blue-500/20 hover:text-blue-400 transition-all ai-btn" data-tipe="generate_sub_cpmk">
                        <i class="bi bi-diagram-3 text-base w-5 text-center"></i> Generate Sub CPMK
                    </button>
                    <button class="w-full text-left flex items-center gap-3 px-3.5 py-3 rounded-xl bg-white/[.04] border border-white/[.06] text-slate-300 text-sm font-medium hover:bg-blue-500/10 hover:border-blue-500/20 hover:text-blue-400 transition-all ai-btn" data-tipe="generate_deskripsi">
                        <i class="bi bi-card-text text-base w-5 text-center"></i> Generate Deskripsi
                    </button>
                    <button class="w-full text-left flex items-center gap-3 px-3.5 py-3 rounded-xl bg-white/[.04] border border-white/[.06] text-slate-300 text-sm font-medium hover:bg-blue-500/10 hover:border-blue-500/20 hover:text-blue-400 transition-all ai-btn" data-tipe="generate_metode">
                        <i class="bi bi-gear text-base w-5 text-center"></i> Generate Metode
                    </button>
                    <button class="w-full text-left flex items-center gap-3 px-3.5 py-3 rounded-xl bg-white/[.04] border border-white/[.06] text-slate-300 text-sm font-medium hover:bg-blue-500/10 hover:border-blue-500/20 hover:text-blue-400 transition-all ai-btn" data-tipe="generate_referensi">
                        <i class="bi bi-journal-bookmark text-base w-5 text-center"></i> Generate Referensi
                    </button>
                    <button class="w-full text-left flex items-center gap-3 px-3.5 py-3 rounded-xl bg-white/[.04] border border-white/[.06] text-slate-300 text-sm font-medium hover:bg-blue-500/10 hover:border-blue-500/20 hover:text-blue-400 transition-all ai-btn" data-tipe="generate_materi">
                        <i class="bi bi-calendar3 text-base w-5 text-center"></i> Generate Materi 16 Pertemuan
                    </button>
                </div>
            </div>

            <div id="context-card" class="p-4 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm" style="display:none;">
                <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Konteks Tambahan</h3>
                <textarea id="context-input" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm placeholder-slate-600 focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all resize-none" rows="3" placeholder="Tambahkan konteks untuk Sub CPMK..."></textarea>
            </div>
        </div>

        <div class="lg:col-span-3 space-y-4">
            <div class="p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-white flex items-center gap-2">
                        <div class="w-6 h-6 rounded-lg bg-violet-500/15 border border-violet-500/20 flex items-center justify-center">
                            <i class="bi bi-chat-dots text-violet-400 text-xs"></i>
                        </div>
                        Hasil AI
                    </h3>
                    <div class="flex items-center gap-2">
                        <button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/[.05] border border-white/[.08] text-slate-400 text-xs font-semibold hover:bg-white/[.10] hover:text-white transition-all" id="btn-copy" style="display:none;">
                            <i class="bi bi-clipboard"></i> Copy
                        </button>
                        <button class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-500/15 border border-emerald-500/25 text-emerald-400 text-xs font-semibold hover:bg-emerald-500/25 transition-all" id="btn-gunakan" style="display:none;">
                            <i class="bi bi-check-circle"></i> Gunakan Hasil
                        </button>
                    </div>
                </div>
                <div id="loading-spinner" style="display:none;" class="flex flex-col items-center justify-center py-12">
                    <div class="w-12 h-12 rounded-2xl bg-blue-500/15 border border-blue-500/20 flex items-center justify-center mb-3 animate-pulse">
                        <i class="bi bi-stars text-xl text-blue-400"></i>
                    </div>
                    <p class="text-sm text-slate-400">Sedang memproses...</p>
                </div>
                <div id="result-area">
                    <div class="flex flex-col items-center justify-center py-16 text-center">
                        <div class="w-16 h-16 rounded-3xl bg-white/[.04] border border-white/[.06] flex items-center justify-center mb-4">
                            <i class="bi bi-robot text-3xl text-slate-600"></i>
                        </div>
                        <p class="text-slate-500 font-medium">Pilih fitur AI di panel kiri untuk memulai</p>
                        <p class="text-sm text-slate-600 mt-1">AI akan membantu generate konten RPS secara otomatis</p>
                    </div>
                </div>
                <pre id="result-text" class="p-4 rounded-xl bg-black/30 border border-white/[.05] text-sm text-slate-300 font-mono overflow-x-auto mb-0" style="display:none; white-space:pre-wrap;"></pre>
            </div>

            <div class="p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm">
                <h3 class="text-sm font-semibold text-white mb-4 flex items-center gap-2">
                    <div class="w-6 h-6 rounded-lg bg-amber-500/15 border border-amber-500/20 flex items-center justify-center">
                        <i class="bi bi-clock-history text-amber-400 text-xs"></i>
                    </div>
                    Riwayat Generate
                </h3>
                @if($histories->count())
                <div class="space-y-2">
                    @foreach($histories as $h)
                    <div class="flex items-start gap-3 p-3 rounded-xl bg-white/[.02] border border-white/[.04] hover:bg-white/[.04] transition-colors">
                        <div class="flex-shrink-0 mt-0.5">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-blue-500/15 text-blue-400 border border-blue-500/20">{{ str_replace('generate_', '', $h->tipe) }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs text-slate-400 truncate">{{ Str::limit($h->hasil, 120) }}</p>
                            <p class="text-[11px] text-slate-600 mt-1">{{ $h->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-8">
                    <p class="text-slate-500 text-sm">Belum ada riwayat</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const generateUrl = "{{ route('ai-assistant.generate', $rps->id) }}";
    const buttons = document.querySelectorAll('.ai-btn');
    const resultArea = document.getElementById('result-area');
    const resultText = document.getElementById('result-text');
    const spinner = document.getElementById('loading-spinner');
    const btnCopy = document.getElementById('btn-copy');
    const btnGunakan = document.getElementById('btn-gunakan');
    const contextCard = document.getElementById('context-card');
    let activeTipe = null;

    buttons.forEach(btn => {
        btn.addEventListener('click', function() {
            activeTipe = this.dataset.tipe;
            contextCard.style.display = activeTipe === 'generate_sub_cpmk' ? 'block' : 'none';

            buttons.forEach(b => {
                b.classList.remove('bg-blue-500/10', 'border-blue-500/20', 'text-blue-400');
                b.classList.add('bg-white/[.04]', 'border-white/[.06]', 'text-slate-300');
            });
            this.classList.remove('bg-white/[.04]', 'border-white/[.06]', 'text-slate-300');
            this.classList.add('bg-blue-500/10', 'border-blue-500/20', 'text-blue-400');

            resultArea.style.display = 'none';
            resultText.style.display = 'none';
            btnCopy.style.display = 'none';
            btnGunakan.style.display = 'none';
            spinner.style.display = 'flex';

            const body = { tipe: activeTipe };
            if (activeTipe === 'generate_sub_cpmk') {
                body.context = document.getElementById('context-input').value;
            }

            fetch(generateUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                body: JSON.stringify(body)
            })
            .then(r => r.json())
            .then(data => {
                spinner.style.display = 'none';
                resultText.textContent = data.hasil;
                resultText.style.display = 'block';
                btnCopy.style.display = 'inline-flex';
                btnGunakan.style.display = 'inline-flex';
            })
            .catch(err => {
                spinner.style.display = 'none';
                resultArea.style.display = 'flex';
                resultArea.innerHTML = '<div class="flex flex-col items-center justify-center py-12"><div class="w-12 h-12 rounded-2xl bg-red-500/15 border border-red-500/20 flex items-center justify-center mb-3"><i class="bi bi-exclamation-triangle text-xl text-red-400"></i></div><p class="text-red-400 text-sm font-medium">Terjadi kesalahan. Silakan coba lagi.</p></div>';
            });
        });
    });

    btnCopy.addEventListener('click', function() {
        navigator.clipboard.writeText(resultText.textContent);
        this.innerHTML = '<i class="bi bi-check"></i> Copied!';
        setTimeout(() => { this.innerHTML = '<i class="bi bi-clipboard"></i> Copy'; }, 2000);
    });

    btnGunakan.addEventListener('click', function() {
        navigator.clipboard.writeText(resultText.textContent);
        alert('Hasil telah disalin. Silakan paste di form RPS.');
    });
});
</script>
@endpush

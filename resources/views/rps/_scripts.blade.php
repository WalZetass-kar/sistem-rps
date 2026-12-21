<script>
// ── Bobot realtime counter ────────────────────────────────────────────────────
function updateBobot() {
    const inputs = document.querySelectorAll('input[name*="[bobot]"]');
    let total = 0;
    inputs.forEach(i => total += parseFloat(i.value || 0));
    total = Math.round(total * 100) / 100;
    const el = document.getElementById('bobot-indicator');
    if (!el) return;
    el.textContent = `Total Bobot: ${total}%`;
    if (Math.abs(total - 100) < 0.01) {
        el.className = 'inline-flex items-center px-2.5 py-0.5 rounded-lg text-[11px] font-semibold bg-emerald-500/15 text-emerald-400 border border-emerald-500/20';
    } else if (total > 100) {
        el.className = 'inline-flex items-center px-2.5 py-0.5 rounded-lg text-[11px] font-semibold bg-red-500/15 text-red-400 border border-red-500/20';
    } else {
        el.className = 'inline-flex items-center px-2.5 py-0.5 rounded-lg text-[11px] font-semibold bg-amber-500/15 text-amber-400 border border-amber-500/20';
    }
}
document.querySelectorAll('input[name*="[bobot]"]').forEach(i => i.addEventListener('input', updateBobot));
updateBobot();

// ── AJAX: load CPMK when mata_kuliah changes ──────────────────────────────────
document.getElementById('mata_kuliah_id')?.addEventListener('change', function() {
    const mkId = this.value;
    const container = document.getElementById('cpmk-container');
    if (!mkId || !container) return;
    container.innerHTML = '<div class="flex items-center gap-2 text-xs text-slate-500 py-2"><span class="w-3 h-3 rounded-full border-2 border-blue-500/30 border-t-blue-500 animate-spin"></span> Memuat...</div>';
    fetch(`/ajax/cpmk?mata_kuliah_id=${mkId}`)
        .then(r => r.json())
        .then(data => {
            if (!data.length) {
                container.innerHTML = '<p class="text-xs text-slate-500">Tidak ada CPMK untuk mata kuliah ini. <a href="/cpmk" target="_blank" class="text-blue-400 hover:underline">Tambah CPMK</a></p>';
                return;
            }
            const esc = s => s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
            container.innerHTML = data.map(c => `
                <label class="flex items-start gap-2.5 cursor-pointer group">
                    <input class="mt-0.5 w-4 h-4 rounded border-white/20 bg-white/[.05] text-blue-500 focus:ring-blue-500/30" type="checkbox" name="cpmk_ids[]" value="${c.id}" id="cpmk_${c.id}">
                    <span class="text-xs text-slate-300 group-hover:text-white transition-colors">
                        <strong class="text-blue-400">${esc(c.kode_cpmk)}</strong>: ${esc(c.deskripsi.substring(0,70))}
                    </span>
                </label>
            `).join('');
        }).catch(() => {
            container.innerHTML = '<p class="text-xs text-red-400">Gagal memuat CPMK</p>';
        });
});
</script>

{{-- Data Umum --}}
<div class="p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm mb-4">
    <h3 class="text-sm font-semibold text-white mb-4 flex items-center gap-2">
        <div class="w-6 h-6 rounded-lg bg-blue-500/15 border border-blue-500/20 flex items-center justify-center">
            <i class="bi bi-info-circle text-blue-400 text-xs"></i>
        </div>
        Data Umum RPS
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
        <div class="md:col-span-3">
            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Mata Kuliah <span class="text-red-400">*</span></label>
            <select name="mata_kuliah_id" id="mata_kuliah_id" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all @error('mata_kuliah_id') border-red-500/50 @enderror" required>
                <option value="">-- Pilih Mata Kuliah --</option>
                @foreach($mataKuliah as $mk)
                <option value="{{ $mk->id }}" {{ old('mata_kuliah_id', $rps?->mata_kuliah_id) == $mk->id ? 'selected' : '' }}>
                    {{ $mk->kode_mk }} - {{ $mk->nama_mk }} ({{ $mk->sks }} SKS)
                </option>
                @endforeach
            </select>
            @error('mata_kuliah_id')<p class="text-xs text-red-400 mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Tahun Akademik <span class="text-red-400">*</span></label>
            <input type="text" name="tahun_akademik" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm placeholder-slate-600 focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all @error('tahun_akademik') border-red-500/50 @enderror"
                value="{{ old('tahun_akademik', $rps?->tahun_akademik) }}" placeholder="2024/2025" required>
            @error('tahun_akademik')<p class="text-xs text-red-400 mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="md:col-span-1">
            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Semester <span class="text-red-400">*</span></label>
            <select name="semester" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all @error('semester') border-red-500/50 @enderror" required>
                <option value="">-- Pilih --</option>
                @for($i=1;$i<=8;$i++)
                <option value="{{ $i }}" {{ old('semester', $rps?->semester) == $i ? 'selected' : '' }}>Semester {{ $i }}</option>
                @endfor
            </select>
            @error('semester')<p class="text-xs text-red-400 mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="md:col-span-3">
            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Kurikulum</label>
            <select name="kurikulum_id" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all">
                <option value="">-- Pilih Kurikulum --</option>
                @foreach($kurikulum as $k)
                <option value="{{ $k->id }}" {{ old('kurikulum_id', $rps?->kurikulum_id) == $k->id ? 'selected' : '' }}>
                    {{ $k->nama_kurikulum }} ({{ $k->tahun }})
                </option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-6">
            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Deskripsi Mata Kuliah</label>
            <textarea name="deskripsi" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm placeholder-slate-600 focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all resize-none autosave-field" rows="3" placeholder="Deskripsi singkat mata kuliah...">{{ old('deskripsi', $rps?->deskripsi) }}</textarea>
        </div>
    </div>
</div>

{{-- Capaian Pembelajaran Relasional --}}
<div class="p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm mb-4">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-sm font-semibold text-white flex items-center gap-2">
            <div class="w-6 h-6 rounded-lg bg-emerald-500/15 border border-emerald-500/20 flex items-center justify-center">
                <i class="bi bi-bullseye text-emerald-400 text-xs"></i>
            </div>
            Capaian Pembelajaran
        </h3>
        <span class="text-[11px] text-slate-500">Pilih CPL dan CPMK dari database</span>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">CPL (Capaian Pembelajaran Lulusan)</label>
            <div class="p-3 rounded-xl bg-white/[.03] border border-white/[.05] max-h-[200px] overflow-y-auto space-y-2 scrollbar-thin">
                @forelse($cpls as $cpl)
                <label class="flex items-start gap-2.5 cursor-pointer group">
                    <input type="checkbox" name="cpl_ids[]" value="{{ $cpl->id }}" id="cpl_{{ $cpl->id }}"
                        {{ in_array($cpl->id, old('cpl_ids', $rps?->cpls->pluck('id')->toArray() ?? [])) ? 'checked' : '' }}
                        class="mt-0.5 w-4 h-4 rounded border-white/20 bg-white/[.05] text-blue-500 focus:ring-blue-500/30">
                    <span class="text-xs text-slate-300 group-hover:text-white transition-colors">
                        <strong class="text-blue-400">{{ $cpl->kode_cpl }}</strong>: {{ Str::limit($cpl->deskripsi, 60) }}
                    </span>
                </label>
                @empty
                <p class="text-xs text-slate-500">Belum ada CPL. <a href="{{ route('cpl.index') }}" target="_blank" class="text-blue-400 hover:underline">Tambah CPL</a></p>
                @endforelse
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">CPMK <span class="text-slate-600 font-normal">(otomatis dari mata kuliah)</span></label>
            <div id="cpmk-container" class="p-3 rounded-xl bg-white/[.03] border border-white/[.05] max-h-[200px] overflow-y-auto space-y-2 scrollbar-thin">
                @if($rps && $rps->cpmks->isNotEmpty())
                    @foreach($rps->cpmks as $cpmk)
                    <label class="flex items-start gap-2.5 cursor-pointer group">
                        <input type="checkbox" name="cpmk_ids[]" value="{{ $cpmk->id }}" checked
                            class="mt-0.5 w-4 h-4 rounded border-white/20 bg-white/[.05] text-blue-500 focus:ring-blue-500/30">
                        <span class="text-xs text-slate-300 group-hover:text-white transition-colors">
                            <strong class="text-blue-400">{{ $cpmk->kode_cpmk }}</strong>: {{ Str::limit($cpmk->deskripsi, 60) }}
                        </span>
                    </label>
                    @endforeach
                @else
                    <p class="text-xs text-slate-500" id="cpmk-empty">Pilih mata kuliah terlebih dahulu</p>
                @endif
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Sub CPMK</label>
            <div id="sub-cpmk-container" class="p-3 rounded-xl bg-white/[.03] border border-white/[.05] max-h-[200px] overflow-y-auto space-y-2 scrollbar-thin">
                @if($rps && $rps->subCpmks->isNotEmpty())
                    @foreach($rps->subCpmks as $sub)
                    <label class="flex items-start gap-2.5 cursor-pointer group">
                        <input type="checkbox" name="sub_cpmk_ids[]" value="{{ $sub->id }}" checked
                            class="mt-0.5 w-4 h-4 rounded border-white/20 bg-white/[.05] text-blue-500 focus:ring-blue-500/30">
                        <span class="text-xs text-slate-300 group-hover:text-white transition-colors">
                            <strong class="text-blue-400">{{ $sub->kode_sub_cpmk }}</strong>: {{ Str::limit($sub->deskripsi, 60) }}
                        </span>
                    </label>
                    @endforeach
                @else
                    <p class="text-xs text-slate-500">Pilih CPMK terlebih dahulu</p>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Materi & Penilaian --}}
<div class="p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm mb-4">
    <h3 class="text-sm font-semibold text-white mb-4 flex items-center gap-2">
        <div class="w-6 h-6 rounded-lg bg-amber-500/15 border border-amber-500/20 flex items-center justify-center">
            <i class="bi bi-journal-text text-amber-400 text-xs"></i>
        </div>
        Materi dan Penilaian
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach([
            ['bahan_kajian','Bahan Kajian'],
            ['metode_pembelajaran','Metode Pembelajaran'],
            ['media_pembelajaran','Media Pembelajaran'],
            ['pengalaman_belajar','Pengalaman Belajar Mahasiswa'],
            ['kriteria_penilaian','Kriteria Penilaian'],
            ['bobot_penilaian','Bobot Penilaian'],
            ['referensi_utama','Referensi Utama'],
            ['referensi_pendukung','Referensi Pendukung'],
        ] as [$field, $label])
        <div>
            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">{{ $label }}</label>
            <textarea name="{{ $field }}" class="w-full px-3 py-2.5 rounded-xl bg-white/[.05] border border-white/[.08] text-slate-200 text-sm placeholder-slate-600 focus:outline-none focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/30 transition-all resize-none autosave-field" rows="3">{{ old($field, $rps?->$field) }}</textarea>
        </div>
        @endforeach
    </div>
</div>

{{-- Detail 16 Pertemuan --}}
<div class="p-5 rounded-2xl bg-white/[.03] border border-white/[.06] backdrop-blur-sm mb-4">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-sm font-semibold text-white flex items-center gap-2">
            <div class="w-6 h-6 rounded-lg bg-violet-500/15 border border-violet-500/20 flex items-center justify-center">
                <i class="bi bi-table text-violet-400 text-xs"></i>
            </div>
            Detail 16 Pertemuan
        </h3>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[11px] font-semibold bg-blue-500/15 text-blue-400 border border-blue-500/20">16 Pertemuan</span>
            <span id="bobot-indicator" class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-[11px] font-semibold bg-white/[.05] text-slate-400 border border-white/[.06]">Total Bobot: 0%</span>
        </div>
    </div>
    <div class="overflow-x-auto -mx-5 px-5">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-white/[.06]">
                    <th class="text-center px-3 py-3 text-[10px] font-semibold text-slate-400 uppercase tracking-wider w-12">Ptm</th>
                    <th class="text-left px-3 py-3 text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Kemampuan Akhir</th>
                    <th class="text-left px-3 py-3 text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Bahan Kajian/Materi</th>
                    <th class="text-left px-3 py-3 text-[10px] font-semibold text-slate-400 uppercase tracking-wider w-28">Metode</th>
                    <th class="text-left px-3 py-3 text-[10px] font-semibold text-slate-400 uppercase tracking-wider w-24">Waktu</th>
                    <th class="text-left px-3 py-3 text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Pengalaman Belajar</th>
                    <th class="text-left px-3 py-3 text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Indikator</th>
                    <th class="text-left px-3 py-3 text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Kriteria</th>
                    <th class="text-center px-3 py-3 text-[10px] font-semibold text-slate-400 uppercase tracking-wider w-20">Bobot(%)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/[.04]">
                @for($i = 0; $i < 16; $i++)
                @php $d = $rps?->details[$i] ?? null; @endphp
                <tr class="hover:bg-white/[.02] transition-colors">
                    <td class="text-center py-2 px-3 text-xs font-bold text-slate-400">{{ $i+1 }}</td>
                    <td class="px-1 py-1"><textarea name="details[{{ $i }}][kemampuan_akhir]" class="w-full px-2 py-1.5 rounded-lg bg-transparent border border-transparent text-slate-300 text-xs focus:outline-none focus:border-blue-500/30 focus:bg-white/[.03] transition-all resize-none" rows="2">{{ old("details.{$i}.kemampuan_akhir", $d?->kemampuan_akhir) }}</textarea></td>
                    <td class="px-1 py-1"><textarea name="details[{{ $i }}][materi]" class="w-full px-2 py-1.5 rounded-lg bg-transparent border border-transparent text-slate-300 text-xs focus:outline-none focus:border-blue-500/30 focus:bg-white/[.03] transition-all resize-none" rows="2">{{ old("details.{$i}.materi", $d?->materi) }}</textarea></td>
                    <td class="px-1 py-1"><input type="text" name="details[{{ $i }}][metode]" class="w-full px-2 py-1.5 rounded-lg bg-transparent border border-transparent text-slate-300 text-xs focus:outline-none focus:border-blue-500/30 focus:bg-white/[.03] transition-all" value="{{ old("details.{$i}.metode", $d?->metode) }}"></td>
                    <td class="px-1 py-1"><input type="text" name="details[{{ $i }}][waktu]" class="w-full px-2 py-1.5 rounded-lg bg-transparent border border-transparent text-slate-300 text-xs focus:outline-none focus:border-blue-500/30 focus:bg-white/[.03] transition-all" value="{{ old("details.{$i}.waktu", $d?->waktu) }}" placeholder="2x50 mnt"></td>
                    <td class="px-1 py-1"><textarea name="details[{{ $i }}][pengalaman_belajar]" class="w-full px-2 py-1.5 rounded-lg bg-transparent border border-transparent text-slate-300 text-xs focus:outline-none focus:border-blue-500/30 focus:bg-white/[.03] transition-all resize-none" rows="2">{{ old("details.{$i}.pengalaman_belajar", $d?->pengalaman_belajar) }}</textarea></td>
                    <td class="px-1 py-1"><textarea name="details[{{ $i }}][indikator]" class="w-full px-2 py-1.5 rounded-lg bg-transparent border border-transparent text-slate-300 text-xs focus:outline-none focus:border-blue-500/30 focus:bg-white/[.03] transition-all resize-none" rows="2">{{ old("details.{$i}.indikator", $d?->indikator) }}</textarea></td>
                    <td class="px-1 py-1"><textarea name="details[{{ $i }}][kriteria]" class="w-full px-2 py-1.5 rounded-lg bg-transparent border border-transparent text-slate-300 text-xs focus:outline-none focus:border-blue-500/30 focus:bg-white/[.03] transition-all resize-none" rows="2">{{ old("details.{$i}.kriteria", $d?->kriteria) }}</textarea></td>
                    <td class="px-1 py-1"><input type="number" name="details[{{ $i }}][bobot]" class="w-full px-2 py-1.5 rounded-lg bg-transparent border border-transparent text-slate-300 text-xs text-center focus:outline-none focus:border-blue-500/30 focus:bg-white/[.03] transition-all" value="{{ old("details.{$i}.bobot", $d?->bobot) }}" min="0" max="100" step="0.5"></td>
                </tr>
                @endfor
            </tbody>
        </table>
    </div>
</div>

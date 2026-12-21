<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>RPS - {{ $rps->mataKuliah?->nama_mk }}</title>
@php use SimpleSoftwareIO\QrCode\Facades\QrCode; @endphp
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family: Arial, sans-serif; font-size: 8.5pt; color: #000; line-height: 1.3; }

/* ── KOP ─────────────────────────────────────────────────────── */
.kop-wrap { border: 2.5px solid #1e40af; border-radius: 4px; margin-bottom: 6px; overflow: hidden; }
.kop-inner { display: table; width: 100%; }
.kop-logo-cell { display: table-cell; width: 75px; vertical-align: middle; text-align: center;
    padding: 6px; background: #f0f4ff; border-right: 1.5px solid #1e40af; }
.kop-logo-cell img { max-width: 60px; max-height: 60px; }
.kop-text-cell { display: table-cell; vertical-align: middle; text-align: center; padding: 6px 10px; }
.kop-text-cell .inst { font-size: 12pt; font-weight: bold; color: #1e40af; text-transform: uppercase; letter-spacing: .3px; }
.kop-text-cell .prodi { font-size: 9.5pt; font-weight: bold; color: #1e40af; margin-top: 1px; }
.kop-text-cell .alamat { font-size: 7pt; color: #555; margin-top: 2px; }
.kop-text-cell .title-rps { font-size: 10pt; font-weight: bold; color: #fff; background: #1e40af;
    margin-top: 5px; padding: 3px 0; letter-spacing: .5px; }
.kop-right-cell { display: table-cell; width: 130px; vertical-align: middle; text-align: center;
    padding: 6px; border-left: 1.5px solid #1e40af; background: #f0f4ff; font-size: 7pt; }
.kop-right-cell .doc-no { font-weight: bold; color: #1e40af; font-size: 7.5pt; }

/* ── TABEL UMUM ──────────────────────────────────────────────── */
table { width: 100%; border-collapse: collapse; margin-bottom: 5px; }
td, th { border: 1px solid #aaa; padding: 2.5px 5px; vertical-align: top; font-size: 8pt; }
.th-section { background: #1e40af; color: #fff; font-weight: bold; text-align: center;
    font-size: 8.5pt; padding: 3px; letter-spacing: .3px; }
.th-sub { background: #dce8ff; font-weight: bold; font-size: 8pt; }
.lbl { font-weight: bold; width: 28%; background: #f7f9ff; }
.sep { width: 2%; text-align: center; }

/* ── TANDA TANGAN ────────────────────────────────────────────── */
.ttd-wrap { display: table; width: 100%; border-collapse: collapse; margin-bottom: 5px; }
.ttd-cell { display: table-cell; width: 33.33%; border: 1px solid #aaa; text-align: center;
    padding: 5px 4px; vertical-align: top; font-size: 7.5pt; }
.ttd-title { font-weight: bold; font-size: 7.5pt; color: #1e40af; border-bottom: 1px solid #dce8ff;
    padding-bottom: 3px; margin-bottom: 3px; }
.ttd-space { height: 48px; display: flex; align-items: center; justify-content: center; }
.ttd-space img { max-height: 44px; max-width: 110px; }
.ttd-name { font-weight: bold; font-size: 8pt; border-top: 1px solid #aaa; padding-top: 3px; margin-top: 3px; }
.ttd-sub { font-size: 7pt; color: #555; }

/* ── TABEL PERTEMUAN ─────────────────────────────────────────── */
.ptm th { background: #1e40af; color: #fff; text-align: center; font-size: 7.5pt;
    font-weight: bold; padding: 3px 2px; }
.ptm td { font-size: 7pt; padding: 2px 3px; vertical-align: top; }
.ptm tr:nth-child(even) td { background: #f7f9ff; }
.ptm .no { text-align: center; font-weight: bold; width: 3%; }
.ptm .pct { text-align: center; width: 5%; }

/* ── EVALUASI ────────────────────────────────────────────────── */
.eval th { background: #1e40af; color: #fff; font-size: 8pt; padding: 3px; }
.eval td { font-size: 8pt; }
.eval .center { text-align: center; }
.eval .bold { font-weight: bold; }

/* ── BADGE CPL ───────────────────────────────────────────────── */
.badge-cpl { display: inline-block; background: #1e40af; color: #fff; border-radius: 3px;
    padding: 1px 5px; font-size: 7pt; font-weight: bold; margin-right: 3px; }
.badge-cpmk { display: inline-block; background: #0891b2; color: #fff; border-radius: 3px;
    padding: 1px 5px; font-size: 7pt; font-weight: bold; margin-right: 3px; }

.pre { white-space: pre-wrap; }
.center { text-align: center; }
.bold { font-weight: bold; }
.footer-doc { text-align: center; font-size: 6.5pt; color: #777; margin-top: 6px;
    border-top: 1px solid #dce8ff; padding-top: 4px; }

/* Watermark */
.watermark {
    position: fixed; top: 50%; left: 50%;
    transform: translate(-50%, -50%) rotate(-35deg);
    font-size: 72pt; font-weight: 900;
    opacity: 0.06; z-index: -1; white-space: nowrap;
    pointer-events: none;
    @if($rps->status === 'draft') color: #6b7280;
    @elseif($rps->status === 'revisi') color: #dc2626;
    @elseif($rps->status === 'disetujui') color: #16a34a;
    @else color: #1e40af; @endif
}

/* QR area */
.qr-area { text-align: center; font-size: 6.5pt; color: #555; }
.qr-area img { max-width: 55px; max-height: 55px; }
</style>
</head>
<body>

{{-- Watermark --}}
@if($rps->status !== 'disetujui')
<div class="watermark">{{ strtoupper($rps->status) }}</div>
@endif

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- KOP --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div class="kop-wrap">
  <div class="kop-inner">
    <div class="kop-logo-cell">
      @if($setting->logo && file_exists(public_path('storage/' . $setting->logo)))
        <img src="{{ public_path('storage/' . $setting->logo) }}" alt="Logo">
      @else
        <img src="{{ public_path('images/logo.svg') }}" alt="Logo">
      @endif
    </div>
    <div class="kop-text-cell">
      <div class="inst">{{ $setting->nama_kampus ?? 'SISTEM RPS' }}</div>
      <div class="prodi">PROGRAM STUDI {{ strtoupper($rps->prodi?->nama_prodi) }}</div>
      @if($setting->alamat)<div class="alamat">{{ $setting->alamat }}@if($setting->telepon) | Telp: {{ $setting->telepon }}@endif</div>@endif
      <div class="title-rps">RENCANA PEMBELAJARAN SEMESTER (RPS)</div>
    </div>
    <div class="kop-right-cell">
      <div style="color:#555;font-size:6.5pt">No. Dokumen</div>
      <div class="doc-no">{{ $rps->nomor_dokumen ?? $rps->kode_rps }}</div>
      <div style="margin-top:4px;color:#555;font-size:6.5pt">Tgl. Penyusunan</div>
      <div style="font-weight:bold">{{ $rps->created_at->format('d/m/Y') }}</div>
      @if($rps->kurikulum)
      <div style="margin-top:4px;color:#555;font-size:6.5pt">Kurikulum</div>
      <div style="font-weight:bold;font-size:7pt">{{ $rps->kurikulum->nama_kurikulum }}</div>
      @endif
      @if(isset($verifyUrl))
      <div style="margin-top:6px" class="qr-area">
        {!! QrCode::size(55)->generate($verifyUrl) !!}
        <div>Scan untuk verifikasi</div>
      </div>
      @endif
    </div>
  </div>
</div>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- IDENTITAS MATA KULIAH --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<table>
  <tr><td colspan="6" class="th-section">IDENTITAS MATA KULIAH</td></tr>
  <tr>
    <td class="lbl">Nama Mata Kuliah</td><td class="sep">:</td>
    <td><strong>{{ $rps->mataKuliah?->nama_mk }}</strong></td>
    <td class="lbl">Kode Mata Kuliah</td><td class="sep">:</td>
    <td>{{ $rps->mataKuliah?->kode_mk }}</td>
  </tr>
  <tr>
    <td class="lbl">Bobot (SKS)</td><td class="sep">:</td>
    <td>{{ $rps->mataKuliah?->sks }} SKS</td>
    <td class="lbl">Semester</td><td class="sep">:</td>
    <td>{{ $rps->semester }}</td>
  </tr>
  <tr>
    <td class="lbl">Tahun Akademik</td><td class="sep">:</td>
    <td>{{ $rps->tahun_akademik }}</td>
    <td class="lbl">Program Studi</td><td class="sep">:</td>
    <td>{{ $rps->prodi?->nama_prodi }} ({{ $rps->prodi?->jenjang }})</td>
  </tr>
</table>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- PENGESAHAN / TANDA TANGAN --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<table style="margin-bottom:5px">
  <tr><td colspan="3" class="th-section">PENGESAHAN</td></tr>
  <tr>
    <td style="width:33%;text-align:center;padding:5px 4px">
      <div class="ttd-title">Pengembang RPS</div>
      @php $dosenSig = $rps->dosen?->user?->digitalSignature ?? null; @endphp
      <div class="ttd-space">
        @if($dosenSig && file_exists(public_path('storage/' . $dosenSig->file_ttd)))
          <img src="{{ public_path('storage/' . $dosenSig->file_ttd) }}" alt="TTD">
        @endif
      </div>
      <div class="ttd-name">{{ $rps->dosen?->nama_lengkap }}</div>
      <div class="ttd-sub">NIDN: {{ $rps->dosen?->nidn }}</div>
    </td>
    <td style="width:33%;text-align:center;padding:5px 4px">
      <div class="ttd-title">Koordinator Bidang Keahlian</div>
      <div class="ttd-space"></div>
      <div class="ttd-name">___________________________</div>
      <div class="ttd-sub">&nbsp;</div>
    </td>
    <td style="width:33%;text-align:center;padding:5px 4px">
      <div class="ttd-title">Kepala Program Studi</div>
      @php $approverSig = $rps->approvedBy?->digitalSignature ?? null; @endphp
      <div class="ttd-space">
        @if($approverSig && file_exists(public_path('storage/' . $approverSig->file_ttd)))
          <img src="{{ public_path('storage/' . $approverSig->file_ttd) }}" alt="TTD">
        @endif
      </div>
      @if($rps->approvedBy)
        <div class="ttd-name">{{ $rps->approvedBy->name }}</div>
        <div class="ttd-sub">Disetujui: {{ $rps->approved_at?->format('d/m/Y') }}</div>
      @else
        <div class="ttd-name">{{ $setting->nama_kaprodi ?? '___________________________' }}</div>
        <div class="ttd-sub">&nbsp;</div>
      @endif
    </td>
  </tr>
</table>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- CAPAIAN PEMBELAJARAN --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<table>
  <tr><td colspan="3" class="th-section">CAPAIAN PEMBELAJARAN</td></tr>
  <tr><td colspan="3" class="th-sub">CPL – PRODI yang Dibebankan pada Mata Kuliah</td></tr>
  @forelse($rps->cpls as $cpl)
  <tr>
    <td style="width:10%"><span class="badge-cpl">{{ $cpl->kode_cpl }}</span></td>
    <td colspan="2">{{ $cpl->deskripsi }}</td>
  </tr>
  @empty
  <tr><td colspan="3" style="color:#888;font-style:italic;text-align:center">Belum ada CPL yang dipilih</td></tr>
  @endforelse
  <tr><td colspan="3" class="th-sub">CPMK (Capaian Pembelajaran Mata Kuliah)</td></tr>
  @forelse($rps->cpmks as $cpmk)
  <tr>
    <td style="width:10%"><span class="badge-cpmk">{{ $cpmk->kode_cpmk }}</span></td>
    <td colspan="2">{{ $cpmk->deskripsi }}</td>
  </tr>
  @empty
  <tr><td colspan="3" style="color:#888;font-style:italic;text-align:center">Belum ada CPMK yang dipilih</td></tr>
  @endforelse
</table>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- DESKRIPSI & BAHAN KAJIAN --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<table>
  <tr><td colspan="4" class="th-section">DESKRIPSI SINGKAT DAN BAHAN KAJIAN</td></tr>
  <tr>
    <td class="lbl">Deskripsi Singkat MK</td><td class="sep">:</td>
    <td colspan="2" class="pre">{{ $rps->deskripsi ?? '-' }}</td>
  </tr>
  <tr>
    <td class="lbl">Bahan Kajian / Materi</td><td class="sep">:</td>
    <td colspan="2" class="pre">{{ $rps->bahan_kajian ?? '-' }}</td>
  </tr>
  <tr>
    <td class="lbl">Metode Pembelajaran</td><td class="sep">:</td>
    <td>{{ $rps->metode_pembelajaran ?? '-' }}</td>
    <td style="width:30%"><strong>Dosen Pengampu:</strong> {{ $rps->dosen?->nama_lengkap }}</td>
  </tr>
  <tr>
    <td class="lbl">Media Pembelajaran</td><td class="sep">:</td>
    <td colspan="2">{{ $rps->media_pembelajaran ?? '-' }}</td>
  </tr>
  <tr>
    <td class="lbl">Pustaka</td><td class="sep">:</td>
    <td colspan="2" class="pre">{{ trim(($rps->referensi_utama ?? '') . ($rps->referensi_pendukung ? "\n" . $rps->referensi_pendukung : '')) ?: '-' }}</td>
  </tr>
</table>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- TABEL 16 PERTEMUAN --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<table class="ptm">
  <thead>
    <tr>
      <th class="no">Mg.</th>
      <th style="width:15%">Sub-CPMK / Kemampuan Akhir</th>
      <th style="width:15%">Bahan Kajian (Materi)</th>
      <th style="width:11%">Bentuk & Metode Pembelajaran</th>
      <th style="width:6%">Estimasi Waktu</th>
      <th style="width:15%">Pengalaman Belajar Mahasiswa</th>
      <th style="width:12%">Kriteria & Bentuk Penilaian</th>
      <th style="width:12%">Indikator</th>
      <th class="pct">Bobot</th>
    </tr>
    <tr>
      <th>(1)</th><th>(2)</th><th>(3)</th><th>(4)</th>
      <th>(5)</th><th>(6)</th><th>(7)</th><th>(8)</th><th>(9)</th>
    </tr>
  </thead>
  <tbody>
    @foreach($rps->details as $d)
    <tr>
      <td class="no">{{ $d->pertemuan_ke }}</td>
      <td class="pre">{{ $d->kemampuan_akhir }}</td>
      <td class="pre">{{ $d->materi }}</td>
      <td>{{ $d->metode }}</td>
      <td class="center">{{ $d->waktu }}</td>
      <td class="pre">{{ $d->pengalaman_belajar }}</td>
      <td>{{ $d->kriteria }}</td>
      <td>{{ $d->indikator }}</td>
      <td class="pct">{{ $d->bobot ? $d->bobot.'%' : '' }}</td>
    </tr>
    @endforeach
  </tbody>
</table>

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- KOMPONEN & KRITERIA EVALUASI --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<table style="width:48%;display:inline-table;vertical-align:top;margin-right:2%" class="eval">
  <tr><td colspan="3" class="th-section">B. KOMPONEN EVALUASI</td></tr>
  <tr><th style="width:8%">No.</th><th>Aspek Penilaian</th><th style="width:18%">%</th></tr>
  <tr><td class="center">1</td><td>Kehadiran</td><td class="center">15%</td></tr>
  <tr><td class="center">2</td><td>Formatif (Sikap, Attitude, Karakter)</td><td class="center">15%</td></tr>
  <tr><td class="center">3</td><td>Tugas (Project, Quiz, Latihan)</td><td class="center">20%</td></tr>
  <tr><td class="center">4</td><td>Ujian Tengah Semester (UTS)</td><td class="center">20%</td></tr>
  <tr><td class="center">5</td><td>Ujian Akhir Semester (UAS)</td><td class="center">30%</td></tr>
  <tr><td class="center bold" colspan="2">Total</td><td class="center bold">100%</td></tr>
</table>
<table style="width:48%;display:inline-table;vertical-align:top" class="eval">
  <tr><td colspan="3" class="th-section">C. KRITERIA EVALUASI</td></tr>
  <tr><th style="width:12%">Nilai</th><th>Sebutan</th><th style="width:35%">Rentang</th></tr>
  <tr><td class="center bold">A</td><td>Sangat Baik (Cumlaude)</td><td class="center">81 – 100</td></tr>
  <tr><td class="center bold">B</td><td>Baik (Memuaskan)</td><td class="center">70 – 80</td></tr>
  <tr><td class="center bold">C</td><td>Cukup</td><td class="center">60 – 69</td></tr>
  <tr><td class="center bold">D</td><td>Kurang</td><td class="center">50 – 59</td></tr>
  <tr><td class="center bold">E</td><td>Tidak Lulus / Gagal</td><td class="center">&lt; 50</td></tr>
</table>

<div class="footer-doc">
  {{ $setting->footer_pdf ?? 'Dokumen ini diterbitkan oleh ' . ($setting->nama_kampus ?? 'Sistem RPS') }}
  &nbsp;|&nbsp; Dicetak: {{ now()->format('d/m/Y H:i') }}
  @if($rps->status === 'disetujui') &nbsp;|&nbsp; <strong>DOKUMEN RESMI TELAH DISETUJUI</strong> @endif
</div>

</body>
</html>

@extends('layouts.app')
@section('title', 'Edit RPS')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h5 class="mb-0 fw-bold"><i class="bi bi-pencil me-2"></i>Edit RPS</h5>
        <small class="text-muted">{{ $rps->kode_rps }}</small>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <span id="autosave-status" class="text-muted small d-none"><i class="bi bi-cloud-check me-1"></i>Tersimpan <span id="autosave-time"></span></span>
        <a href="{{ route('rps.show', $rps) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>
</div>
<div class="content-area">
    @if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    <form action="{{ route('rps.update', $rps) }}" method="POST" id="rpsForm">
        @csrf @method('PUT')
        @include('rps._form')
        <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Simpan Perubahan</button>
            <a href="{{ route('rps.show', $rps) }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
@push('scripts')
<script>
// Auto-save draft every 30 seconds
@if($rps && in_array($rps->status, ['draft','revisi']))
const autosaveUrl = '{{ route("rps.autosave", $rps) }}';
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

function autosave() {
    const fields = ['deskripsi','bahan_kajian','metode_pembelajaran','media_pembelajaran',
                    'pengalaman_belajar','kriteria_penilaian','bobot_penilaian','referensi_utama','referensi_pendukung'];
    const data = new FormData();
    data.append('_token', csrfToken);
    fields.forEach(f => {
        const el = document.querySelector(`[name="${f}"]`);
        if (el) data.append(f, el.value);
    });
    fetch(autosaveUrl, { method: 'POST', body: data })
        .then(r => r.json())
        .then(d => {
            if (d.saved) {
                document.getElementById('autosave-status').classList.remove('d-none');
                document.getElementById('autosave-time').textContent = d.time;
            }
        }).catch(() => {});
}
setInterval(autosave, 30000);
@endif
</script>
@include('rps._scripts')
@endpush

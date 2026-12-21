@extends('layouts.app')
@section('title', 'Riwayat Approval - ' . ($rps->mataKuliah?->nama_mk ?? 'RPS'))
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4><i class="bi bi-clock-history"></i> Riwayat Approval - {{ $rps->mataKuliah?->nama_mk ?? 'RPS #'.$rps->id }}</h4>
        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">
            @forelse($histories as $h)
            <div class="d-flex mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                <div class="me-3">
                    @if($h->aksi === 'approve')
                        <div class="rounded-circle bg-success bg-opacity-10 p-2"><i class="bi bi-check-circle-fill text-success fs-5"></i></div>
                    @elseif($h->aksi === 'revisi')
                        <div class="rounded-circle bg-danger bg-opacity-10 p-2"><i class="bi bi-x-circle-fill text-danger fs-5"></i></div>
                    @else
                        <div class="rounded-circle bg-warning bg-opacity-10 p-2"><i class="bi bi-arrow-repeat text-warning fs-5"></i></div>
                    @endif
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between">
                        <div>
                            <span class="badge bg-{{ $h->aksi === 'approve' ? 'success' : ($h->aksi === 'revisi' ? 'danger' : 'warning') }}">{{ ucfirst($h->aksi) }}</span>
                            <strong class="ms-2">{{ $h->user?->name ?? '-' }}</strong>
                        </div>
                        <small class="text-muted">{{ $h->created_at->format('d M Y H:i') }}</small>
                    </div>
                    @if($h->catatan)
                        <p class="text-muted mt-1 mb-0"><i class="bi bi-chat-left-text"></i> {{ $h->catatan }}</p>
                    @endif
                </div>
            </div>
            @empty
            <div class="text-center text-muted py-4"><i class="bi bi-inbox fs-1 d-block mb-2"></i> Belum ada riwayat approval.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

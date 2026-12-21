@extends('layouts.app')
@section('title', 'Buat RPS Baru')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2"></i>Buat RPS Baru</h5>
    <a href="{{ route('rps.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>
<div class="content-area">
    @if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    <form action="{{ route('rps.store') }}" method="POST" id="rpsForm">
        @csrf
        @include('rps._form', ['rps' => null])
        <div class="d-flex gap-2 mt-3">
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Simpan Draft</button>
            <a href="{{ route('rps.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
@push('scripts')
@include('rps._scripts')
@endpush

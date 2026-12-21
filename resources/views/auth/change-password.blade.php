@extends('layouts.app')
@section('title', 'Ubah Password')
@section('content')
<div class="page-header">
    <h5 class="mb-0 fw-bold"><i class="bi bi-key me-2"></i>Ubah Password</h5>
</div>
<div class="content-area">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>
                    @endif
                    <form action="{{ route('change-password') }}" method="POST">
                        @csrf @method('POST')
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password Saat Ini</label>
                            <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                            @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password Baru</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-2"></i>Simpan Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

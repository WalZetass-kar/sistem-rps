@extends('layouts.auth')
@section('title', 'Reset Password')
@section('content')
<h5>Reset Password</h5>
<p class="sub">Masukkan password baru Anda</p>
@if($errors->any())
<div class="alert-glass mb-3">
    <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
</div>
@endif
<form action="{{ route('password.update') }}" method="POST">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <div class="mb-3">
        <label class="form-label">Email</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" class="form-control" placeholder="email@contoh.ac.id" required autofocus>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Password Baru</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required minlength="8">
        </div>
    </div>
    <div class="mb-4">
        <label class="form-label">Konfirmasi Password</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required minlength="8">
        </div>
    </div>
    <button type="submit" class="btn-login">
        <span><i class="bi bi-check-lg me-2"></i>Reset Password</span>
    </button>
</form>
@endsection

@extends('layouts.auth')
@section('title', 'Lupa Password')
@section('content')
<h5>Lupa Password</h5>
<p class="sub">Masukkan email Anda untuk mereset password</p>
@if(session('success'))
<div class="alert" style="background:rgba(16,185,129,.15);border:1px solid rgba(16,185,129,.3);color:#6ee7b7;border-radius:10px;padding:.65rem 1rem;font-size:.85rem;">
    <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
</div>
@endif
@if($errors->any())
<div class="alert-glass mb-3">
    <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
</div>
@endif
<form action="{{ route('password.email') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Email</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="email@contoh.ac.id" required autofocus>
        </div>
    </div>
    <button type="submit" class="btn-login">
        <span><i class="bi bi-send me-2"></i>Kirim Link Reset</span>
    </button>
</form>
@endsection

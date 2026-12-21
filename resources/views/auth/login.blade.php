@extends('layouts.auth')
@section('title', 'Login')
@section('content')

<div class="mb-8">
    <h2 class="text-2xl font-bold text-white mb-2">Selamat Datang</h2>
    <p class="text-gray-400 text-sm">Masuk ke akun Anda untuk melanjutkan</p>
</div>

@if($errors->any())
<div class="mb-6 px-4 py-3 rounded-xl bg-red-500/10 border border-red-500/20 text-red-300 text-sm flex items-center gap-2">
    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
    </svg>
    {{ $errors->first() }}
</div>
@endif

<form action="{{ route('login') }}" method="POST" id="loginForm">
    @csrf

    <!-- Email Field -->
    <div class="mb-5" x-data="{ focused: false, filled: '{{ old('email') }}' !== '' }">
        <div class="relative">
            <input
                type="email"
                name="email"
                id="email"
                class="peer w-full bg-white/5 border border-white/10 rounded-xl px-4 pt-6 pb-2 text-white text-sm outline-none transition-all duration-300 placeholder-transparent
                    focus:border-indigo-500/50 focus:bg-white/[0.07] focus:shadow-[0_0_0_3px_rgba(99,102,241,0.15)]"
                placeholder="email@contoh.ac.id"
                value="{{ old('email') }}"
                required
                autofocus
                @focus="focused = true"
                @blur="focused = false; filled = $el.value !== ''"
            >
            <label
                for="email"
                class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm pointer-events-none transition-all duration-200
                    peer-focus:top-2.5 peer-focus:text-[10px] peer-focus:text-indigo-400
                    peer-[:not(:placeholder-shown)]:top-2.5 peer-[:not(:placeholder-shown)]:text-[10px] peer-[:not(:placeholder-shown)]:text-gray-400"
            >
                Alamat Email
            </label>
            <div class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 transition-colors duration-200 peer-focus:text-indigo-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Password Field -->
    <div class="mb-5" x-data="{ show: false }">
        <div class="relative">
            <input
                :type="show ? 'text' : 'password'"
                name="password"
                id="passwordInput"
                class="peer w-full bg-white/5 border border-white/10 rounded-xl px-4 pt-6 pb-2 pr-24 text-white text-sm outline-none transition-all duration-300 placeholder-transparent
                    focus:border-indigo-500/50 focus:bg-white/[0.07] focus:shadow-[0_0_0_3px_rgba(99,102,241,0.15)]"
                placeholder="••••••••"
                required
            >
            <label
                for="passwordInput"
                class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm pointer-events-none transition-all duration-200
                    peer-focus:top-2.5 peer-focus:text-[10px] peer-focus:text-indigo-400
                    peer-[:not(:placeholder-shown)]:top-2.5 peer-[:not(:placeholder-shown)]:text-[10px] peer-[:not(:placeholder-shown)]:text-gray-400"
            >
                Kata Sandi
            </label>
            <div class="absolute right-4 top-1/2 -translate-y-1/2 flex items-center gap-1">
                <button
                    type="button"
                    @click="show = !show"
                    class="text-gray-500 hover:text-gray-300 transition-colors duration-200 p-1"
                    aria-label="Toggle password visibility"
                >
                    <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Remember Me -->
    <div class="flex items-center justify-between mb-8">
        <label class="flex items-center gap-2.5 cursor-pointer group">
            <div class="relative" x-data="{ checked: false }">
                <input
                    type="checkbox"
                    name="remember"
                    id="remember"
                    class="sr-only peer"
                    @change="checked = $el.checked"
                >
                <div class="w-4 h-4 rounded border border-white/20 bg-white/5 transition-all duration-200
                    peer-checked:bg-indigo-500 peer-checked:border-indigo-500
                    group-hover:border-white/40 flex items-center justify-center">
                    <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>
            <span class="text-sm text-gray-400 group-hover:text-gray-300 transition-colors">Ingat saya</span>
        </label>
        <a href="{{ route('password.request') }}" class="text-sm text-indigo-400 hover:text-indigo-300 transition-colors duration-200">
            Lupa password?
        </a>
    </div>

    <!-- Submit Button -->
    <button
        type="submit"
        id="loginBtn"
        class="group relative w-full h-12 rounded-xl font-semibold text-sm text-white overflow-hidden transition-all duration-300 hover:shadow-[0_0_24px_rgba(99,102,241,0.4)] hover:-translate-y-0.5 active:translate-y-0"
    >
        <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 via-purple-600 to-indigo-600 bg-[length:200%_100%] group-hover:animate-gradient"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-indigo-600 via-purple-600 to-indigo-600 opacity-0 group-hover:opacity-100 transition-opacity blur-xl"></div>
        <span class="relative flex items-center justify-center gap-2" id="btnText">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
            </svg>
            Masuk
        </span>
        <span class="relative hidden items-center justify-center gap-2" id="btnSpinner">
            <svg class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"/>
            </svg>
            Memproses...
        </span>
    </button>

    <style>
        @keyframes gradient-shift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .animate-gradient {
            animation: gradient-shift 3s ease infinite;
        }
    </style>
</form>

@push('scripts')
<script>
document.getElementById('loginForm').addEventListener('submit', function() {
    document.getElementById('btnText').classList.add('hidden');
    document.getElementById('btnSpinner').classList.remove('hidden');
    document.getElementById('btnSpinner').classList.add('flex');
    document.getElementById('loginBtn').disabled = true;
    document.getElementById('loginBtn').classList.add('opacity-70', 'cursor-not-allowed');
});
</script>
@endpush
@endsection

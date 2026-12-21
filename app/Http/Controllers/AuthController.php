<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Models\ActivityLog;
use App\Models\SecurityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public function showLogin()
    {
        return auth()->check()
            ? redirect()->route('dashboard')
            : view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        $key = 'login:' . $request->ip();

        // Cek apakah sudah terlalu banyak percobaan
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            SecurityLog::catat('brute_force', null, ['email' => $request->email, 'ip' => $request->ip()]);
            return back()->withErrors(['email' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik."])->withInput();
        }

        if (!Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            RateLimiter::hit($key, 120); // lockout 2 menit
            SecurityLog::catat('login_failed', null, ['email' => $request->email]);
            return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
        }

        if (auth()->user()->status === 'nonaktif') {
            SecurityLog::catat('login_blocked', auth()->id(), ['reason' => 'akun nonaktif']);
            Auth::logout();
            return back()->withErrors(['email' => 'Akun Anda telah dinonaktifkan.']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        ActivityLog::log('Login', 'User berhasil login');

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        ActivityLog::log('Logout', 'User logout');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function showChangePassword()
    {
        return view('auth.change-password');
    }

    public function changePassword(ChangePasswordRequest $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, auth()->user()->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah.']);
        }

        auth()->user()->update(['password' => $request->password]);
        SecurityLog::catat('password_change', auth()->id());
        ActivityLog::log('Ubah Password', 'User mengubah password');
        return back()->with('success', 'Password berhasil diubah.');
    }
}

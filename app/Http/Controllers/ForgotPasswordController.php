<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Database\QueryException;
class ForgotPasswordController extends Controller {
    public function showForm() {
        return view('auth.forgot-password');
    }
    public function sendReset(Request $request) {
        $request->validate(['email' => 'required|email']);
        $user = User::where('email', $request->email)->first();
        if ($user) {
            $token = Str::random(64);
            try {
                \DB::table('password_reset_tokens')->insert([
                    'email' => $user->email,
                    'token' => \Illuminate\Support\Facades\Hash::make($token),
                    'created_at' => now(),
                ]);
            } catch (QueryException $e) {
                \DB::table('password_reset_tokens')->where('email', $user->email)->update([
                    'token' => \Illuminate\Support\Facades\Hash::make($token),
                    'created_at' => now(),
                ]);
            }
        }
        return back()->with('success', 'Jika email terdaftar, link reset password telah dikirim. (Demo: token = ' . ($token ?? 'N/A') . ')');
    }
    public function showResetForm($token) {
        return view('auth.reset-password', ['token' => $token]);
    }
    public function reset(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
            'token' => 'required',
        ]);
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak terdaftar.']);
        }
        $user->update(['password' => $request->password]);
        \DB::table('password_reset_tokens')->where('email', $request->email)->delete();
        return redirect()->route('login')->with('success', 'Password berhasil direset. Silakan login.');
    }
}

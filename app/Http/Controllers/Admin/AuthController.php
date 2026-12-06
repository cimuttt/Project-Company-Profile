<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Autentikasi MANUAL (tanpa Breeze, Laravel UI, Jetstream, Fortify, atau package lain).
 *
 * Alur:
 * 1. Cari user berdasarkan email.
 * 2. Cocokkan password input dengan hash di database memakai Hash::check().
 * 3. Jika cocok, simpan ID user ke Session Laravel (key: "admin_id").
 * 4. Middleware AdminAuthenticated memeriksa key tersebut di setiap halaman admin.
 */
class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        // Cegah session fixation: buat ID session baru setelah login berhasil.
        $request->session()->regenerate();

        $request->session()->put('admin_id', $user->id);
        $request->session()->put('admin_name', $user->name);

        return redirect()->intended(route('admin.dashboard'))
            ->with('success', 'Selamat datang, '.$user->name.'!');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['admin_id', 'admin_name']);

        // Hapus seluruh data session dan buat token CSRF baru.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Anda berhasil logout.');
    }
}

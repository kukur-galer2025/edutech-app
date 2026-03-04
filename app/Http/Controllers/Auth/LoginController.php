<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function index()
    {
        return view('auth.login');
    }

    /**
     * Menangani proses autentikasi (Login).
     */
    public function authenticate(Request $request)
    {
        // 1. Validasi Input dengan Pesan Kustom
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'Alamat email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        // 2. Mencoba Login (Attempt)
        if (Auth::attempt($credentials, $request->remember)) {
            // Regenerasi session untuk keamanan (mencegah session fixation)
            $request->session()->regenerate();

            // 3. Redirect Berdasarkan Role
            if (Auth::user()->role === 'admin') {
                return redirect()->intended('/admin/dashboard')
                                 ->with('success', 'Autentikasi Berhasil. Selamat bekerja, Admin!');
            }

            return redirect()->intended('/')
                             ->with('success', 'Selamat datang kembali, ' . Auth::user()->name . '!');
        }

        // 4. Jika Login Gagal
        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan tidak cocok dengan data kami.',
        ])->onlyInput('email');
    }

    /**
     * Menangani proses Logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('info', 'Sesi Anda telah berakhir secara aman.');
    }
}
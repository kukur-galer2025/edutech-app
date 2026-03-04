<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function index()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        // 1. Validasi Input Ketat
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', 'min:8', Password::defaults()],
        ], [
            // Pesan Error Custom (Bahasa Indonesia)
            'name.required'      => 'Nama lengkap tidak boleh kosong.',
            'email.required'     => 'Alamat email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email ini sudah terdaftar di sistem kami.',
            'password.required'  => 'Kata sandi wajib diisi.',
            'password.min'       => 'Kata sandi minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        try {
            // 2. Pembuatan User
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'user', 
            ]);

            // 3. Otomatis Login
            Auth::login($user);

            // 4. Redirect ke Beranda dengan Flash Message Sukses
            return redirect('/')->with('success', 'Akun berhasil dibuat! Selamat datang di platform premium kami, ' . $user->name);

        } catch (\Exception $e) {
            // Penanganan jika terjadi error pada database/server
            return back()->withInput()->with('error', 'Gagal mendaftarkan akun. Terjadi kesalahan pada sistem kami.');
        }
    }
}
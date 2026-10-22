<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Tampilkan Halaman Login Khusus
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses Login Khusus PPK dan Bendahara
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nip'      => 'required|string',
            'password' => 'required|string',
        ], [
            'nip.required'      => 'NIP wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Validasi Otorisasi: Hanya PPK dan Bendahara yang diizinkan
            if (!in_array($user->role, ['ppk', 'bendahara', 'admin'])) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'nip' => 'Akses ditolak. Aplikasi ini khusus Pejabat Pembuat Komitmen (PPK) dan Bendahara Pengeluaran.',
                ])->withInput($request->only('nip'));
            }

            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'nip' => 'NIP atau kata sandi yang Anda masukkan salah.',
        ])->withInput($request->only('nip'));
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar dari sistem.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nip' => 'required',
            'password' => 'required',
        ], [
            'nip.required' => 'NIP wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $nip = trim($request->nip);
        $password = trim($request->password);

        $user = User::where('nip', $nip)->first();

        if ($user) {
            $isPasswordValid = false;

            // 1. Cek apakah password tersimpan dalam format hash Bcrypt
            if (password_verify($password, $user->password)) {
                $isPasswordValid = true;
            }
            // 2. Fallback jika password di database masih berupa teks biasa (plain text)
            elseif ($password === $user->password) {
                $isPasswordValid = true;
            }

            if ($isPasswordValid) {
                Auth::login($user);
                $request->session()->regenerate();
                return redirect()->intended('/dashboard');
            }
        }

        return back()->withErrors(['nip' => 'NIP atau Kata Sandi salah.'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
    public function showRegister()
    {
        return view('auth.register');
    }
    public function register(Request $request)
    {
        $request->validate([
            'nip' => 'required|numeric|unique:users,nip',
            'name' => 'required|string|max:255',
            'gelar' => 'nullable|string|max:50',
            'email' => 'required|email|unique:users,email',
            'jabatan' => 'required|string|max:255',
            'golongan' => 'required|string|max:50',
            'unit_kerja' => 'required|string|max:255',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'nip.unique' => 'NIP sudah terdaftar di sistem.',
            'email.unique' => 'Alamat email sudah digunakan.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
        ]);

        // Simpan pegawai baru dengan role terkunci 'pegawai'
        User::create([
            'nip' => $request->nip,
            'name' => $request->name,
            'gelar' => $request->gelar,
            'email' => $request->email,
            'jabatan' => $request->jabatan,
            'golongan' => $request->golongan,
            'unit_kerja' => $request->unit_kerja,
            'password' => Hash::make($request->password), // Atau bcrypt($request->password)
            'role' => 'pegawai', // Atasan hanya ditambahkan manual via database
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan masuk menggunakan NIP dan kata sandi Anda.');
    }
}

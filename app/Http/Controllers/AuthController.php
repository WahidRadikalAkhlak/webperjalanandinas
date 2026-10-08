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
}

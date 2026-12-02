<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    private const PERAN = [
        'penghuni' => 'Penghuni',
        'admin'    => 'Admin',
        'teknisi'  => 'Teknisi',
    ];

    public function pilihPeran()
    {
        if (Auth::check()) {
            return $this->keDashboard(Auth::user());
        }

        return view('auth.pilih-peran');
    }

    public function showLogin(string $role)
    {
        if (Auth::check()) {
            return $this->keDashboard(Auth::user());
        }

        return view('auth.login-role', [
            'role'      => $role,
            'namaPeran' => self::PERAN[$role],
        ]);
    }

    public function login(Request $request, string $role)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // 'role' ikut dicocokkan: akun dengan peran lain otomatis ditolak
        $attempt = array_merge($credentials, ['role' => $role]);

        if (Auth::attempt($attempt, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->route($role . '.dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah untuk login sebagai ' . self::PERAN[$role] . '.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function keDashboard($user)
    {
        return redirect()->route($user->role . '.dashboard');
    }
}
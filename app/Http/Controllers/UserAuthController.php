<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserAuthController extends Controller
{
    // ─── Login ─────────────────────────────────────────────────────────────────

    public function showLogin()
    {
        // If already logged in as user, redirect to home
        if (Auth::check() && Auth::user()->isUser()) {
            return redirect()->route('home');
        }
        return view('auth.user-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string|min:6',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
        ]);

        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        // Attempt login
        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            // Admin should not login through user page
            if ($user->isAdmin()) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akun admin tidak dapat login melalui halaman ini. Gunakan halaman admin.',
                ])->withInput($request->only('email'));
            }

            $request->session()->regenerate();

            // Redirect to intended URL or home
            return redirect()->intended(route('home'))->with('success', 'Selamat datang kembali, ' . $user->name . '! 👋');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->withInput($request->only('email'));
    }

    // ─── Register ──────────────────────────────────────────────────────────────

    public function showRegister()
    {
        // If already logged in as user, redirect to home
        if (Auth::check() && Auth::user()->isUser()) {
            return redirect()->route('home');
        }
        return view('auth.user-register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'nullable|string|max:20',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email ini sudah terdaftar. Silakan login.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => Hash::make($request->password),
            'role'     => 'user',
        ]);

        return redirect()->route('user.login')->with('success', 'Akun berhasil dibuat! Silakan login untuk melanjutkan.');
    }

    // ─── Logout ────────────────────────────────────────────────────────────────

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda berhasil keluar.');
    }
}

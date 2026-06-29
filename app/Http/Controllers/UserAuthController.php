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
        // If already logged in, redirect based on role
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('auth.user-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:pelanggan,admin,owner',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 6 karakter.',
            'role.required'     => 'Silakan pilih peran login.',
            'role.in'           => 'Peran login tidak valid.',
        ]);

        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');
        $selectedRole = $request->input('role');

        // Map form role to database role
        $roleMap = [
            'pelanggan' => 'user',
            'admin'     => 'admin',
            'owner'     => 'super_admin',
        ];

        $expectedDbRole = $roleMap[$selectedRole];

        // Attempt login with the web guard (default)
        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            // Check if the user's role matches the selected role
            if ($user->role !== $expectedDbRole) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $roleLabels = [
                    'pelanggan' => 'Pelanggan',
                    'admin'     => 'Admin Staff',
                    'owner'     => 'Owner Bos',
                ];

                return back()->withErrors([
                    'email' => 'Akun ini bukan akun ' . $roleLabels[$selectedRole] . '. Silakan pilih peran yang benar.',
                ])->withInput($request->only('email', 'role'));
            }

            $request->session()->regenerate();

            // If admin or super_admin, also login via the admin guard for Filament access
            if ($user->isAdmin() || $user->isSuperAdmin()) {
                Auth::guard('admin')->login($user, $remember);
            }

            return $this->redirectByRole($user);
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->withInput($request->only('email', 'role'));
    }

    /**
     * Redirect user based on their role.
     */
    private function redirectByRole(User $user)
    {
        if ($user->isSuperAdmin()) {
            return redirect()->to('/owner')->with('success', 'Selamat datang kembali, ' . $user->name . '! 👋');
        }

        if ($user->isAdmin()) {
            return redirect()->to('/admin')->with('success', 'Selamat datang kembali, ' . $user->name . '! 👋');
        }

        return redirect()->route('home')->with('success', 'Selamat datang kembali, ' . $user->name . '! 👋');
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

        return redirect()->route('user.login')->with('success', 'Anda berhasil keluar.');
    }
}

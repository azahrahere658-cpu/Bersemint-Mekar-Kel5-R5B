<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CustomerAuthController extends Controller
{
    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'min:3', 'max:80', 'alpha_dash', 'unique:users,username'],
            'email'    => ['required', 'email', 'max:160', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:200', 'confirmed'],
        ], [
            'name.required'      => 'Nama wajib diisi.',
            'username.required'  => 'Username wajib diisi.',
            'username.min'       => 'Username minimal 3 karakter.',
            'username.alpha_dash'=> 'Username hanya boleh huruf, angka, minus, dan garis bawah.',
            'username.unique'    => 'Username sudah dipakai.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah terdaftar.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        // 'role' tidak di $fillable, jadi akun baru selalu jadi customer (default kolom).
        User::create([
            'name'     => $data['name'],
            'username' => $data['username'],
            'email'    => $data['email'],
            'password' => $data['password'],
        ]);

        // Registrasi langsung login supaya pelanggan tidak perlu mengetik ulang
        // (dan langsung bisa melihat pesanan/wishlist-nya).
        Auth::login(User::where('username', $data['username'])->firstOrFail());
        $request->session()->regenerate();

        return redirect()->intended(route('home'))
            ->with('ok', 'Akun berhasil dibuat. Selamat datang di Bersemint!');
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:80'],
            'password' => ['required', 'string', 'max:200'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $key = 'customer-login:' . Str::lower($data['username']) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'username' => 'Terlalu banyak percobaan. Coba lagi dalam ' . RateLimiter::availableIn($key) . ' detik.',
            ]);
        }

        // Form "Masuk" di landing page dipakai SEMUA peran: pelanggan maupun admin.
        // Identifier boleh berupa username ATAU email.
        $identifier = trim($data['username']);
        $user = User::query()
            ->when(
                str_contains($identifier, '@'),
                fn ($q) => $q->where('email', $identifier),
                fn ($q) => $q->where('username', $identifier)
            )
            ->first();

        $ok = $user !== null && Auth::attempt([
            'id'       => $user->id,
            'password' => $data['password'],
        ], $request->boolean('remember'));

        if (! $ok) {
            RateLimiter::hit($key, 900);
            throw ValidationException::withMessages(['username' => 'Username atau password salah.']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        // Admin yang masuk lewat halaman publik langsung ke panel admin,
        // pelanggan tetap ke beranda toko.
        return redirect()->intended(
            Auth::user()->isAdmin() ? route('admin.dashboard') : route('home')
        );
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}

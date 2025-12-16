<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function show()
    {
        // Redirect jika sudah login
        if (Auth::check()) {
            return $this->redirectUser(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Proses login
     */
    public function login(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        // Coba login dengan "remember me"
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            // Regenerate session untuk security
            $request->session()->regenerate();

            // Get authenticated user
            $user = Auth::user();

            // Log aktivitas login
            Log::info('User logged in', [
                'user_id' => $user->id,
                'email' => $user->email,
                'is_admin' => $user->is_admin,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            // Flash success message
            session()->flash('success', 'Selamat datang, ' . $user->name . '!');

            // Redirect berdasarkan role
            return $this->redirectUser($user);
        }

        // Login gagal
        Log::warning('Failed login attempt', [
            'email' => $request->email,
            'ip' => $request->ip(),
        ]);

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput($request->only('email'));
    }

    /**
     * Redirect user berdasarkan role
     */
    protected function redirectUser($user)
    {
        // Jika admin, redirect ke admin panel
        if ($user->is_admin) {
            return redirect()->route('admin.orders.index')
                ->with('success', 'Selamat datang di Admin Panel!');
        }

        // Jika user biasa, redirect ke home
        return redirect()->route('home')
            ->with('success', 'Login berhasil!');
    }

    /**
     * Get intended URL atau default redirect
     */
    protected function redirectTo()
    {
        // Cek apakah ada intended URL (URL yang dicoba akses sebelum login)
        if (session()->has('url.intended')) {
            return session()->pull('url.intended');
        }

        // Default redirect berdasarkan role
        if (Auth::check() && Auth::user()->is_admin) {
            return route('admin.orders.index');
        }

        return route('home');
    }
}

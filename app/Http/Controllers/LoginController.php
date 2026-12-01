<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

// Mengakses database untuk mencatat aktivitas login
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function index(): View
    {
        return view('auth.login');
    }

    /**
     * Memproses login pengguna.
     */
    public function authenticate(Request $request): RedirectResponse
    {
        // Memvalidasi username dan password yang dikirim melalui form
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Mengambil pilihan Ingat Saya dari form login
        $remember = $request->boolean('remember');

        // Memeriksa username dan password ke database
        if (Auth::attempt($credentials, $remember)) {

            // Membuat ulang session setelah login berhasil
            $request->session()->regenerate();

            // Mengambil data pengguna yang sedang login
            $user = Auth::user();

            // Mencatat aktivitas login pengguna ke audit log
           DB::table('audit_log')->insert([
          'user_id' => $user->id,
          'aksi' => 'Login',
          'booking_id' => null,
          'waktu' => now(),
        ]);

            // Mengarahkan pengguna ke dashboard sesuai role
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($user->role === 'petugas') {
                return redirect()->route('petugas.dashboard');
            }

            if ($user->role === 'penyewa') {
                return redirect()->route('penyewa.dashboard');
            }

            // Logout jika role akun tidak dikenali
            Auth::logout();

            // Menghapus session dan membuat token keamanan baru
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // Mengembalikan pengguna ke halaman login
            return redirect()->route('login')->withErrors([
                'username' => 'Role akun tidak dikenali.',
            ]);
        }

        // Mengembalikan pengguna ke login jika kredensial salah
        return back()->withErrors([
            'username' => 'Username atau password tidak sesuai.',
        ])->onlyInput('username');
    }

    /**
     * Mengakhiri sesi login pengguna.
     */
    public function logout(Request $request): RedirectResponse
    {
        // Mengeluarkan pengguna dari sistem autentikasi
        Auth::logout();

        // Menghapus session lama dan membuat token baru
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Mengarahkan pengguna kembali ke halaman login
        return redirect()->route('login')
            ->with('success', 'Kamu berhasil keluar dari akun.');
    }
}

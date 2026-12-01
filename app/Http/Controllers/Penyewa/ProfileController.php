<?php

namespace App\Http\Controllers\Penyewa;

// Controller utama Laravel
use App\Http\Controllers\Controller;

// Mengelola request dan respons
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

// Mengakses database
use Illuminate\Support\Facades\DB;

// Mengenkripsi password
use Illuminate\Support\Facades\Hash;

// Memeriksa username yang unik
use Illuminate\Validation\Rule;

// Menampilkan halaman Blade
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Menampilkan profil akun penyewa.
     */
    public function index(): View
    {
        // Memastikan hanya penyewa yang dapat membuka profil ini
        abort_unless(auth()->user()->role === 'penyewa', 403);

        // Mengambil data akun yang sedang login
        $user = DB::table('users')
            ->where('id', auth()->id())
            ->first();

        // Memastikan akun masih tersedia
        abort_if(!$user, 404);

        // Menampilkan halaman profil
        return view('penyewa.profil', compact('user'));
    }


    /**
     * Memperbarui informasi akun penyewa.
     */
    public function update(Request $request): RedirectResponse
    {
        // Memastikan hanya penyewa yang dapat memperbarui profil
        abort_unless(auth()->user()->role === 'penyewa', 403);

        // Memvalidasi informasi akun
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],

            // Username harus unik, kecuali milik akun yang sedang login
            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore(auth()->id()),
            ],

            'no_hp' => ['required', 'string', 'max:20'],

            // Password boleh dikosongkan jika tidak ingin diganti
            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'username.alpha_dash' => 'Format username tidak sesuai.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        // Menyiapkan data yang akan diperbarui
        $dataUpdate = [
            'nama' => $validated['nama'],
            'username' => $validated['username'],
            'no_hp' => $validated['no_hp'],
            'updated_at' => now(),
        ];

        // Password hanya diubah apabila pengguna mengisi kolomnya
        if (!empty($validated['password'])) {
            $dataUpdate['password'] = Hash::make(
                $validated['password']
            );
        }

        // Memperbarui hanya akun milik pengguna yang sedang login
        DB::table('users')
            ->where('id', auth()->id())
            ->where('role', 'penyewa')
            ->update($dataUpdate);

        // Kembali ke halaman profil dengan pesan berhasil
        return redirect()
            ->route('penyewa.profil')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}

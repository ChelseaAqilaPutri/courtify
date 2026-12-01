<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    /**
     * Menampilkan seluruh data pengguna.
     */
    public function index(): View
    {
        // Memastikan hanya admin yang dapat mengakses halaman ini
        abort_unless(auth()->user()->role === 'admin', 403);

        // Mengambil data pengguna tanpa menampilkan password
        $pengguna = DB::table('users')
            ->select(
                'id',
                'nama',
                'username',
                'role',
                'no_hp',
                'created_at'
            )
            ->orderBy('nama')
            ->paginate(10);

        // Menghitung jumlah seluruh pengguna
        $totalPengguna = DB::table('users')->count();

        // Menghitung jumlah pengguna berdasarkan role
        $jumlahPenyewa = DB::table('users')
            ->where('role', 'penyewa')
            ->count();

        $jumlahPetugas = DB::table('users')
            ->where('role', 'petugas')
            ->count();

        $jumlahAdmin = DB::table('users')
            ->where('role', 'admin')
            ->count();

        return view('admin.pengguna.index', compact(
            'pengguna',
            'totalPengguna',
            'jumlahPenyewa',
            'jumlahPetugas',
            'jumlahAdmin'
        ));
    }

    /**
     * Menampilkan form tambah pengguna.
     */
    public function create(): View
    {
        // Membatasi akses hanya untuk admin
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('admin.pengguna.create');
    }

    /**
     * Menyimpan akun pengguna baru.
     */
    public function store(Request $request): RedirectResponse
    {
        // Memastikan hanya admin yang dapat menambahkan akun
        abort_unless(auth()->user()->role === 'admin', 403);

        // Memvalidasi informasi pengguna yang dikirim dari form
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['penyewa', 'petugas', 'admin'])],
            'no_hp' => ['nullable', 'string', 'max:20'],
        ], [
            'nama.required' => 'Nama pengguna wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'password.min' => 'Password minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'role.in' => 'Role pengguna tidak valid.',
        ]);

        // Menyimpan akun baru dengan password yang sudah di-hash
        DB::table('users')->insert([
            'nama' => $validated['nama'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'no_hp' => $validated['no_hp'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit pengguna.
     */
    public function edit(int $id): View
    {
        // Membatasi akses hanya untuk admin
        abort_unless(auth()->user()->role === 'admin', 403);

        // Mengambil data pengguna berdasarkan ID
        $data = DB::table('users')
            ->select('id', 'nama', 'username', 'role', 'no_hp')
            ->where('id', $id)
            ->first();

        // Menampilkan halaman 404 jika pengguna tidak ditemukan
        abort_if(!$data, 404);

        return view('admin.pengguna.edit', compact('data'));
    }

    /**
     * Memperbarui informasi pengguna.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        // Membatasi proses perubahan hanya untuk admin
        abort_unless(auth()->user()->role === 'admin', 403);

        // Memastikan akun yang akan diubah tersedia
        $data = DB::table('users')
            ->where('id', $id)
            ->first();

        abort_if(!$data, 404);

        // Memvalidasi data yang dikirim dari form
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'username')->ignore($id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['penyewa', 'petugas', 'admin'])],
            'no_hp' => ['nullable', 'string', 'max:20'],
        ], [
            'username.unique' => 'Username sudah digunakan.',
            'password.min' => 'Password minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        // Menyiapkan informasi yang akan diperbarui
        $perubahan = [
            'nama' => $validated['nama'],
            'username' => $validated['username'],
            'role' => $validated['role'],
            'no_hp' => $validated['no_hp'] ?? null,
            'updated_at' => now(),
        ];

        // Password hanya diperbarui jika kolomnya diisi
        if (!empty($validated['password'])) {
            $perubahan['password'] = Hash::make($validated['password']);
        }

        // Menyimpan perubahan ke database
        DB::table('users')
            ->where('id', $id)
            ->update($perubahan);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Menghapus akun pengguna.
     */
    public function destroy(int $id): RedirectResponse
    {
        // Memastikan hanya admin yang dapat menghapus akun
        abort_unless(auth()->user()->role === 'admin', 403);

        // Mencegah admin menghapus akun yang sedang digunakan
        if ((int) auth()->id() === $id) {
            return back()->with(
                'error',
                'Kamu tidak dapat menghapus akun yang sedang digunakan.'
            );
        }

        // Mengambil data pengguna yang akan dihapus
        $pengguna = DB::table('users')
            ->where('id', $id)
            ->first();

        abort_if(!$pengguna, 404);

        // Memastikan selalu ada minimal satu akun admin
        if (
            $pengguna->role === 'admin' &&
            DB::table('users')->where('role', 'admin')->count() <= 1
        ) {
            return back()->with(
                'error',
                'Akun admin terakhir tidak boleh dihapus.'
            );
        }

        // Memeriksa apakah pengguna memiliki riwayat booking
        $memilikiBooking = DB::table('booking')
            ->where('user_id', $id)
            ->orWhere('dibuat_oleh', $id)
            ->exists();

        // Mencegah penghapusan akun yang terkait transaksi
        if ($memilikiBooking) {
            return back()->with(
                'error',
                'Pengguna memiliki riwayat booking dan tidak dapat dihapus.'
            );
        }

        // Menghapus akun dari database
        DB::table('users')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}

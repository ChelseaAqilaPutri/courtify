<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JenisLapanganController extends Controller
{
    /**
     * Menampilkan daftar seluruh jenis lapangan.
     */
    public function index(): View
    {
        // Memastikan hanya admin yang dapat membuka halaman ini
        abort_unless(auth()->user()->role === 'admin', 403);

        // Mengambil jenis lapangan dan menghitung jumlah lapangan
        // yang menggunakan setiap jenis tersebut
        $jenisLapangan = DB::table('jenis_lapangan')
            ->select('id', 'nama_jenis')
            ->selectSub(function ($query) {
                $query->from('lapangan')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn(
                        'lapangan.jenis_id',
                        'jenis_lapangan.id'
                    );
            }, 'jumlah_lapangan')
            ->orderBy('nama_jenis')
            ->paginate(10);

        // Menghitung total kategori yang tersedia
        $totalJenis = DB::table('jenis_lapangan')->count();

        return view('admin.jenis-lapangan.index', compact(
            'jenisLapangan',
            'totalJenis'
        ));
    }

    /**
     * Menampilkan form tambah jenis lapangan.
     */
    public function create(): View
    {
        // Membatasi akses hanya untuk admin
        abort_unless(auth()->user()->role === 'admin', 403);

        return view('admin.jenis-lapangan.create');
    }

    /**
     * Menyimpan jenis lapangan baru.
     */
    public function store(Request $request): RedirectResponse
    {
        // Memastikan hanya admin yang dapat menambahkan jenis
        abort_unless(auth()->user()->role === 'admin', 403);

        // Memvalidasi nama jenis lapangan
        $validated = $request->validate([
            'nama_jenis' => [
                'required',
                'string',
                'max:50',
                'unique:jenis_lapangan,nama_jenis',
            ],
        ], [
            'nama_jenis.required' => 'Nama jenis lapangan wajib diisi.',
            'nama_jenis.unique' => 'Jenis lapangan tersebut sudah terdaftar.',
        ]);

        // Menyimpan kategori baru ke database
        DB::table('jenis_lapangan')->insert([
            'nama_jenis' => $validated['nama_jenis'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.jenis-lapangan.index')
            ->with('success', 'Jenis lapangan berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit jenis lapangan.
     */
    public function edit(int $id): View
    {
        // Membatasi akses hanya untuk admin
        abort_unless(auth()->user()->role === 'admin', 403);

        // Mengambil kategori berdasarkan ID
        $jenis = DB::table('jenis_lapangan')
            ->where('id', $id)
            ->first();

        // Menampilkan halaman 404 jika kategori tidak ditemukan
        abort_if(!$jenis, 404);

        return view('admin.jenis-lapangan.edit', compact('jenis'));
    }

    /**
     * Memperbarui nama jenis lapangan.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        // Membatasi akses hanya untuk admin
        abort_unless(auth()->user()->role === 'admin', 403);

        // Memastikan data jenis lapangan tersedia
        $jenis = DB::table('jenis_lapangan')
            ->where('id', $id)
            ->first();

        abort_if(!$jenis, 404);

        // Memvalidasi nama dan mengecualikan ID milik data sendiri
        $validated = $request->validate([
            'nama_jenis' => [
                'required',
                'string',
                'max:50',
                Rule::unique('jenis_lapangan', 'nama_jenis')->ignore($id),
            ],
        ], [
            'nama_jenis.required' => 'Nama jenis lapangan wajib diisi.',
            'nama_jenis.unique' => 'Nama jenis tersebut sudah digunakan.',
        ]);

        // Memperbarui nama jenis di database
        DB::table('jenis_lapangan')
            ->where('id', $id)
            ->update([
                'nama_jenis' => $validated['nama_jenis'],
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.jenis-lapangan.index')
            ->with('success', 'Jenis lapangan berhasil diperbarui.');
    }

    /**
     * Menghapus jenis lapangan.
     */
    public function destroy(int $id): RedirectResponse
    {
        // Membatasi akses hanya untuk admin
        abort_unless(auth()->user()->role === 'admin', 403);

        // Memastikan kategori tersedia
        $jenis = DB::table('jenis_lapangan')
            ->where('id', $id)
            ->first();

        abort_if(!$jenis, 404);

        // Memeriksa apakah kategori masih digunakan oleh lapangan
        $sedangDigunakan = DB::table('lapangan')
            ->where('jenis_id', $id)
            ->exists();

        // Mencegah penghapusan kategori yang masih mempunyai relasi
        if ($sedangDigunakan) {
            return back()->with(
                'error',
                'Jenis lapangan masih digunakan. Ubah jenis lapangan pada data terkait terlebih dahulu.'
            );
        }

        // Menghapus kategori jika sudah tidak digunakan
        DB::table('jenis_lapangan')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('admin.jenis-lapangan.index')
            ->with('success', 'Jenis lapangan berhasil dihapus.');
    }
}

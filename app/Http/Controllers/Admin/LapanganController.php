<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LapanganController extends Controller
{
    /**
     * Menampilkan seluruh data lapangan.
     */
    public function index(): View
    {
        // Memastikan hanya admin yang dapat mengakses halaman ini
        abort_unless(auth()->user()->role === 'admin', 403);

        // Mengambil data lapangan beserta nama jenisnya
        $lapangan = DB::table('lapangan')
            ->join(
                'jenis_lapangan',
                'lapangan.jenis_id',
                '=',
                'jenis_lapangan.id'
            )
            ->select('lapangan.*', 'jenis_lapangan.nama_jenis')
            ->orderBy('lapangan.id', 'desc')
            ->paginate(10);

        // Menghitung seluruh lapangan yang terdaftar
        $totalLapangan = DB::table('lapangan')->count();

        // Menghitung lapangan yang masih aktif
        $lapanganAktif = DB::table('lapangan')
            ->where('status', 'aktif')
            ->count();

        // Mengirim data ke halaman daftar lapangan
        return view('admin.lapangan.index', compact(
            'lapangan',
            'totalLapangan',
            'lapanganAktif'
        ));
    }

    /**
     * Menampilkan form tambah lapangan.
     */
    public function create(): View
    {
        // Memastikan hanya admin yang dapat menambahkan lapangan
        abort_unless(auth()->user()->role === 'admin', 403);

        // Mengambil seluruh jenis lapangan untuk pilihan form
        $jenisLapangan = DB::table('jenis_lapangan')
            ->orderBy('nama_jenis')
            ->get();

        return view('admin.lapangan.create', compact('jenisLapangan'));
    }

    /**
     * Menyimpan lapangan baru beserta empat variasi tarifnya.
     */
    public function store(Request $request): RedirectResponse
    {
        // Membatasi akses hanya untuk admin
        abort_unless(auth()->user()->role === 'admin', 403);

        // Memvalidasi data yang dikirim dari form
        $validated = $request->validate([
            'nama_lapangan' => [
                'required',
                'string',
                'max:100',
                'unique:lapangan,nama_lapangan',
            ],
            'jenis_id' => ['required', 'exists:jenis_lapangan,id'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'jam_buka' => ['required', 'date_format:H:i'],
            'jam_tutup' => ['required', 'date_format:H:i', 'after:jam_buka'],
            'jam_mulai_lampu' => [
                'required',
                'date_format:H:i',
                'after_or_equal:jam_buka',
                'before:jam_tutup',
            ],
            'status' => ['required', 'in:aktif,nonaktif'],
            'harga_weekday_siang' => ['required', 'numeric', 'min:1'],
            'harga_weekday_malam' => ['required', 'numeric', 'min:1'],
            'harga_weekend_siang' => ['required', 'numeric', 'min:1'],
            'harga_weekend_malam' => ['required', 'numeric', 'min:1'],
        ]);

        // Menyimpan gambar jika admin mengunggah foto
        $gambar = null;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('lapangan', 'public');
        }

        $now = now();

        // Menyimpan data lapangan dan tarif dalam satu transaksi
        DB::transaction(function () use ($validated, $gambar, $now) {

            // Menyimpan informasi utama lapangan
            $lapanganId = DB::table('lapangan')->insertGetId([
                'jenis_id' => $validated['jenis_id'],
                'nama_lapangan' => $validated['nama_lapangan'],
                'gambar' => $gambar,
                'jam_buka' => $validated['jam_buka'],
                'jam_tutup' => $validated['jam_tutup'],
                'jam_mulai_lampu' => $validated['jam_mulai_lampu'],
                'status' => $validated['status'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // Menyiapkan empat variasi harga lapangan
            $daftarTarif = [
                ['tipe_hari' => 'weekday', 'pakai_lampu' => false, 'harga_per_jam' => $validated['harga_weekday_siang']],
                ['tipe_hari' => 'weekday', 'pakai_lampu' => true, 'harga_per_jam' => $validated['harga_weekday_malam']],
                ['tipe_hari' => 'weekend', 'pakai_lampu' => false, 'harga_per_jam' => $validated['harga_weekend_siang']],
                ['tipe_hari' => 'weekend', 'pakai_lampu' => true, 'harga_per_jam' => $validated['harga_weekend_malam']],
            ];

            // Menyimpan semua variasi tarif ke tabel tarif
            foreach ($daftarTarif as $tarif) {
                DB::table('tarif')->insert([
                    'lapangan_id' => $lapanganId,
                    'tipe_hari' => $tarif['tipe_hari'],
                    'pakai_lampu' => $tarif['pakai_lampu'],
                    'harga_per_jam' => $tarif['harga_per_jam'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        });

        return redirect()
            ->route('admin.lapangan.index')
            ->with('success', 'Data lapangan berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit lapangan.
     */
    public function edit(int $id): View
    {
        // Memastikan hanya admin yang dapat mengedit lapangan
        abort_unless(auth()->user()->role === 'admin', 403);

        // Mengambil data lapangan berdasarkan ID
        $lapangan = DB::table('lapangan')
            ->where('id', $id)
            ->first();

        // Menampilkan halaman 404 jika lapangan tidak ditemukan
        abort_if(!$lapangan, 404);

        // Mengambil seluruh pilihan jenis lapangan
        $jenisLapangan = DB::table('jenis_lapangan')
            ->orderBy('nama_jenis')
            ->get();

        // Mengambil tarif berdasarkan lapangan yang dipilih
        $tarif = DB::table('tarif')
            ->where('lapangan_id', $id)
            ->get()
            ->keyBy(function ($item) {
                // Membuat kunci berdasarkan hari dan penggunaan lampu
                $waktu = $item->pakai_lampu ? 'malam' : 'siang';

                return $item->tipe_hari . '_' . $waktu;
            });

        return view('admin.lapangan.edit', compact(
            'lapangan',
            'jenisLapangan',
            'tarif'
        ));
    }

    /**
     * Memperbarui informasi lapangan dan tarifnya.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        // Membatasi akses hanya untuk admin
        abort_unless(auth()->user()->role === 'admin', 403);

        // Mengambil data lapangan yang akan diperbarui
        $lapangan = DB::table('lapangan')
            ->where('id', $id)
            ->first();

        abort_if(!$lapangan, 404);

        // Memvalidasi seluruh data yang dikirim melalui form
        $validated = $request->validate([
            'nama_lapangan' => [
                'required',
                'string',
                'max:100',
                Rule::unique('lapangan', 'nama_lapangan')->ignore($id),
            ],
            'jenis_id' => ['required', 'exists:jenis_lapangan,id'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'jam_buka' => ['required', 'date_format:H:i'],
            'jam_tutup' => ['required', 'date_format:H:i', 'after:jam_buka'],
            'jam_mulai_lampu' => [
                'required',
                'date_format:H:i',
                'after_or_equal:jam_buka',
                'before:jam_tutup',
            ],
            'status' => ['required', 'in:aktif,nonaktif'],
            'harga_weekday_siang' => ['required', 'numeric', 'min:1'],
            'harga_weekday_malam' => ['required', 'numeric', 'min:1'],
            'harga_weekend_siang' => ['required', 'numeric', 'min:1'],
            'harga_weekend_malam' => ['required', 'numeric', 'min:1'],
        ]);

        // Menggunakan gambar lama jika tidak ada gambar baru
        $gambar = $lapangan->gambar;
        $gambarBaru = null;

        // Menyimpan gambar baru jika admin memilih file
        if ($request->hasFile('gambar')) {
            $gambarBaru = $request->file('gambar')->store('lapangan', 'public');
            $gambar = $gambarBaru;
        }

        $now = now();

        try {
            // Memperbarui data lapangan dan tarif secara bersamaan
            DB::transaction(function () use ($validated, $id, $gambar, $now) {

                // Memperbarui informasi utama lapangan
                DB::table('lapangan')
                    ->where('id', $id)
                    ->update([
                        'jenis_id' => $validated['jenis_id'],
                        'nama_lapangan' => $validated['nama_lapangan'],
                        'gambar' => $gambar,
                        'jam_buka' => $validated['jam_buka'],
                        'jam_tutup' => $validated['jam_tutup'],
                        'jam_mulai_lampu' => $validated['jam_mulai_lampu'],
                        'status' => $validated['status'],
                        'updated_at' => $now,
                    ]);

                // Menyiapkan empat variasi tarif terbaru
                $daftarTarif = [
                    ['tipe_hari' => 'weekday', 'pakai_lampu' => false, 'harga_per_jam' => $validated['harga_weekday_siang']],
                    ['tipe_hari' => 'weekday', 'pakai_lampu' => true, 'harga_per_jam' => $validated['harga_weekday_malam']],
                    ['tipe_hari' => 'weekend', 'pakai_lampu' => false, 'harga_per_jam' => $validated['harga_weekend_siang']],
                    ['tipe_hari' => 'weekend', 'pakai_lampu' => true, 'harga_per_jam' => $validated['harga_weekend_malam']],
                ];

                // Memperbarui tarif yang sudah ada atau menambah jika belum tersedia
                foreach ($daftarTarif as $tarif) {
                    DB::table('tarif')->updateOrInsert(
                        [
                            'lapangan_id' => $id,
                            'tipe_hari' => $tarif['tipe_hari'],
                            'pakai_lampu' => $tarif['pakai_lampu'],
                        ],
                        [
                            'harga_per_jam' => $tarif['harga_per_jam'],
                            'updated_at' => $now,
                            'created_at' => $now,
                        ]
                    );
                }
            });
        } catch (\Throwable $error) {

            // Menghapus gambar baru jika penyimpanan database gagal
            if ($gambarBaru) {
                Storage::disk('public')->delete($gambarBaru);
            }

            throw $error;
        }

        // Menghapus gambar lama setelah perubahan berhasil disimpan
        if ($gambarBaru && $lapangan->gambar) {
            Storage::disk('public')->delete($lapangan->gambar);
        }

        return redirect()
            ->route('admin.lapangan.index')
            ->with('success', 'Data lapangan berhasil diperbarui.');
    }

    /**
     * Menghapus data lapangan.
     */
    public function destroy(int $id): RedirectResponse
    {
        // Memastikan hanya admin yang dapat menghapus lapangan
        abort_unless(auth()->user()->role === 'admin', 403);

        // Mengambil data lapangan berdasarkan ID
        $lapangan = DB::table('lapangan')
            ->where('id', $id)
            ->first();

        abort_if(!$lapangan, 404);

        // Memeriksa apakah lapangan pernah digunakan untuk booking
        $memilikiBooking = DB::table('booking')
            ->where('lapangan_id', $id)
            ->exists();

        // Menjaga riwayat transaksi agar tidak terhapus
        if ($memilikiBooking) {
            return back()->with(
                'error',
                'Lapangan memiliki riwayat booking dan tidak dapat dihapus. Ubah statusnya menjadi nonaktif.'
            );
        }

        // Menghapus data lapangan dari database
        DB::table('lapangan')
            ->where('id', $id)
            ->delete();

        // Menghapus gambar dari penyimpanan jika tersedia
        if ($lapangan->gambar) {
            Storage::disk('public')->delete($lapangan->gambar);
        }

        return redirect()
            ->route('admin.lapangan.index')
            ->with('success', 'Data lapangan berhasil dihapus.');
    }
}

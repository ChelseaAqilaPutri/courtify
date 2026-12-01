<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TarifController extends Controller
{
    /**
     * Menampilkan daftar tarif seluruh lapangan.
     */
    public function index(): View
    {
        // Memastikan hanya admin yang dapat mengakses halaman ini
        abort_unless(auth()->user()->role === 'admin', 403);

        // Mengambil lapangan beserta nama jenis olahraganya
        $lapangan = DB::table('lapangan')
            ->join(
                'jenis_lapangan',
                'lapangan.jenis_id',
                '=',
                'jenis_lapangan.id'
            )
            ->select(
                'lapangan.id',
                'lapangan.nama_lapangan',
                'jenis_lapangan.nama_jenis'
            )
            ->orderBy('lapangan.nama_lapangan')
            ->paginate(10);

        // Mengambil seluruh tarif untuk lapangan pada halaman aktif
        $daftarId = $lapangan->getCollection()->pluck('id');

        $tarifPerLapangan = DB::table('tarif')
            ->whereIn('lapangan_id', $daftarId)
            ->get()
            ->groupBy('lapangan_id');

        // Mengelompokkan tarif berdasarkan hari dan penggunaan lampu
        $lapangan->getCollection()->transform(function ($data) use ($tarifPerLapangan) {

            $data->daftar_tarif = $tarifPerLapangan
                ->get($data->id, collect())
                ->keyBy(function ($tarif) {

                    // Menentukan nama kategori berdasarkan penggunaan lampu
                    $waktu = $tarif->pakai_lampu ? 'malam' : 'siang';

                    return $tarif->tipe_hari . '_' . $waktu;
                });

            return $data;
        });

        // Mengirim data lapangan beserta tarif ke halaman Blade
        return view('admin.tarif.index', compact('lapangan'));
    }

    /**
     * Menampilkan form edit tarif berdasarkan lapangan.
     */
    public function edit(int $lapanganId): View
    {
        // Memastikan hanya admin yang dapat mengubah tarif
        abort_unless(auth()->user()->role === 'admin', 403);

        // Mengambil informasi lapangan
        $lapangan = DB::table('lapangan')
            ->where('id', $lapanganId)
            ->first();

        abort_if(!$lapangan, 404);

        // Mengambil empat variasi tarif yang dimiliki lapangan
        $tarif = DB::table('tarif')
            ->where('lapangan_id', $lapanganId)
            ->get()
            ->keyBy(function ($item) {

                // Membuat kunci untuk setiap kombinasi tarif
                $waktu = $item->pakai_lampu ? 'malam' : 'siang';

                return $item->tipe_hari . '_' . $waktu;
            });

        return view('admin.tarif.edit', compact(
            'lapangan',
            'tarif'
        ));
    }

    /**
     * Memperbarui empat variasi tarif lapangan.
     */
    public function update(Request $request, int $lapanganId): RedirectResponse
    {
        // Membatasi proses perubahan tarif hanya untuk admin
        abort_unless(auth()->user()->role === 'admin', 403);

        // Memastikan lapangan yang dipilih tersedia
        $lapanganAda = DB::table('lapangan')
            ->where('id', $lapanganId)
            ->exists();

        abort_unless($lapanganAda, 404);

        // Memvalidasi seluruh harga yang dikirim melalui form
        $validated = $request->validate([
            'harga_weekday_siang' => ['required', 'numeric', 'min:1000'],
            'harga_weekday_malam' => ['required', 'numeric', 'min:1000'],
            'harga_weekend_siang' => ['required', 'numeric', 'min:1000'],
            'harga_weekend_malam' => ['required', 'numeric', 'min:1000'],
        ], [
            'harga_weekday_siang.required' => 'Tarif weekday tanpa lampu wajib diisi.',
            'harga_weekday_malam.required' => 'Tarif weekday dengan lampu wajib diisi.',
            'harga_weekend_siang.required' => 'Tarif weekend tanpa lampu wajib diisi.',
            'harga_weekend_malam.required' => 'Tarif weekend dengan lampu wajib diisi.',
        ]);

        // Menyiapkan empat kombinasi tarif untuk diperbarui
        $daftarTarif = [
            [
                'tipe_hari' => 'weekday',
                'pakai_lampu' => false,
                'harga' => $validated['harga_weekday_siang'],
            ],
            [
                'tipe_hari' => 'weekday',
                'pakai_lampu' => true,
                'harga' => $validated['harga_weekday_malam'],
            ],
            [
                'tipe_hari' => 'weekend',
                'pakai_lampu' => false,
                'harga' => $validated['harga_weekend_siang'],
            ],
            [
                'tipe_hari' => 'weekend',
                'pakai_lampu' => true,
                'harga' => $validated['harga_weekend_malam'],
            ],
        ];

        // Menyimpan seluruh perubahan tarif dalam satu transaksi
        DB::transaction(function () use ($daftarTarif, $lapanganId) {

            foreach ($daftarTarif as $data) {

                // Mencari tarif berdasarkan lapangan, hari, dan lampu
                $tarifAda = DB::table('tarif')
                    ->where('lapangan_id', $lapanganId)
                    ->where('tipe_hari', $data['tipe_hari'])
                    ->where('pakai_lampu', $data['pakai_lampu'])
                    ->exists();

                if ($tarifAda) {

                    // Memperbarui tarif yang sudah tersedia
                    DB::table('tarif')
                        ->where('lapangan_id', $lapanganId)
                        ->where('tipe_hari', $data['tipe_hari'])
                        ->where('pakai_lampu', $data['pakai_lampu'])
                        ->update([
                            'harga_per_jam' => $data['harga'],
                            'updated_at' => now(),
                        ]);

                } else {

                    // Membuat tarif baru jika kombinasi belum tersedia
                    DB::table('tarif')->insert([
                        'lapangan_id' => $lapanganId,
                        'tipe_hari' => $data['tipe_hari'],
                        'pakai_lampu' => $data['pakai_lampu'],
                        'harga_per_jam' => $data['harga'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });

        return redirect()
            ->route('admin.tarif.index')
            ->with('success', 'Tarif lapangan berhasil diperbarui.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

// Controller utama Laravel
use App\Http\Controllers\Controller;

// Mengelola request dan respons
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

// Mengakses database
use Illuminate\Support\Facades\DB;

// Menampilkan halaman Blade
use Illuminate\View\View;

class LaporanController extends Controller
{
    /**
     * Menampilkan laporan pendapatan berdasarkan rentang tanggal.
     */
    public function index(Request $request): View|RedirectResponse
    {
        // Memastikan hanya admin yang dapat mengakses laporan
        abort_unless(auth()->user()->role === 'admin', 403);

        // Memvalidasi tanggal laporan
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
        ]);

        // Menggunakan awal bulan sebagai tanggal awal jika belum dipilih
        $startDate = $validated['start_date']
            ?? today()->startOfMonth()->toDateString();

        // Menggunakan hari ini sebagai tanggal akhir jika belum dipilih
        $endDate = $validated['end_date']
            ?? today()->toDateString();

        // Memastikan tanggal akhir tidak lebih awal dari tanggal awal
        if ($startDate > $endDate) {
            return back()
                ->withErrors([
                    'end_date' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
                ])
                ->withInput();
        }

       // Menentukan status transaksi yang dihitung sebagai pendapatan
        $statusPendapatan = ['dibayar', 'selesai'];

       // Mengambil transaksi berdasarkan rentang tanggal
        $transaksiDasar = DB::table('booking')
       ->whereBetween('booking.tanggal', [$startDate, $endDate])
       ->whereIn('booking.status', $statusPendapatan);

        // Menghitung jumlah seluruh transaksi yang menghasilkan pendapatan
        $jumlahTransaksi = (clone $transaksiDasar)->count();

        // Menghitung total pendapatan
        $totalPendapatan = (clone $transaksiDasar)->sum('total_biaya');

        // Menghitung jumlah booking yang sudah dibayar
        $jumlahDibayar = (clone $transaksiDasar)
            ->where('status', 'dibayar')
            ->count();

        // Menghitung jumlah booking yang sudah selesai
        $jumlahSelesai = (clone $transaksiDasar)
            ->where('status', 'selesai')
            ->count();

        // Mengelompokkan pendapatan berdasarkan lapangan
        // Lapangan tanpa transaksi tetap ditampilkan dengan pendapatan nol
        $pendapatanLapangan = DB::table('lapangan')
            ->leftJoin(
                'jenis_lapangan',
                'lapangan.jenis_id',
                '=',
                'jenis_lapangan.id'
            )
            ->leftJoin('booking', function ($join) use (
                $startDate,
                $endDate,
                $statusPendapatan
            ) {

                // Menghubungkan transaksi dengan lapangan
                $join->on(
                    'lapangan.id',
                    '=',
                    'booking.lapangan_id'
                );

                // Mengambil transaksi dalam rentang tanggal laporan
                $join->whereBetween(
                    'booking.tanggal',
                    [$startDate, $endDate]
                );

                // Hanya transaksi dibayar dan selesai yang dihitung
                $join->whereIn(
                    'booking.status',
                    $statusPendapatan
                );
            })
            ->select(
                'lapangan.id',
                'lapangan.nama_lapangan',
                'jenis_lapangan.nama_jenis',
                DB::raw('COUNT(booking.id) as jumlah_booking'),
                DB::raw('COALESCE(SUM(booking.total_biaya), 0) as total_pendapatan')
            )
            ->groupBy(
                'lapangan.id',
                'lapangan.nama_lapangan',
                'jenis_lapangan.nama_jenis'
            )
            ->orderByDesc('total_pendapatan')
            ->get();

        // Mengambil pendapatan tertinggi untuk skala grafik
        // Angka minimum satu digunakan agar tidak terjadi pembagian nol
        $maxPendapatan = max(
            (float) $pendapatanLapangan->max('total_pendapatan'),
            1
        );

        // Mengambil sepuluh transaksi terbaru yang menghasilkan pendapatan
        $transaksiTerbaru = (clone $transaksiDasar)
            ->join(
                'users as penyewa',
                'booking.user_id',
                '=',
                'penyewa.id'
            )
            ->join(
                'lapangan',
                'booking.lapangan_id',
                '=',
                'lapangan.id'
            )
            ->select(
                'booking.kode_booking',
                'booking.tanggal',
                'booking.jam_mulai',
                'booking.jam_selesai',
                'booking.total_biaya',
                'booking.status',
                'penyewa.nama as nama_penyewa',
                'lapangan.nama_lapangan'
            )
            ->orderByDesc('booking.tanggal')
            ->orderByDesc('booking.created_at')
            ->limit(10)
            ->get();

        // Menampilkan seluruh data laporan ke halaman Blade
        return view('admin.laporan.index', compact(
            'startDate',
            'endDate',
            'jumlahTransaksi',
            'totalPendapatan',
            'jumlahDibayar',
            'jumlahSelesai',
            'pendapatanLapangan',
            'maxPendapatan',
            'transaksiTerbaru'
        ));
    }


    /**
     * Mengunduh laporan dalam format CSV yang dapat dibuka di Excel.
     */
    public function export(Request $request)
    {
        // Memastikan hanya admin yang dapat mengunduh laporan
        abort_unless(auth()->user()->role === 'admin', 403);

        // Memvalidasi tanggal laporan
        $validated = $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date'],
        ]);

        $startDate = $validated['start_date'];
        $endDate = $validated['end_date'];

        // Memeriksa urutan tanggal
        if ($startDate > $endDate) {
            return back()->withErrors([
                'end_date' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
            ]);
        }

        // Mencatat aktivitas ekspor laporan oleh admin
       DB::table('audit_log')->insert([
         'user_id' => auth()->id(),
          'aksi' => 'Ekspor laporan pendapatan',
          'booking_id' => null,
          'waktu' => now(),
        ]);

        // Mengambil transaksi yang menghasilkan pendapatan
        $transaksi = DB::table('booking')
            ->join(
                'users as penyewa',
                'booking.user_id',
                '=',
                'penyewa.id'
            )
            ->join(
                'lapangan',
                'booking.lapangan_id',
                '=',
                'lapangan.id'
            )
            ->whereBetween('booking.tanggal', [$startDate, $endDate])
            ->whereIn('booking.status', ['dibayar', 'selesai'])
            ->select(
                'booking.kode_booking',
                'penyewa.nama as nama_penyewa',
                'lapangan.nama_lapangan',
                'booking.tanggal',
                'booking.jam_mulai',
                'booking.jam_selesai',
                'booking.durasi_jam',
                'booking.total_biaya',
                'booking.status'
            )
            ->orderBy('booking.tanggal')
            ->orderBy('booking.jam_mulai')
            ->get();

        // Membuat nama file berdasarkan rentang tanggal laporan
        $namaFile = 'laporan-pendapatan-'
            . $startDate . '-'
            . $endDate . '.csv';

        // Membuat file CSV agar dapat dibuka melalui Microsoft Excel
        return response()->streamDownload(function () use ($transaksi) {

            // Membuka keluaran file untuk proses penulisan
            $file = fopen('php://output', 'w');

            // Menambahkan UTF-8 BOM agar karakter terbaca dengan baik di Excel
            fwrite($file, "\xEF\xBB\xBF");

            // Mengatur pemisah kolom untuk Excel
            fwrite($file, "sep=;\r\n");

            // Menulis judul kolom laporan
            fputcsv($file, [
                'Kode Booking',
                'Nama Penyewa',
                'Nama Lapangan',
                'Tanggal',
                'Jam Mulai',
                'Jam Selesai',
                'Durasi (Jam)',
                'Total Biaya',
                'Status',
            ], ';');

            // Menuliskan seluruh transaksi ke dalam file
            foreach ($transaksi as $data) {

                fputcsv($file, [
                    $data->kode_booking,
                    $data->nama_penyewa,
                    $data->nama_lapangan,
                    $data->tanggal,
                    $data->jam_mulai,
                    $data->jam_selesai,
                    $data->durasi_jam,
                    $data->total_biaya,
                    $data->status,
                ], ';');

            }

            // Menutup file setelah seluruh data selesai ditulis
            fclose($file);

        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}


<?php

namespace App\Http\Controllers\Penyewa;

// Controller utama Laravel
use App\Http\Controllers\Controller;

// Mengakses database
use Illuminate\Support\Facades\DB;

// Menampilkan halaman Blade
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard penyewa.
     */
    public function index(): View
    {
        // Memastikan hanya penyewa yang dapat membuka halaman ini
        abort_unless(auth()->user()->role === 'penyewa', 403);

        // Mengambil ID penyewa yang sedang login
        $userId = auth()->id();

        // Menghitung seluruh booking milik penyewa
        $totalBooking = DB::table('booking')
            ->where('user_id', $userId)
            ->count();

        // Menghitung booking yang menunggu pembayaran
        $menungguPembayaran = DB::table('booking')
            ->where('user_id', $userId)
            ->where('status', 'menunggu_pembayaran')
            ->count();

        // Menghitung booking yang sudah selesai
        $bookingSelesai = DB::table('booking')
            ->where('user_id', $userId)
            ->where('status', 'selesai')
            ->count();

        // Menghitung jumlah lapangan yang masih aktif
        $lapanganAktif = DB::table('lapangan')
            ->where('status', 'aktif')
            ->count();

        // Mengambil lima transaksi terbaru milik penyewa
        $bookingTerbaru = DB::table('booking')
            ->join(
                'lapangan',
                'booking.lapangan_id',
                '=',
                'lapangan.id'
            )
            ->select(
                'booking.id',
                'booking.kode_booking',
                'booking.tanggal',
                'booking.jam_mulai',
                'booking.jam_selesai',
                'booking.total_biaya',
                'booking.status',
                'lapangan.nama_lapangan'
            )
            ->where('booking.user_id', $userId)
            ->orderByDesc('booking.created_at')
            ->orderByDesc('booking.id')
            ->limit(5)
            ->get();

        // Mengirim data dashboard ke halaman penyewa
        return view('penyewa.dashboard', compact(
            'totalBooking',
            'menungguPembayaran',
            'bookingSelesai',
            'lapanganAktif',
            'bookingTerbaru'
        ));
    }
}

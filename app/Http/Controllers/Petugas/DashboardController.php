<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard petugas.
     */
    public function index(): View
    {
        // Memastikan hanya petugas yang dapat mengakses halaman ini
        abort_unless(auth()->user()->role === 'petugas', 403);

        // Mengambil tanggal hari ini sesuai zona waktu aplikasi
        $tanggalHariIni = today()->toDateString();

        // Menghitung booking yang dijadwalkan hari ini
        // Booking yang dibatalkan tidak ikut dihitung
        $bookingHariIni = DB::table('booking')
            ->whereDate('tanggal', $tanggalHariIni)
            ->where('status', '!=', 'dibatalkan')
            ->count();

        // Menghitung seluruh booking yang menunggu pembayaran
        $menungguPembayaran = DB::table('booking')
            ->where('status', 'menunggu_pembayaran')
            ->count();

        // Menghitung booking yang pembayarannya sudah dikonfirmasi
        $bookingDibayar = DB::table('booking')
            ->where('status', 'dibayar')
            ->count();

        // Menghitung booking yang sudah selesai pada hari ini
        $bookingSelesaiHariIni = DB::table('booking')
            ->whereDate('tanggal', $tanggalHariIni)
            ->where('status', 'selesai')
            ->count();

        // Mengambil lima booking terbaru beserta nama penyewa dan lapangan
        $bookingTerbaru = DB::table('booking')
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
                'booking.id',
                'booking.kode_booking',
                'booking.tanggal',
                'booking.jam_mulai',
                'booking.jam_selesai',
                'booking.total_biaya',
                'booking.status',
                'penyewa.nama as nama_penyewa',
                'lapangan.nama_lapangan'
            )
            ->orderByDesc('booking.created_at')
            ->orderByDesc('booking.id')
            ->limit(5)
            ->get();

        // Mengirim seluruh data statistik ke halaman dashboard
        return view('petugas.dashboard', compact(
            'bookingHariIni',
            'menungguPembayaran',
            'bookingDibayar',
            'bookingSelesaiHariIni',
            'bookingTerbaru'
        ));
    }
}


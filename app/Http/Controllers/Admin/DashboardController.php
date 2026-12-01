<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard admin.
     */
    public function index(): View
    {
        // Memastikan hanya pengguna dengan role admin
        // yang dapat mengakses dashboard ini
        abort_unless(auth()->user()->role === 'admin', 403);

        // Menghitung jumlah lapangan yang masih aktif
        $totalLapangan = DB::table('lapangan')
            ->where('status', 'aktif')
            ->count();

        // Menghitung seluruh pengguna yang terdaftar
        $totalPengguna = DB::table('users')->count();

        // Menghitung booking yang dibuat hari ini
        $bookingHariIni = DB::table('booking')
            ->whereDate('created_at', today())
            ->count();

        // Menghitung booking yang belum dibayar
        $bookingMenunggu = DB::table('booking')
            ->where('status', 'menunggu_pembayaran')
            ->count();

        // Mengirimkan data statistik ke halaman dashboard
        return view('admin.dashboard', compact(
            'totalLapangan',
            'totalPengguna',
            'bookingHariIni',
            'bookingMenunggu'
        ));
    }
}

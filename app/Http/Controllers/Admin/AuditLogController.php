<?php

namespace App\Http\Controllers\Admin;

// Controller utama Laravel
use App\Http\Controllers\Controller;

// Mengelola request
use Illuminate\Http\Request;

// Mengakses database
use Illuminate\Support\Facades\DB;

// Menampilkan halaman Blade
use Illuminate\View\View;

class AuditLogController extends Controller
{
    /**
     * Menampilkan seluruh aktivitas pengguna.
     */
    public function index(Request $request): View
    {
        // Memastikan hanya admin yang dapat melihat audit log
        abort_unless(auth()->user()->role === 'admin', 403);

        // Memvalidasi filter yang dikirim dari halaman
        $validated = $request->validate([
            'aksi' => ['nullable', 'string', 'max:100'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        // Menggunakan awal bulan sebagai tanggal awal default
        $startDate = $validated['start_date']
            ?? today()->startOfMonth()->toDateString();

        // Menggunakan hari ini sebagai tanggal akhir default
        $endDate = $validated['end_date']
            ?? today()->toDateString();

        // Mengambil daftar jenis aktivitas untuk pilihan filter
        $daftarAksi = DB::table('audit_log')
            ->select('aksi')
            ->distinct()
            ->orderBy('aksi')
            ->pluck('aksi');

        // Menentukan batas waktu awal dan akhir laporan
        $waktuAwal = $startDate . ' 00:00:00';
        $waktuAkhir = $endDate . ' 23:59:59';

        // Membuat query dasar audit log
        // LEFT JOIN digunakan agar aktivitas tetap terlihat
        // meskipun akun atau data booking terkait sudah tidak tersedia
        $query = DB::table('audit_log')
            ->leftJoin(
                'users as pelaku',
                'audit_log.user_id',
                '=',
                'pelaku.id'
            )
            ->leftJoin(
                'booking',
                'audit_log.booking_id',
                '=',
                'booking.id'
            )
            ->select(
                'audit_log.id',
                'audit_log.user_id',
                'audit_log.aksi',
                'audit_log.booking_id',
                'audit_log.waktu',
                'pelaku.nama as nama_pengguna',
                'pelaku.username',
                'pelaku.role as role_pengguna',
                'booking.kode_booking'
            )
            // Memfilter aktivitas berdasarkan tanggal
            ->whereBetween(
                'audit_log.waktu',
                [$waktuAwal, $waktuAkhir]
            );

        // Menambahkan filter jenis aktivitas jika dipilih
        if (!empty($validated['aksi'])) {
            $query->where('audit_log.aksi', $validated['aksi']);
        }

        // Mengambil data aktivitas terbaru
        // Pagination membatasi data menjadi 10 baris per halaman
        $aktivitas = $query
            ->orderByDesc('audit_log.waktu')
            ->orderByDesc('audit_log.id')
            ->paginate(10)
            ->withQueryString();

        // Menghitung jumlah aktivitas dalam periode terpilih
        $totalAktivitas = DB::table('audit_log')
            ->whereBetween(
                'waktu',
                [$waktuAwal, $waktuAkhir]
            )
            ->count();

        // Menghitung jumlah aktivitas yang berkaitan dengan booking
        $aktivitasBooking = DB::table('audit_log')
            ->whereBetween(
                'waktu',
                [$waktuAwal, $waktuAkhir]
            )
            ->whereNotNull('booking_id')
            ->count();

        // Menghitung jumlah pengguna unik yang melakukan aktivitas
        $totalPelaku = DB::table('audit_log')
            ->whereBetween(
                'waktu',
                [$waktuAwal, $waktuAkhir]
            )
            ->whereNotNull('user_id')
            ->distinct()
            ->count('user_id');

        // Mengirim data audit log ke halaman Admin
        return view('admin.audit.index', compact(
            'aktivitas',
            'daftarAksi',
            'startDate',
            'endDate',
            'totalAktivitas',
            'aktivitasBooking',
            'totalPelaku'
        ));
    }
}

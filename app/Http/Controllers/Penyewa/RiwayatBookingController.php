<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RiwayatBookingController extends Controller
{
    /**
     * Menampilkan riwayat booking milik penyewa.
     */
    public function index(): View
    {
        // Memastikan hanya penyewa yang dapat mengakses halaman ini
        abort_unless(auth()->user()->role === 'penyewa', 403);

        // Mengambil booking milik pengguna yang sedang login
        $booking = DB::table('booking')
            ->join(
                'lapangan',
                'booking.lapangan_id',
                '=',
                'lapangan.id'
            )
            ->select(
                'booking.*',
                'lapangan.nama_lapangan'
            )
            ->where('booking.user_id', auth()->id())
            ->orderByDesc('booking.created_at')
            ->orderByDesc('booking.id')
            ->paginate(10);

        // Menghitung jumlah booking berdasarkan status
        $totalBooking = DB::table('booking')
            ->where('user_id', auth()->id())
            ->count();

        $menunggu = DB::table('booking')
            ->where('user_id', auth()->id())
            ->where('status', 'menunggu_pembayaran')
            ->count();

        $selesai = DB::table('booking')
            ->where('user_id', auth()->id())
            ->where('status', 'selesai')
            ->count();

        // Mengirim data riwayat ke halaman Blade
        return view('penyewa.riwayat.index', compact(
            'booking',
            'totalBooking',
            'menunggu',
            'selesai'
        ));
    }

    /**
     * Menampilkan detail dan bukti booking.
     */
    public function show(int $id): View
    {
        // Memastikan hanya penyewa yang dapat membuka detail
        abort_unless(auth()->user()->role === 'penyewa', 403);

        // Mengambil booking sekaligus informasi lapangan dan jenisnya
        $booking = DB::table('booking')
            ->join(
                'lapangan',
                'booking.lapangan_id',
                '=',
                'lapangan.id'
            )
            ->join(
                'jenis_lapangan',
                'lapangan.jenis_id',
                '=',
                'jenis_lapangan.id'
            )
            ->select(
                'booking.*',
                'lapangan.nama_lapangan',
                'lapangan.gambar',
                'jenis_lapangan.nama_jenis'
            )
            // Memastikan booking hanya milik pengguna yang login
            ->where('booking.user_id', auth()->id())
            ->where('booking.id', $id)
            ->first();

        // Menampilkan halaman 404 jika booking tidak ditemukan
        abort_if(!$booking, 404);

        // Menampilkan halaman detail booking
        return view('penyewa.riwayat.show', compact('booking'));
    }

    /**
     * Membatalkan booking milik penyewa.
     */
    public function cancel(int $id): RedirectResponse
    {
        // Memastikan hanya penyewa yang dapat membatalkan booking
        abort_unless(auth()->user()->role === 'penyewa', 403);

        // Memproses pembatalan dengan transaksi database
        $hasil = DB::transaction(function () use ($id) {

            // Mengunci data booking agar tidak diubah bersamaan
            // sebelum status transaksi diperiksa
            $booking = DB::table('booking')
                ->where('id', $id)
                ->where('user_id', auth()->id())
                ->lockForUpdate()
                ->first();

            // Memastikan booking ditemukan dan milik penyewa
            if (!$booking) {
                return 'not_found';
            }

            // Pembatalan hanya diperbolehkan sebelum pembayaran dikonfirmasi
            if ($booking->status !== 'menunggu_pembayaran') {
                return 'not_allowed';
            }

            // Mengubah status booking menjadi dibatalkan
            DB::table('booking')
                ->where('id', $id)
                ->update([
                    'status' => 'dibatalkan',
                    'updated_at' => now(),
                ]);

            // Mencatat pembatalan ke audit log
            DB::table('audit_log')->insert([
                'user_id' => auth()->id(),
                'aksi' => 'Membatalkan booking',
                'booking_id' => $id,
                'waktu' => now(),
            ]);

            return 'success';
        });

        // Menampilkan 404 jika booking bukan milik penyewa
        abort_if($hasil === 'not_found', 404);

        // Mengembalikan penyewa jika status tidak bisa dibatalkan
        if ($hasil === 'not_allowed') {
            return redirect()
                ->route('penyewa.booking.show', $id)
                ->with(
                    'error',
                    'Booking tidak dapat dibatalkan karena statusnya sudah berubah.'
                );
        }

        // Kembali ke detail booking setelah pembatalan berhasil
        return redirect()
            ->route('penyewa.booking.show', $id)
            ->with('success', 'Booking berhasil dibatalkan.');
    }
}


<?php

namespace App\Http\Controllers\Petugas;

// Controller utama Laravel
use App\Http\Controllers\Controller;

// Mengelola request dan menampilkan halaman
use Illuminate\Http\Request;
use Illuminate\View\View;

// Mengakses database
use Illuminate\Support\Facades\DB;

// Mengatur tanggal dan waktu
use Carbon\Carbon;

class JadwalController extends Controller
{
    /**
     * Menampilkan jadwal seluruh lapangan untuk petugas.
     */
    public function index(Request $request): View
    {
        // Memastikan hanya petugas yang dapat membuka halaman ini
        abort_unless(auth()->user()->role === 'petugas', 403);

        // Memvalidasi tanggal yang dipilih
        $validated = $request->validate([
            'tanggal' => ['nullable', 'date', 'after_or_equal:today'],
        ]);

        // Menggunakan tanggal hari ini jika belum ada pilihan
        $tanggal = $validated['tanggal'] ?? today()->toDateString();

        // Mengambil seluruh lapangan aktif beserta jenis olahraganya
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
                'lapangan.gambar',
                'lapangan.jam_buka',
                'lapangan.jam_tutup',
                'lapangan.jam_mulai_lampu',
                'jenis_lapangan.nama_jenis'
            )
            ->where('lapangan.status', 'aktif')
            ->orderBy('lapangan.nama_lapangan')
            ->get();

        // Mengambil booking pada tanggal yang sedang dipilih
        // Booking dibatalkan tidak dihitung sebagai jadwal terisi
        $bookingHari = DB::table('booking')
            ->join(
                'users as penyewa',
                'booking.user_id',
                '=',
                'penyewa.id'
            )
            ->select(
                'booking.id',
                'booking.kode_booking',
                'booking.lapangan_id',
                'booking.jam_mulai',
                'booking.jam_selesai',
                'booking.status',
                'penyewa.nama as nama_penyewa'
            )
            ->whereDate('booking.tanggal', $tanggal)
            ->whereIn('booking.status', [
                'menunggu_pembayaran',
                'dibayar',
                'selesai',
            ])
            ->orderBy('booking.jam_mulai')
            ->limit(200)
            ->get()
            ->groupBy('lapangan_id');

        // Membuat slot waktu untuk setiap lapangan
        $jadwal = $lapangan->map(function ($data) use ($bookingHari, $tanggal) {

            // Mengambil booking khusus untuk lapangan yang sedang diproses
            $daftarBooking = $bookingHari->get($data->id, collect());

            // Mengubah jam operasional menjadi objek waktu
            $jamMulai = Carbon::parse(
                $tanggal . ' ' . $data->jam_buka
            );

            $jamTutup = Carbon::parse(
                $tanggal . ' ' . $data->jam_tutup
            );

            $slotWaktu = [];

            // Membuat slot satu jam selama jam operasional
            while ($jamMulai->copy()->addHour()->lte($jamTutup)) {

                // Menentukan awal dan akhir setiap slot
                $waktuMulai = $jamMulai->copy();
                $waktuSelesai = $waktuMulai->copy()->addHour();

                $formatMulai = $waktuMulai->format('H:i:s');
                $formatSelesai = $waktuSelesai->format('H:i:s');

                // Mencari booking yang waktunya bertabrakan dengan slot
                $bookingTerpilih = $daftarBooking->first(function ($booking) use (
                    $formatMulai,
                    $formatSelesai
                ) {
                    return $booking->jam_mulai < $formatSelesai
                        && $booking->jam_selesai > $formatMulai;
                });

                // Memeriksa apakah waktu slot sudah dimulai
                $sudahLewat = $tanggal === today()->toDateString()
                    && $waktuMulai->lessThanOrEqualTo(now());

                // Menentukan status slot
                if ($bookingTerpilih) {
                    $statusSlot = 'terisi';
                } elseif ($sudahLewat) {
                    $statusSlot = 'lewat';
                } else {
                    $statusSlot = 'tersedia';
                }

                // Menyimpan informasi slot
                $slotWaktu[] = [
                    'jam_mulai' => $waktuMulai->format('H:i'),
                    'jam_selesai' => $waktuSelesai->format('H:i'),
                    'status' => $statusSlot,
                    'booking' => $bookingTerpilih,
                ];

                // Berpindah ke jam berikutnya
                $jamMulai->addHour();
            }

            // Menghitung jumlah slot berdasarkan status
            $data->jumlah_tersedia = collect($slotWaktu)
                ->where('status', 'tersedia')
                ->count();

            $data->jumlah_terisi = collect($slotWaktu)
                ->where('status', 'terisi')
                ->count();

            $data->jumlah_lewat = collect($slotWaktu)
                ->where('status', 'lewat')
                ->count();

            // Menambahkan daftar jadwal ke setiap lapangan
            $data->slot_waktu = $slotWaktu;

            return $data;
        });

        // Menghitung jumlah booking aktif pada tanggal terpilih
        $totalBookingTanggal = $bookingHari->flatten(1)->count();

        // Menampilkan halaman jadwal petugas
        return view('petugas.jadwal.index', compact(
            'jadwal',
            'tanggal',
            'totalBookingTanggal'
        ));
    }
}

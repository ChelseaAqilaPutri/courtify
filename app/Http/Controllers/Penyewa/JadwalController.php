<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Carbon\Carbon;

class JadwalController extends Controller
{
    /**
     * Menampilkan jadwal lapangan berdasarkan tanggal yang dipilih.
     */
    public function index(Request $request): View
    {
        // Memastikan hanya penyewa yang dapat membuka halaman jadwal
        abort_unless(auth()->user()->role === 'penyewa', 403);

        // Memvalidasi tanggal yang dipilih oleh penyewa
        $validated = $request->validate([
            'tanggal' => ['nullable', 'date', 'after_or_equal:today'],
        ]);

        // Menggunakan tanggal hari ini jika belum ada tanggal dipilih
        $tanggal = $validated['tanggal'] ?? today()->toDateString();

        // Mengambil lapangan aktif sekaligus nama jenis olahraganya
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
        'lapangan.status',
        'jenis_lapangan.nama_jenis'
    )
    ->where('lapangan.status', 'aktif')
    ->orderBy('lapangan.nama_lapangan')
    ->get();

        // Mengambil booking pada tanggal yang dipilih
        // Booking yang dibatalkan tidak dihitung sebagai jadwal terisi
        $daftarBooking = DB::table('booking')
            ->whereDate('tanggal', $tanggal)
            ->whereIn('status', [
                'menunggu_pembayaran',
                'dibayar',
                'selesai',
            ])
            ->get([
                'lapangan_id',
                'jam_mulai',
                'jam_selesai',
                'status',
            ]);

            // Memvalidasi tanggal yang dipilih penyewa
           $validated = $request->validate([
          'tanggal' => ['nullable', 'date', 'after_or_equal:today'],
           ]);

           // Menggunakan tanggal hari ini jika penyewa belum memilih tanggal
           $tanggal = $validated['tanggal'] ?? today()->toDateString();

        
           // Mengirim data booking dan tanggal ke dalam fungsi map
           $jadwal = $lapangan->map(function ($data) use ($daftarBooking, $tanggal) {

            // Mengubah jam operasional menjadi objek waktu
            $jamMulai = Carbon::parse($data->jam_buka);
            $jamTutup = Carbon::parse($data->jam_tutup);

            $slotWaktu = [];

            // Menghasilkan slot satu jam selama lapangan beroperasi
            while ($jamMulai->copy()->addHour()->lte($jamTutup)) {

                // Menentukan batas awal dan akhir setiap slot
                $waktuMulai = $jamMulai->copy();
                $waktuSelesai = $jamMulai->copy()->addHour();

                // Mengubah waktu menjadi format jam database
                $formatMulai = $waktuMulai->format('H:i:s');
                $formatSelesai = $waktuSelesai->format('H:i:s');

                // Memeriksa apakah slot bersinggungan dengan booking
                $terisi = $daftarBooking->contains(function ($booking) use (
                    $data,
                    $formatMulai,
                    $formatSelesai
                ) {
                    return (int) $booking->lapangan_id === (int) $data->id
                        && $booking->jam_mulai < $formatSelesai
                        && $booking->jam_selesai > $formatMulai;
                });

                // Menentukan apakah waktu slot sudah berlalu
               $sudahLewat = $tanggal === today()->toDateString()
               && $waktuMulai->lessThanOrEqualTo(Carbon::now());

              // Slot hanya tersedia jika belum terisi dan belum lewat
              $tersedia = !$terisi && !$sudahLewat;

                // Menyimpan informasi slot dan status ketersediaannya
                $slotWaktu[] = [
            'jam_mulai' => $waktuMulai->format('H:i'),
            'jam_selesai' => $waktuSelesai->format('H:i'),
            'tersedia' => $tersedia,
            'terisi' => $terisi,
            'sudah_lewat' => $sudahLewat,
                ];

                // Melanjutkan ke slot satu jam berikutnya
                $jamMulai->addHour();
            }

            // Menambahkan slot waktu ke data lapangan
            $data->slot_waktu = $slotWaktu;

            return $data;
        });

        // Mengirim data jadwal ke halaman Blade
        return view('penyewa.jadwal', compact(
            'jadwal',
            'tanggal'
        ));
    }
}

<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * Menampilkan form pemesanan lapangan.
     */
    public function create(Request $request): View|RedirectResponse
    {
        // Memastikan hanya penyewa yang dapat membuat booking
        abort_unless(auth()->user()->role === 'penyewa', 403);

        // Memvalidasi pilihan lapangan, tanggal, dan jam mulai
        $validated = $request->validate([
            'lapangan_id' => ['required', 'integer', 'exists:lapangan,id'],
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai' => [
                'required',
                'date_format:H:i',
                'regex:/^\d{2}:00$/',
            ],
        ]);

        
// Mengambil data lapangan sekaligus nama jenis olahraganya
$lapangan = DB::table('lapangan')
    ->join(
        'jenis_lapangan',
        'lapangan.jenis_id',
        '=',
        'jenis_lapangan.id'
    )
    ->select(
        'lapangan.*',
        'jenis_lapangan.nama_jenis'
    )
    ->where('lapangan.id', $validated['lapangan_id'])
    ->where('lapangan.status', 'aktif')
    ->first();

// Memastikan lapangan masih tersedia
if (!$lapangan) {
    return redirect()
        ->route('penyewa.jadwal.index')
        ->with('error', 'Lapangan tidak tersedia.');
}


        $tanggal = $validated['tanggal'];
        $jamMulai = $validated['jam_mulai'];

        // Mengubah jam menjadi objek waktu
        $waktuMulai = Carbon::parse($tanggal . ' ' . $jamMulai);

        $jamBuka = Carbon::parse($tanggal . ' ' . $lapangan->jam_buka);
        $jamTutup = Carbon::parse($tanggal . ' ' . $lapangan->jam_tutup);

        // Memastikan jam mulai berada dalam jam operasional
        if (
            $waktuMulai->lt($jamBuka) ||
            !$waktuMulai->lt($jamTutup)
        ) {
            return redirect()
                ->route('penyewa.jadwal.index', ['tanggal' => $tanggal])
                ->with('error', 'Jam yang dipilih berada di luar jam operasional.');
        }

        // Mencegah pemilihan slot yang sudah berlalu
        if (
            $tanggal === today()->toDateString() &&
            !$waktuMulai->gt(Carbon::now())
        ) {
            return redirect()
                ->route('penyewa.jadwal.index', ['tanggal' => $tanggal])
                ->with('error', 'Jam tersebut sudah berlalu.');
        }

        // Memeriksa apakah slot satu jam yang dipilih masih kosong
        $jamSelesaiSlot = $waktuMulai->copy()->addHour();

        $bentrok = DB::table('booking')
            ->where('lapangan_id', $lapangan->id)
            ->whereDate('tanggal', $tanggal)
            ->whereIn('status', [
                'menunggu_pembayaran',
                'dibayar',
                'selesai',
            ])
            ->where('jam_mulai', '<', $jamSelesaiSlot->format('H:i:s'))
            ->where('jam_selesai', '>', $waktuMulai->format('H:i:s'))
            ->exists();

        if ($bentrok) {
            return redirect()
                ->route('penyewa.jadwal.index', ['tanggal' => $tanggal])
                ->with('error', 'Slot tersebut baru saja dipesan orang lain.');
        }

        // Membuat pilihan jam selesai sampai jam tutup lapangan
        $opsiJamSelesai = [];

        $waktuSelesai = $waktuMulai->copy()->addHour();

        while ($waktuSelesai->lte($jamTutup)) {

            $opsiJamSelesai[] = $waktuSelesai->format('H:i');

            // Menambahkan satu jam untuk pilihan berikutnya
            $waktuSelesai->addHour();
        }

        // Mengambil empat variasi tarif lapangan
        $tarifJavascript = DB::table('tarif')
            ->where('lapangan_id', $lapangan->id)
            ->get()
            ->mapWithKeys(function ($item) {

                // Menentukan kategori siang atau malam
                $waktu = $item->pakai_lampu ? 'malam' : 'siang';

                $kunci = $item->tipe_hari . '_' . $waktu;

                return [$kunci => (float) $item->harga_per_jam];
            })
            ->all();

        // Menentukan jenis hari berdasarkan tanggal booking
        $tipeHari = Carbon::parse($tanggal)->isWeekend()
            ? 'weekend'
            : 'weekday';

        // Menampilkan halaman pemesanan
        return view('penyewa.booking.create', compact(
            'lapangan',
            'tanggal',
            'jamMulai',
            'opsiJamSelesai',
            'tarifJavascript',
            'tipeHari'
        ));
    }

    /**
     * Memproses dan menyimpan booking baru.
     */
    public function store(Request $request): RedirectResponse
    {
        // Membatasi proses booking hanya untuk penyewa
        abort_unless(auth()->user()->role === 'penyewa', 403);

        // Memvalidasi data yang dikirim dari form booking
        $validated = $request->validate([
            'lapangan_id' => ['required', 'integer', 'exists:lapangan,id'],
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai' => [
                'required',
                'date_format:H:i',
                'regex:/^\d{2}:00$/',
            ],
            'jam_selesai' => [
                'required',
                'date_format:H:i',
                'regex:/^\d{2}:00$/',
            ],
        ]);

        // Menyimpan booking dan audit log dalam satu transaksi database
        $kodeBooking = DB::transaction(function () use ($validated) {

            // Mengunci data lapangan agar pemesanan pada lapangan
            // yang sama tidak diproses bersamaan tanpa pemeriksaan ulang
            $lapangan = DB::table('lapangan')
                ->where('id', $validated['lapangan_id'])
                ->lockForUpdate()
                ->first();

            // Memastikan lapangan masih aktif
            if (!$lapangan || $lapangan->status !== 'aktif') {
                throw ValidationException::withMessages([
                    'lapangan_id' => 'Lapangan sudah tidak tersedia.',
                ]);
            }

            // Membentuk waktu mulai dan selesai booking
            $tanggal = $validated['tanggal'];

            $waktuMulai = Carbon::parse(
                $tanggal . ' ' . $validated['jam_mulai']
            );

            $waktuSelesai = Carbon::parse(
                $tanggal . ' ' . $validated['jam_selesai']
            );

            $jamBuka = Carbon::parse(
                $tanggal . ' ' . $lapangan->jam_buka
            );

            $jamTutup = Carbon::parse(
                $tanggal . ' ' . $lapangan->jam_tutup
            );

            // Memastikan jam selesai setelah jam mulai
            if (!$waktuSelesai->gt($waktuMulai)) {
                throw ValidationException::withMessages([
                    'jam_selesai' => 'Jam selesai harus setelah jam mulai.',
                ]);
            }

            // Memastikan seluruh jadwal berada dalam jam operasional
            if (
                $waktuMulai->lt($jamBuka) ||
                $waktuSelesai->gt($jamTutup)
            ) {
                throw ValidationException::withMessages([
                    'jam_selesai' => 'Jadwal berada di luar jam operasional.',
                ]);
            }

            // Memastikan booking tidak menggunakan waktu yang sudah berlalu
            if (
                $tanggal === today()->toDateString() &&
                !$waktuMulai->gt(Carbon::now())
            ) {
                throw ValidationException::withMessages([
                    'jam_mulai' => 'Waktu booking sudah berlalu.',
                ]);
            }

            // Memeriksa bentrok jadwal sekali lagi sebelum penyimpanan
            $bentrok = DB::table('booking')
                ->where('lapangan_id', $lapangan->id)
                ->whereDate('tanggal', $tanggal)
                ->whereIn('status', [
                    'menunggu_pembayaran',
                    'dibayar',
                    'selesai',
                ])
                ->where('jam_mulai', '<', $waktuSelesai->format('H:i:s'))
                ->where('jam_selesai', '>', $waktuMulai->format('H:i:s'))
                ->exists();

            if ($bentrok) {
                throw ValidationException::withMessages([
                    'jam_mulai' => 'Jadwal sudah dipesan. Silakan pilih waktu lain.',
                ]);
            }

            // Menghitung durasi dalam jam
            $durasiMenit = $waktuMulai->diffInMinutes($waktuSelesai);

            // Memastikan durasi berupa kelipatan satu jam
            if ($durasiMenit <= 0 || $durasiMenit % 60 !== 0) {
                throw ValidationException::withMessages([
                    'jam_selesai' => 'Durasi booking harus menggunakan kelipatan satu jam.',
                ]);
            }

            $durasiJam = $durasiMenit / 60;

            // Menentukan tarif berdasarkan weekday atau weekend
            $tipeHari = $waktuMulai->isWeekend()
                ? 'weekend'
                : 'weekday';

            // Mengambil seluruh tarif lapangan yang dipilih
            $tarif = DB::table('tarif')
                ->where('lapangan_id', $lapangan->id)
                ->get()
                ->keyBy(function ($item) {

                    // Membuat kunci tarif berdasarkan hari dan lampu
                    $waktu = $item->pakai_lampu ? 'malam' : 'siang';

                    return $item->tipe_hari . '_' . $waktu;
                });

            // Mengambil waktu mulai penggunaan lampu
            $jamMulaiLampu = Carbon::parse(
                $tanggal . ' ' . $lapangan->jam_mulai_lampu
            );

            $totalBiaya = 0;

            // Menghitung harga setiap jam secara terpisah
            $waktuHitung = $waktuMulai->copy();

            while ($waktuHitung->lt($waktuSelesai)) {

                // Menentukan apakah jam tersebut sudah menggunakan lampu
                $pakaiLampu = $waktuHitung->gte($jamMulaiLampu);

                // Memilih tarif siang atau malam
                $kategoriWaktu = $pakaiLampu ? 'malam' : 'siang';

                $kunciTarif = $tipeHari . '_' . $kategoriWaktu;

                $dataTarif = $tarif->get($kunciTarif);

                // Menghentikan transaksi jika tarif belum tersedia
                if (!$dataTarif) {
                    throw ValidationException::withMessages([
                        'jam_selesai' => 'Tarif lapangan belum lengkap.',
                    ]);
                }

                // Menambahkan biaya untuk satu jam tersebut
                $totalBiaya += (float) $dataTarif->harga_per_jam;

                // Berpindah ke jam berikutnya
                $waktuHitung->addHour();
            }

            // Membuat kode booking yang unik
            $kodeBooking = 'CRT-'
                . $waktuMulai->format('Ymd')
                . '-'
                . Str::upper(Str::random(6));

            // Menyimpan transaksi booking
            $bookingId = DB::table('booking')->insertGetId([
                'kode_booking' => $kodeBooking,
                'user_id' => auth()->id(),
                'lapangan_id' => $lapangan->id,
                'dibuat_oleh' => auth()->id(),
                'tanggal' => $tanggal,
                'jam_mulai' => $waktuMulai->format('H:i:s'),
                'jam_selesai' => $waktuSelesai->format('H:i:s'),
                'durasi_jam' => $durasiJam,
                'total_biaya' => $totalBiaya,
                'status' => 'menunggu_pembayaran',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Mencatat aktivitas booking pada audit log
            DB::table('audit_log')->insert([
                'user_id' => auth()->id(),
                'aksi' => 'Membuat booking',
                'booking_id' => $bookingId,
                'waktu' => now(),
            ]);

            return $kodeBooking;
        });

        // Mengembalikan penyewa ke jadwal setelah booking berhasil
        return redirect()
            ->route('penyewa.jadwal.index', [
                'tanggal' => $validated['tanggal'],
            ])
            ->with('success', 'Booking berhasil dibuat.')
            ->with('kode_booking', $kodeBooking);
    }
}

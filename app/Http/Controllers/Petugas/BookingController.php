<?php

namespace App\Http\Controllers\Petugas;

// Controller utama Laravel
use App\Http\Controllers\Controller;

// Mengelola request dan respons
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

// Mengakses database
use Illuminate\Support\Facades\DB;

// Membuat kode booking
use Illuminate\Support\Str;

// Menangani validasi data
use Illuminate\Validation\ValidationException;

// Mengatur waktu dan tanggal
use Carbon\Carbon;

// Menggunakan tipe data View
use Illuminate\View\View;


class BookingController extends Controller
{
    /**
     * Menampilkan seluruh transaksi booking.
     */
    public function index(Request $request): View
    {
        // Memastikan hanya petugas yang dapat mengakses halaman ini
        abort_unless(auth()->user()->role === 'petugas', 403);

        // Memvalidasi filter status jika petugas memilihnya
        $validated = $request->validate([
            'status' => [
                'nullable',
                'in:menunggu_pembayaran,dibayar,dibatalkan,selesai',
            ],
        ]);

        // Mengambil data booking beserta nama penyewa dan lapangan
        $query = DB::table('booking')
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
                'booking.*',
                'penyewa.nama as nama_penyewa',
                'lapangan.nama_lapangan'
            );

        // Memfilter data jika petugas memilih status tertentu
        if (!empty($validated['status'])) {
            $query->where('booking.status', $validated['status']);
        }

        // Mengurutkan transaksi terbaru dan membatasi 10 data per halaman
        $booking = $query
            ->orderByDesc('booking.created_at')
            ->orderByDesc('booking.id')
            ->paginate(10)
            ->withQueryString();

        // Menghitung jumlah booking berdasarkan status
        $totalBooking = DB::table('booking')->count();

        $menunggu = DB::table('booking')
            ->where('status', 'menunggu_pembayaran')
            ->count();

        $dibayar = DB::table('booking')
            ->where('status', 'dibayar')
            ->count();

        $dibatalkan = DB::table('booking')
            ->where('status', 'dibatalkan')
            ->count();

        // Mengirim data ke halaman kelola booking
        return view('petugas.booking.index', compact(
            'booking',
            'totalBooking',
            'menunggu',
            'dibayar',
            'dibatalkan'
        ));
    }

    /**
     * Mengonfirmasi pembayaran booking.
     */
    public function confirmPayment(int $id): RedirectResponse
    {
        // Memastikan hanya petugas yang dapat mengonfirmasi pembayaran
        abort_unless(auth()->user()->role === 'petugas', 403);

        // Memproses perubahan status secara aman
        $hasil = DB::transaction(function () use ($id) {

            // Mengunci transaksi sebelum status diperiksa
            $booking = DB::table('booking')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$booking) {
                return 'not_found';
            }

            // Pembayaran hanya bisa dikonfirmasi jika masih menunggu
            if ($booking->status !== 'menunggu_pembayaran') {
                return 'not_allowed';
            }

            // Mengubah status menjadi dibayar
            DB::table('booking')
                ->where('id', $id)
                ->update([
                    'status' => 'dibayar',
                    'updated_at' => now(),
                ]);

            // Mencatat konfirmasi pembayaran ke audit log
            DB::table('audit_log')->insert([
                'user_id' => auth()->id(),
                'aksi' => 'Mengonfirmasi pembayaran',
                'booking_id' => $id,
                'waktu' => now(),
            ]);

            return 'success';
        });

        // Memeriksa hasil proses konfirmasi
        abort_if($hasil === 'not_found', 404);

        if ($hasil === 'not_allowed') {
            return back()->with(
                'error',
                'Pembayaran tidak dapat dikonfirmasi karena status booking sudah berubah.'
            );
        }

        return back()->with(
            'success',
            'Pembayaran berhasil dikonfirmasi.'
        );
    }

    /**
     * Membatalkan booking melalui akun petugas.
     */
    public function cancel(int $id): RedirectResponse
    {
        // Memastikan hanya petugas yang dapat membatalkan booking
        abort_unless(auth()->user()->role === 'petugas', 403);

        $hasil = DB::transaction(function () use ($id) {

            // Mengunci booking sebelum mengubah status
            $booking = DB::table('booking')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$booking) {
                return 'not_found';
            }

            // Booking yang sudah selesai atau dibatalkan tidak bisa dibatalkan lagi
            if (!in_array($booking->status, [
                'menunggu_pembayaran',
                'dibayar',
            ])) {
                return 'not_allowed';
            }

            // Mengubah status booking menjadi dibatalkan
            DB::table('booking')
                ->where('id', $id)
                ->update([
                    'status' => 'dibatalkan',
                    'updated_at' => now(),
                ]);

            // Mencatat pembatalan oleh petugas
            DB::table('audit_log')->insert([
                'user_id' => auth()->id(),
                'aksi' => 'Petugas membatalkan booking',
                'booking_id' => $id,
                'waktu' => now(),
            ]);

            return 'success';
        });

        abort_if($hasil === 'not_found', 404);

        if ($hasil === 'not_allowed') {
            return back()->with(
                'error',
                'Booking tidak dapat dibatalkan karena statusnya sudah tidak sesuai.'
            );
        }

        return back()->with(
            'success',
            'Booking berhasil dibatalkan.'
        );
    }

    /**
     * Menandai penyewaan yang sudah selesai.
     */
    public function complete(int $id): RedirectResponse
    {
        // Memastikan hanya petugas yang dapat menyelesaikan booking
        abort_unless(auth()->user()->role === 'petugas', 403);

        $hasil = DB::transaction(function () use ($id) {

            // Mengunci booking sebelum perubahan status
            $booking = DB::table('booking')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$booking) {
                return 'not_found';
            }

            // Booking harus sudah dibayar sebelum dinyatakan selesai
            if ($booking->status !== 'dibayar') {
                return 'not_allowed';
            }

            // Mengubah status booking menjadi selesai
            DB::table('booking')
                ->where('id', $id)
                ->update([
                    'status' => 'selesai',
                    'updated_at' => now(),
                ]);

            // Mencatat aktivitas penyelesaian booking
            DB::table('audit_log')->insert([
                'user_id' => auth()->id(),
                'aksi' => 'Menyelesaikan booking',
                'booking_id' => $id,
                'waktu' => now(),
            ]);

            return 'success';
        });

        abort_if($hasil === 'not_found', 404);

        if ($hasil === 'not_allowed') {
            return back()->with(
                'error',
                'Booking harus berstatus dibayar sebelum dapat diselesaikan.'
            );
        }

        return back()->with(
            'success',
            'Booking berhasil ditandai selesai.'
        );
    }


/**
 * Menampilkan form pembuatan booking oleh petugas.
 */
public function create(): View
{
    // Memastikan hanya petugas yang dapat membuka halaman ini
    abort_unless(auth()->user()->role === 'petugas', 403);

    // Mengambil seluruh akun yang memiliki role penyewa
    $penyewa = DB::table('users')
        ->select('id', 'nama', 'username')
        ->where('role', 'penyewa')
        ->orderBy('nama')
        ->get();

    // Mengambil lapangan aktif beserta nama jenis olahraganya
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

    // Mengambil seluruh tarif untuk lapangan yang aktif
    $daftarId = $lapangan->pluck('id');

    $tarif = DB::table('tarif')
        ->whereIn('lapangan_id', $daftarId)
        ->get()
        ->groupBy('lapangan_id');

    // Menyusun data lapangan dan tarif untuk perhitungan di browser
    $dataLapangan = $lapangan->mapWithKeys(function ($data) use ($tarif) {

        $tarifLapangan = $tarif->get($data->id, collect());

        $daftarHarga = [];

        // Mengelompokkan harga berdasarkan hari dan penggunaan lampu
        foreach ($tarifLapangan as $item) {

            $waktu = $item->pakai_lampu ? 'malam' : 'siang';

            $kunci = $item->tipe_hari . '_' . $waktu;

            $daftarHarga[$kunci] = (float) $item->harga_per_jam;
        }

        // Mengirim informasi lapangan dan tarif berdasarkan ID
        return [
            $data->id => [
                'nama_lapangan' => $data->nama_lapangan,
                'nama_jenis' => $data->nama_jenis,
                'jam_buka' => substr($data->jam_buka, 0, 5),
                'jam_tutup' => substr($data->jam_tutup, 0, 5),
                'jam_mulai_lampu' => substr($data->jam_mulai_lampu, 0, 5),
                'tarif' => $daftarHarga,
            ],
        ];
    })->all();

    // Menampilkan form pembuatan booking
    return view('petugas.booking.create', compact(
        'penyewa',
        'lapangan',
        'dataLapangan'
    ));
}


/**
 * Menyimpan booking yang dibuat oleh petugas.
 */
public function store(Request $request): RedirectResponse
{
    // Memastikan hanya petugas yang dapat membuat booking
    abort_unless(auth()->user()->role === 'petugas', 403);

    // Memvalidasi seluruh data dari form
    $validated = $request->validate([
        'user_id' => ['required', 'integer', 'exists:users,id'],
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
    ], [
        'user_id.required' => 'Penyewa wajib dipilih.',
        'lapangan_id.required' => 'Lapangan wajib dipilih.',
        'tanggal.required' => 'Tanggal booking wajib diisi.',
        'tanggal.after_or_equal' => 'Tanggal booking tidak boleh sebelum hari ini.',
        'jam_mulai.required' => 'Jam mulai wajib dipilih.',
        'jam_selesai.required' => 'Jam selesai wajib dipilih.',
    ]);

    // Memproses booking dalam satu transaksi database
    $kodeBooking = DB::transaction(function () use ($validated) {

        // Memastikan akun yang dipilih benar-benar penyewa
        $penyewa = DB::table('users')
            ->where('id', $validated['user_id'])
            ->where('role', 'penyewa')
            ->first();

        if (!$penyewa) {
            throw ValidationException::withMessages([
                'user_id' => 'Akun yang dipilih bukan akun penyewa.',
            ]);
        }

        // Mengunci data lapangan agar pemeriksaan jadwal tidak
        // dilakukan bersamaan dengan proses booking lain pada lapangan sama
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

        $tanggal = $validated['tanggal'];

        // Membentuk waktu mulai dan selesai booking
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

        // Memastikan jam selesai lebih besar daripada jam mulai
        if (!$waktuSelesai->gt($waktuMulai)) {
            throw ValidationException::withMessages([
                'jam_selesai' => 'Jam selesai harus setelah jam mulai.',
            ]);
        }

        // Memastikan jadwal berada dalam jam operasional lapangan
        if (
            $waktuMulai->lt($jamBuka) ||
            $waktuSelesai->gt($jamTutup)
        ) {
            throw ValidationException::withMessages([
                'jam_selesai' => 'Jadwal berada di luar jam operasional.',
            ]);
        }

        // Mencegah petugas membuat booking pada waktu yang sudah berlalu
        if (
            $tanggal === today()->toDateString() &&
            !$waktuMulai->gt(now())
        ) {
            throw ValidationException::withMessages([
                'jam_mulai' => 'Waktu booking sudah berlalu.',
            ]);
        }

        // Memeriksa apakah jadwal bertabrakan dengan transaksi lain
        $bentrok = DB::table('booking')
            ->where('lapangan_id', $lapangan->id)
            ->whereDate('tanggal', $tanggal)
            ->whereIn('status', [
                'menunggu_pembayaran',
                'dibayar',
                'selesai',
            ])
            ->where(
                'jam_mulai',
                '<',
                $waktuSelesai->format('H:i:s')
            )
            ->where(
                'jam_selesai',
                '>',
                $waktuMulai->format('H:i:s')
            )
            ->exists();

        if ($bentrok) {
            throw ValidationException::withMessages([
                'jam_mulai' => 'Jadwal sudah dipesan. Pilih waktu lain.',
            ]);
        }

        // Menghitung durasi penyewaan
        $durasiMenit = $waktuMulai->diffInMinutes($waktuSelesai);

        // Memastikan durasi menggunakan kelipatan satu jam
        if ($durasiMenit <= 0 || $durasiMenit % 60 !== 0) {
            throw ValidationException::withMessages([
                'jam_selesai' => 'Durasi booking harus kelipatan satu jam.',
            ]);
        }

        $durasiJam = $durasiMenit / 60;

        // Menentukan weekday atau weekend
        $tipeHari = $waktuMulai->isWeekend()
            ? 'weekend'
            : 'weekday';

        // Mengambil empat kategori tarif lapangan
        $tarif = DB::table('tarif')
            ->where('lapangan_id', $lapangan->id)
            ->get()
            ->keyBy(function ($item) {

                // Membentuk kategori siang atau malam
                $waktu = $item->pakai_lampu ? 'malam' : 'siang';

                return $item->tipe_hari . '_' . $waktu;
            });

        // Mengambil waktu mulai penggunaan lampu
        $jamMulaiLampu = Carbon::parse(
            $tanggal . ' ' . $lapangan->jam_mulai_lampu
        );

        $totalBiaya = 0;

        // Menghitung tarif untuk setiap jam secara terpisah
        $waktuHitung = $waktuMulai->copy();

        while ($waktuHitung->lt($waktuSelesai)) {

            // Memeriksa apakah jam ini sudah menggunakan lampu
            $pakaiLampu = $waktuHitung->gte($jamMulaiLampu);

            // Menentukan tarif siang atau malam
            $kategoriWaktu = $pakaiLampu ? 'malam' : 'siang';

            $kunciTarif = $tipeHari . '_' . $kategoriWaktu;

            $dataTarif = $tarif->get($kunciTarif);

            // Menghentikan penyimpanan jika tarif belum tersedia
            if (!$dataTarif) {
                throw ValidationException::withMessages([
                    'jam_selesai' => 'Tarif lapangan belum lengkap.',
                ]);
            }

            // Menambahkan biaya satu jam ke total
            $totalBiaya += (float) $dataTarif->harga_per_jam;

            // Melanjutkan ke jam berikutnya
            $waktuHitung->addHour();
        }

        // Membuat kode booking yang unik
        $kodeBooking = 'CRT-'
            . $waktuMulai->format('Ymd')
            . '-'
            . Str::upper(Str::random(6));

        // Menyimpan booking atas nama penyewa yang dipilih
        $bookingId = DB::table('booking')->insertGetId([
            'kode_booking' => $kodeBooking,
            'user_id' => $penyewa->id,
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

        // Mencatat aktivitas petugas ke audit log
        DB::table('audit_log')->insert([
            'user_id' => auth()->id(),
            'aksi' => 'Petugas membuat booking',
            'booking_id' => $bookingId,
            'waktu' => now(),
        ]);

        return $kodeBooking;
    });

    // Kembali ke daftar transaksi setelah booking berhasil
    return redirect()
        ->route('petugas.booking.index')
        ->with('success', 'Booking berhasil dibuat. Kode Booking: ' . $kodeBooking);
}

}

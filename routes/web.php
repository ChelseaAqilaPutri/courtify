<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

// ADMIN
// Menghubungkan route dengan controller dashboard admin
use App\Http\Controllers\Admin\DashboardController;

// Controller untuk mengelola data lapangan
use App\Http\Controllers\Admin\LapanganController;

// Controller untuk mengelola jenis lapangan
use App\Http\Controllers\Admin\JenisLapanganController;

// Controller untuk pengelolaan tarif lapangan
use App\Http\Controllers\Admin\TarifController;

// Controller untuk pengelolaan pengguna
use App\Http\Controllers\Admin\PenggunaController;

// Controller khusus laporan pendapatan admin
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;

// Controller untuk halaman audit log admin
use App\Http\Controllers\Admin\AuditLogController as AdminAuditLogController;



//============================================================


// PENYEWA
// Controller untuk menampilkan jadwal lapangan penyewa
use App\Http\Controllers\Penyewa\JadwalController;

// Controller untuk proses pemesanan lapangan
use App\Http\Controllers\Penyewa\BookingController;

// Controller untuk riwayat dan pembatalan booking penyewa
use App\Http\Controllers\Penyewa\RiwayatBookingController;

// Controller dashboard penyewa
use App\Http\Controllers\Penyewa\DashboardController as PenyewaDashboardController;

// Controller untuk profil penyewa
use App\Http\Controllers\Penyewa\ProfileController as PenyewaProfileController;


//==============================================================


// PETUGAS
// Controller khusus dashboard petugas
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;

// Controller untuk mengelola transaksi booking petugas
use App\Http\Controllers\Petugas\BookingController as PetugasBookingController;

// Mengelola validasi form dan respons
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

// Membuat waktu dan tanggal booking
use Carbon\Carbon;

// Membuat kode booking secara acak
use Illuminate\Support\Str;

// Menangani kegagalan validasi
use Illuminate\Validation\ValidationException;

// Controller untuk jadwal lapangan petugas
use App\Http\Controllers\Petugas\JadwalController as PetugasJadwalController;



//===============================================================


// Halaman utama diarahkan ke halaman login
Route::redirect('/', '/login');

// ==========================================
// ROUTE LOGIN
// ==========================================

// Menampilkan halaman login
Route::get('/login', [LoginController::class, 'index'])
    ->name('login');

// Memproses username dan password
Route::post('/login', [LoginController::class, 'authenticate'])
    ->name('login.process');

// ==========================================
// ROUTE YANG MEMERLUKAN LOGIN
// ==========================================

Route::middleware('auth')->group(function () {

    // Mengakhiri sesi pengguna
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');




    // ================== Dashboard Admin =========================
    // Menampilkan dashboard khusus admin
     Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard');

    // ==========================================
    // ROUTE KELOLA LAPANGAN
    // ==========================================

    // Menampilkan daftar lapangan
     Route::get('/admin/lapangan', [LapanganController::class, 'index'])
    ->name('admin.lapangan.index');

    // Menampilkan form tambah lapangan
    Route::get('/admin/lapangan/create', [LapanganController::class, 'create'])
    ->name('admin.lapangan.create');

   // Menyimpan lapangan baru
    Route::post('/admin/lapangan', [LapanganController::class, 'store'])
    ->name('admin.lapangan.store');

   // Menampilkan form edit lapangan
    Route::get('/admin/lapangan/{id}/edit', [LapanganController::class, 'edit'])
    ->whereNumber('id')
    ->name('admin.lapangan.edit');

   // Memperbarui data lapangan
    Route::put('/admin/lapangan/{id}', [LapanganController::class, 'update'])
    ->whereNumber('id')
    ->name('admin.lapangan.update');

   // Menghapus data lapangan
    Route::delete('/admin/lapangan/{id}', [LapanganController::class, 'destroy'])
    ->whereNumber('id')
    ->name('admin.lapangan.destroy');

    // ==========================================
   // ROUTE KELOLA JENIS LAPANGAN
   // ==========================================

   // Menampilkan daftar jenis lapangan
    Route::get('/admin/jenis-lapangan', [JenisLapanganController::class, 'index'])
    ->name('admin.jenis-lapangan.index');

   // Menampilkan form tambah jenis lapangan
   Route::get('/admin/jenis-lapangan/create', [JenisLapanganController::class, 'create'])
    ->name('admin.jenis-lapangan.create');

   // Menyimpan jenis lapangan baru
    Route::post('/admin/jenis-lapangan', [JenisLapanganController::class, 'store'])
    ->name('admin.jenis-lapangan.store');

   // Menampilkan form edit jenis lapangan
   Route::get('/admin/jenis-lapangan/{id}/edit', [JenisLapanganController::class, 'edit'])
    ->whereNumber('id')
    ->name('admin.jenis-lapangan.edit');

   // Memperbarui jenis lapangan
    Route::put('/admin/jenis-lapangan/{id}', [JenisLapanganController::class, 'update'])
    ->whereNumber('id')
    ->name('admin.jenis-lapangan.update');

   // Menghapus jenis lapangan
    Route::delete('/admin/jenis-lapangan/{id}', [JenisLapanganController::class, 'destroy'])
    ->whereNumber('id')
    ->name('admin.jenis-lapangan.destroy');

    
    
    // ==========================================
// ROUTE PENGELOLAAN TARIF
// ==========================================

// Menampilkan tarif seluruh lapangan
Route::get('/admin/tarif', [TarifController::class, 'index'])
    ->name('admin.tarif.index');

// Menampilkan form edit tarif berdasarkan lapangan
Route::get('/admin/tarif/{lapanganId}/edit', [TarifController::class, 'edit'])
    ->whereNumber('lapanganId')
    ->name('admin.tarif.edit');

// Memperbarui tarif lapangan
Route::put('/admin/tarif/{lapanganId}', [TarifController::class, 'update'])
    ->whereNumber('lapanganId')
    ->name('admin.tarif.update');



    // ==========================================
// ROUTE PENGELOLAAN PENGGUNA
// ==========================================

// Menampilkan daftar pengguna
Route::get('/admin/pengguna', [PenggunaController::class, 'index'])
    ->name('admin.pengguna.index');

// Menampilkan form tambah pengguna
Route::get('/admin/pengguna/create', [PenggunaController::class, 'create'])
    ->name('admin.pengguna.create');

// Menyimpan pengguna baru
Route::post('/admin/pengguna', [PenggunaController::class, 'store'])
    ->name('admin.pengguna.store');

// Menampilkan form edit pengguna
Route::get('/admin/pengguna/{id}/edit', [PenggunaController::class, 'edit'])
    ->whereNumber('id')
    ->name('admin.pengguna.edit');

// Memperbarui data pengguna
Route::put('/admin/pengguna/{id}', [PenggunaController::class, 'update'])
    ->whereNumber('id')
    ->name('admin.pengguna.update');

// Menghapus akun pengguna
Route::delete('/admin/pengguna/{id}', [PenggunaController::class, 'destroy'])
    ->whereNumber('id')
    ->name('admin.pengguna.destroy');



    // ==========================================
// ROUTE LAPORAN PENDAPATAN ADMIN
// ==========================================

// Menampilkan halaman laporan pendapatan
Route::get('/admin/laporan-pendapatan', [
    AdminLaporanController::class,
    'index'
])->name('admin.laporan.index');

// Mengunduh laporan pendapatan dalam format CSV
Route::get('/admin/laporan-pendapatan/ekspor', [
    AdminLaporanController::class,
    'export'
])->name('admin.laporan.export');


// ==========================================
// ROUTE AUDIT LOG ADMIN
// ==========================================

// Menampilkan seluruh aktivitas pengguna
Route::get('/admin/audit-log', [
    AdminAuditLogController::class,
    'index'
])->name('admin.audit.index');








    // ================== Dashboard Petugas =========================
    // Dashboard Petugas
Route::get('/petugas/dashboard', [PetugasDashboardController::class, 'index'])
    ->name('petugas.dashboard');


    // ==========================================
// ROUTE KELOLA BOOKING PETUGAS
// ==========================================

// Menampilkan daftar booking
Route::get('/petugas/booking', [PetugasBookingController::class, 'index'])
    ->name('petugas.booking.index');

// Mengonfirmasi pembayaran
Route::post('/petugas/booking/{id}/konfirmasi', [PetugasBookingController::class, 'confirmPayment'])
    ->whereNumber('id')
    ->name('petugas.booking.confirm');

// Membatalkan booking
Route::post('/petugas/booking/{id}/batal', [PetugasBookingController::class, 'cancel'])
    ->whereNumber('id')
    ->name('petugas.booking.cancel');

// Menandai booking selesai
Route::post('/petugas/booking/{id}/selesai', [PetugasBookingController::class, 'complete'])
    ->whereNumber('id')
    ->name('petugas.booking.complete');

    

    // ==========================================
// ROUTE BUAT BOOKING OLEH PETUGAS
// ==========================================

// Menampilkan form booking untuk penyewa
Route::get('/petugas/booking/create', [PetugasBookingController::class, 'create'])
    ->name('petugas.booking.create');

// Menyimpan booking yang dibuat oleh petugas
Route::post('/petugas/booking', [PetugasBookingController::class, 'store'])
    ->name('petugas.booking.store');



    // ==========================================
// ROUTE JADWAL LAPANGAN PETUGAS
// ==========================================

// Menampilkan jadwal seluruh lapangan
Route::get('/petugas/jadwal', [PetugasJadwalController::class, 'index'])
    ->name('petugas.jadwal.index');





    


    // ================== Dashboard Penyewa =========================
    // Menampilkan dashboard penyewa
Route::get('/penyewa/dashboard', [
    PenyewaDashboardController::class,
    'index'
])->name('penyewa.dashboard');

    // Menampilkan jadwal lapangan untuk penyewa
Route::get('/penyewa/jadwal', [JadwalController::class, 'index'])
    ->name('penyewa.jadwal.index');

    // ==========================================
// ROUTE BOOKING PENYEWA
// ==========================================

// Menampilkan form pemesanan lapangan
Route::get('/penyewa/booking/create', [BookingController::class, 'create'])
    ->name('penyewa.booking.create');

// Memproses dan menyimpan booking
Route::post('/penyewa/booking', [BookingController::class, 'store'])
    ->name('penyewa.booking.store');


    // ==========================================
// ROUTE RIWAYAT BOOKING PENYEWA
// ==========================================

// Menampilkan seluruh riwayat booking milik penyewa
Route::get('/penyewa/riwayat-booking', [RiwayatBookingController::class, 'index'])
    ->name('penyewa.riwayat.index');

// Menampilkan detail dan bukti booking
Route::get('/penyewa/booking/{id}', [RiwayatBookingController::class, 'show'])
    ->whereNumber('id')
    ->name('penyewa.booking.show');

// Memproses pembatalan booking
Route::post('/penyewa/booking/{id}/batal', [RiwayatBookingController::class, 'cancel'])
    ->whereNumber('id')
    ->name('penyewa.booking.cancel');


    // ==========================================
// ROUTE PROFIL PENYEWA
// ==========================================

// Menampilkan halaman profil penyewa
Route::get('/penyewa/profil', [
    PenyewaProfileController::class,
    'index'
])->name('penyewa.profil');

// Memperbarui informasi akun penyewa
Route::put('/penyewa/profil', [
    PenyewaProfileController::class,
    'update'
])->name('penyewa.profil.update');


});

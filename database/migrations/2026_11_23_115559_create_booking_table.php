<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel booking untuk menyimpan transaksi penyewaan.
     */
    public function up(): void
    {
        Schema::create('booking', function (Blueprint $table) {
            $table->id();

            // Kode booking dibuat unik untuk setiap transaksi
            $table->string('kode_booking', 30)->unique();

            // Menghubungkan booking dengan penyewa
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            // Menghubungkan booking dengan lapangan yang disewa
            $table->foreignId('lapangan_id')
                  ->constrained('lapangan')
                  ->restrictOnDelete();

            // Mencatat pengguna yang membuat booking
            // Bisa penyewa sendiri atau petugas
            $table->foreignId('dibuat_oleh')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Jadwal penyewaan
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');

            // Durasi dan total biaya penyewaan
            $table->decimal('durasi_jam', 5, 2);
            $table->decimal('total_biaya', 12, 2);

            // Status transaksi booking
            $table->enum('status', [
                'menunggu_pembayaran',
                'dibayar',
                'dibatalkan',
                'selesai'
            ])->default('menunggu_pembayaran');

            $table->timestamps();

            // Mempermudah pencarian jadwal booking berdasarkan lapangan dan tanggal
            $table->index(['lapangan_id', 'tanggal']);
        });
    }

    /**
     * Menghapus tabel booking.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking');
    }
};

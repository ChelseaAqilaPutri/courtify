<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel audit_log untuk mencatat aktivitas pengguna.
     */
    public function up(): void
    {
        Schema::create('audit_log', function (Blueprint $table) {
            $table->id();

            // Pengguna yang melakukan aktivitas
            // Dibuat nullable agar riwayat tetap tersimpan jika akun dihapus
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Jenis aktivitas yang dilakukan pengguna
            $table->string('aksi', 100);

            // Booking terkait, jika aktivitas berhubungan dengan transaksi
            $table->foreignId('booking_id')
                  ->nullable()
                  ->constrained('booking')
                  ->nullOnDelete();

            // Waktu aktivitas dilakukan
            $table->timestamp('waktu')->useCurrent();

            // Mempermudah pencarian aktivitas berdasarkan pengguna dan waktu
            $table->index(['user_id', 'waktu']);
            $table->index('aksi');
        });
    }

    /**
     * Menghapus tabel audit_log.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_log');
    }
};

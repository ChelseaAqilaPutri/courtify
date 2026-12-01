<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel lapangan.
     */
    public function up(): void
    {
        Schema::create('lapangan', function (Blueprint $table) {
            $table->id();

            // Menghubungkan lapangan dengan jenis olahraga
            $table->foreignId('jenis_id')
                  ->constrained('jenis_lapangan')
                  ->restrictOnDelete();

            // Informasi lapangan
            $table->string('nama_lapangan', 100);
            $table->string('gambar')->nullable();

            // Jam operasional lapangan
            $table->time('jam_buka');
            $table->time('jam_tutup');

            // Waktu mulai penggunaan lampu
            $table->time('jam_mulai_lampu');

            // Status ketersediaan lapangan
            $table->string('status', 20)->default('aktif');

            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel lapangan.
     */
    public function down(): void
    {
        Schema::dropIfExists('lapangan');
    }
};

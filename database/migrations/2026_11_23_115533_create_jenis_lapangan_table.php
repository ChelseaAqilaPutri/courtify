<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel jenis_lapangan.
     */
    public function up(): void
    {
        Schema::create('jenis_lapangan', function (Blueprint $table) {
            $table->id();

            // Nama kategori atau jenis olahraga
            $table->string('nama_jenis', 50)->unique();

            // Waktu data dibuat dan diperbarui
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel jenis_lapangan.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_lapangan');
    }
};

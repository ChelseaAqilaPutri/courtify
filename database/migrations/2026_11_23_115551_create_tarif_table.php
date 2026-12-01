<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel tarif untuk menyimpan harga sewa lapangan.
     */
    public function up(): void
    {
        Schema::create('tarif', function (Blueprint $table) {
            $table->id();

            // Menghubungkan tarif dengan lapangan
            $table->foreignId('lapangan_id')
                  ->constrained('lapangan')
                  ->cascadeOnDelete();

            // Jenis hari: weekday (Senin-Jumat) atau weekend (Sabtu-Minggu)
            $table->enum('tipe_hari', ['weekday', 'weekend']);

            // Menentukan tarif dengan lampu atau tanpa lampu
            $table->boolean('pakai_lampu')->default(false);

            // Harga sewa per jam dalam rupiah
            $table->decimal('harga_per_jam', 12, 2);

            $table->timestamps();

            // Mencegah kombinasi tarif yang sama tercatat dua kali
            $table->unique(
                ['lapangan_id', 'tipe_hari', 'pakai_lampu'],
                'tarif_lapangan_hari_lampu_unique'
            );
        });
    }

    /**
     * Menghapus tabel tarif.
     */
    public function down(): void
    {
        Schema::dropIfExists('tarif');
    }
};

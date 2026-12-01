<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel users untuk menyimpan data pengguna.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Informasi akun pengguna
            $table->string('nama', 100);
            $table->string('username', 50)->unique();
            $table->string('password');

            // Hak akses: penyewa, petugas, atau admin
            $table->string('role', 20)->default('penyewa')->index();

            // Nomor HP boleh kosong
            $table->string('no_hp', 20)->nullable();

            // Waktu pembuatan dan perubahan data
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel users jika migration dibatalkan.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};



<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Mengisi database COURTIFY dengan data dummy.
     */
    public function run(): void
    {
        $now = now();

        // ==========================================
        // 1. DATA PENGGUNA
        // ==========================================

        $users = [
            [
                'nama' => 'Penyewa Satu',
                'username' => 'penyewa1',
                'role' => 'penyewa',
                'no_hp' => '081200000001',
            ],
            [
                'nama' => 'Penyewa Dua',
                'username' => 'penyewa2',
                'role' => 'penyewa',
                'no_hp' => '081200000002',
            ],
            [
                'nama' => 'Petugas Satu',
                'username' => 'petugas1',
                'role' => 'petugas',
                'no_hp' => '081200000003',
            ],
            [
                'nama' => 'Administrator',
                'username' => 'admin',
                'role' => 'admin',
                'no_hp' => '081200000004',
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->updateOrInsert(
                ['username' => $user['username']],
                [
                    'nama' => $user['nama'],
                    'password' => Hash::make('courtify123'),
                    'role' => $user['role'],
                    'no_hp' => $user['no_hp'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        // ==========================================
        // 2. DATA JENIS LAPANGAN
        // ==========================================

        $jenisLapangan = [
            'sepak bola',
            'mini soccer',
            'futsal',
            'voli',
            'tennis',
            'padel',
            'badminton',
        ];

        foreach ($jenisLapangan as $jenis) {
            DB::table('jenis_lapangan')->insertOrIgnore([
                'nama_jenis' => $jenis,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // ==========================================
        // 3. DATA LAPANGAN
        // ==========================================

        $lapangan = [
            [
                'nama_lapangan' => 'Futsal A',
                'jenis' => 'futsal',
                'harga_weekday_siang' => 100000,
                'harga_weekday_malam' => 120000,
                'harga_weekend_siang' => 130000,
                'harga_weekend_malam' => 150000,
            ],
            [
                'nama_lapangan' => 'Badminton A',
                'jenis' => 'badminton',
                'harga_weekday_siang' => 50000,
                'harga_weekday_malam' => 65000,
                'harga_weekend_siang' => 60000,
                'harga_weekend_malam' => 75000,
            ],
            [
                'nama_lapangan' => 'Padel A',
                'jenis' => 'padel',
                'harga_weekday_siang' => 150000,
                'harga_weekday_malam' => 180000,
                'harga_weekend_siang' => 175000,
                'harga_weekend_malam' => 200000,
            ],
        ];

        foreach ($lapangan as $data) {

            // Mengambil ID jenis lapangan sesuai namanya
            $jenisId = DB::table('jenis_lapangan')
                ->where('nama_jenis', $data['jenis'])
                ->value('id');

            // Menyimpan data lapangan
            DB::table('lapangan')->updateOrInsert(
                ['nama_lapangan' => $data['nama_lapangan']],
                [
                    'jenis_id' => $jenisId,
                    'gambar' => null,
                    'jam_buka' => '08:00:00',
                    'jam_tutup' => '22:00:00',
                    'jam_mulai_lampu' => '17:00:00',
                    'status' => 'aktif',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            // Mengambil ID lapangan yang baru disimpan
            $lapanganId = DB::table('lapangan')
                ->where('nama_lapangan', $data['nama_lapangan'])
                ->value('id');

            // ======================================
            // 4. DATA TARIF SETIAP LAPANGAN
            // ======================================

            $tarif = [
                'weekday' => [
                    false => $data['harga_weekday_siang'],
                    true => $data['harga_weekday_malam'],
                ],
                'weekend' => [
                    false => $data['harga_weekend_siang'],
                    true => $data['harga_weekend_malam'],
                ],
            ];

            foreach ($tarif as $tipeHari => $harga) {
                foreach ($harga as $pakaiLampu => $nominal) {

                    DB::table('tarif')->updateOrInsert(
                        [
                            'lapangan_id' => $lapanganId,
                            'tipe_hari' => $tipeHari,
                            'pakai_lampu' => (int) $pakaiLampu,
                        ],
                        [
                            'harga_per_jam' => $nominal,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]
                    );
                }
            }
        }
    }
}

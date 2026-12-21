<?php

namespace Database\Seeders;

use App\Models\Anggota;
use Illuminate\Database\Seeder;

class AnggotaSeeder extends Seeder
{
    /**
     * Seed data contoh anggota koperasi.
     */
    public function run(): void
    {
        $anggotas = [
            [
                'nik' => '3201010101010001',
                'nama' => 'Budi Santoso',
                'alamat' => 'Jl. Merdeka No. 12, Jakarta Pusat',
                'no_telepon' => '0895629391541',
                'email' => 'budi.santoso@example.com',
                'tanggal_bergabung' => '2025-01-15',
                'status' => 'aktif',
            ],
            [
                'nik' => '3201010101010002',
                'nama' => 'Siti Aminah',
                'alamat' => 'Jl. Melati No. 8, Bandung',
                'no_telepon' => '081234567002',
                'email' => 'siti.aminah@example.com',
                'tanggal_bergabung' => '2025-02-20',
                'status' => 'aktif',
            ],
            [
                'nik' => '3201010101010003',
                'nama' => 'Ahmad Fauzi',
                'alamat' => 'Jl. Kenanga No. 21, Surabaya',
                'no_telepon' => '081234567003',
                'email' => 'ahmad.fauzi@example.com',
                'tanggal_bergabung' => '2025-03-10',
                'status' => 'aktif',
            ],
            [
                'nik' => '3201010101010004',
                'nama' => 'Dewi Lestari',
                'alamat' => 'Jl. Mawar No. 5, Yogyakarta',
                'no_telepon' => '081234567004',
                'email' => 'dewi.lestari@example.com',
                'tanggal_bergabung' => '2025-04-05',
                'status' => 'aktif',
            ],
            [
                'nik' => '3201010101010005',
                'nama' => 'Rudi Hartono',
                'alamat' => 'Jl. Anggrek No. 17, Semarang',
                'no_telepon' => '081234567005',
                'email' => 'rudi.hartono@example.com',
                'tanggal_bergabung' => '2025-05-12',
                'status' => 'aktif',
            ],
        ];

        foreach ($anggotas as $anggota) {
            Anggota::firstOrCreate(['nik' => $anggota['nik']], $anggota);
        }
    }
}

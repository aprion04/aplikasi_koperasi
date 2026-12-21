<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Pinjaman;
use App\Models\User;
use Illuminate\Database\Seeder;

class PinjamanSeeder extends Seeder
{
    /**
     * Seed data pinjaman untuk anggota contoh.
     */
    public function run(): void
    {
        $adminId = User::where('role', 'admin')->value('id');

        $data = [
            [
                'nik' => '3201010101010001',
                'jumlah_pengajuan' => 5000000,
                'jumlah_disetujui' => 5000000,
                'bunga_persen' => 1.50,
                'tenor_bulan' => 10,
                'status' => 'disetujui',
                'created_at' => '2025-08-05 09:00:00',
            ],
            [
                'nik' => '3201010101010002',
                'jumlah_pengajuan' => 3000000,
                'jumlah_disetujui' => 3000000,
                'bunga_persen' => 1.50,
                'tenor_bulan' => 6,
                'status' => 'disetujui',
                'created_at' => '2025-09-12 10:30:00',
            ],
            [
                'nik' => '3201010101010003',
                'jumlah_pengajuan' => 2000000,
                'jumlah_disetujui' => null,
                'bunga_persen' => 1.50,
                'tenor_bulan' => 6,
                'status' => 'pengajuan',
                'created_at' => '2025-10-01 08:45:00',
            ],
            [
                'nik' => '3201010101010004',
                'jumlah_pengajuan' => 4000000,
                'jumlah_disetujui' => 4000000,
                'bunga_persen' => 1.50,
                'tenor_bulan' => 12,
                'status' => 'disetujui',
                'created_at' => '2025-11-15 13:20:00',
            ],
            [
                'nik' => '3201010101010005',
                'jumlah_pengajuan' => 1500000,
                'jumlah_disetujui' => null,
                'bunga_persen' => 1.50,
                'tenor_bulan' => 6,
                'status' => 'ditolak',
                'created_at' => '2026-01-10 11:10:00',
            ],
        ];

        foreach ($data as $item) {
            $anggota = Anggota::where('nik', $item['nik'])->first();

            if (! $anggota) {
                continue;
            }

            $pinjaman = Pinjaman::firstOrCreate(
                [
                    'anggota_id' => $anggota->id,
                    'jumlah_pengajuan' => $item['jumlah_pengajuan'],
                ],
                [
                    'jumlah_disetujui' => $item['jumlah_disetujui'],
                    'bunga_persen' => $item['bunga_persen'],
                    'tenor_bulan' => $item['tenor_bulan'],
                    'status' => $item['status'],
                    'approved_by' => in_array($item['status'], ['disetujui', 'ditolak'], true) ? $adminId : null,
                ]
            );

            if ($pinjaman->wasRecentlyCreated) {
                $pinjaman->forceFill(['created_at' => $item['created_at']])->saveQuietly();
            }
        }
    }
}

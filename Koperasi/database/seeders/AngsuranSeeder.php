<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Angsuran;
use App\Models\Pinjaman;
use Illuminate\Database\Seeder;

class AngsuranSeeder extends Seeder
{
    /**
     * Seed data angsuran untuk pinjaman yang sudah disetujui.
     */
    public function run(): void
    {
        $data = [
            // Budi Santoso - pinjaman Rp 5.000.000, tenor 10 bulan, bunga 1,5%
            // Tagihan per bulan: Rp 575.000
            ['nik' => '3201010101010001', 'ke' => 1, 'jatuh_tempo' => '2025-09-05', 'tagihan' => 575000, 'bayar' => 575000, 'tanggal_bayar' => '2025-09-05', 'status' => 'lunas'],
            ['nik' => '3201010101010001', 'ke' => 2, 'jatuh_tempo' => '2025-10-05', 'tagihan' => 575000, 'bayar' => 575000, 'tanggal_bayar' => '2025-10-05', 'status' => 'lunas'],
            ['nik' => '3201010101010001', 'ke' => 3, 'jatuh_tempo' => '2025-11-05', 'tagihan' => 575000, 'bayar' => 575000, 'tanggal_bayar' => '2025-11-05', 'status' => 'lunas'],
            ['nik' => '3201010101010001', 'ke' => 4, 'jatuh_tempo' => '2025-12-05', 'tagihan' => 575000, 'bayar' => 300000, 'tanggal_bayar' => '2025-12-05', 'status' => 'sebagian'],
            ['nik' => '3201010101010001', 'ke' => 5, 'jatuh_tempo' => '2026-01-05', 'tagihan' => 575000, 'bayar' => 0, 'tanggal_bayar' => '2026-01-05', 'status' => 'tertunggak'],

            // Siti Aminah - pinjaman Rp 3.000.000, tenor 6 bulan, bunga 1,5%
            // Tagihan per bulan: Rp 545.000
            ['nik' => '3201010101010002', 'ke' => 1, 'jatuh_tempo' => '2025-10-12', 'tagihan' => 545000, 'bayar' => 545000, 'tanggal_bayar' => '2025-10-12', 'status' => 'lunas'],
            ['nik' => '3201010101010002', 'ke' => 2, 'jatuh_tempo' => '2025-11-12', 'tagihan' => 545000, 'bayar' => 545000, 'tanggal_bayar' => '2025-11-12', 'status' => 'lunas'],
            ['nik' => '3201010101010002', 'ke' => 3, 'jatuh_tempo' => '2025-12-12', 'tagihan' => 545000, 'bayar' => 545000, 'tanggal_bayar' => '2025-12-12', 'status' => 'lunas'],

            // Dewi Lestari - pinjaman Rp 4.000.000, tenor 12 bulan, bunga 1,5%
            // Tagihan per bulan: Rp 393.333,33
            ['nik' => '3201010101010004', 'ke' => 1, 'jatuh_tempo' => '2025-12-15', 'tagihan' => 393333.33, 'bayar' => 393333.33, 'tanggal_bayar' => '2025-12-15', 'status' => 'lunas'],
            ['nik' => '3201010101010004', 'ke' => 2, 'jatuh_tempo' => '2026-01-15', 'tagihan' => 393333.33, 'bayar' => 200000, 'tanggal_bayar' => '2026-01-15', 'status' => 'sebagian'],
        ];

        foreach ($data as $item) {
            $anggota = Anggota::where('nik', $item['nik'])->first();

            if (! $anggota) {
                continue;
            }

            $pinjaman = Pinjaman::where('anggota_id', $anggota->id)
                ->where('status', 'disetujui')
                ->first();

            if (! $pinjaman) {
                continue;
            }

            $angsuran = Angsuran::firstOrCreate(
                [
                    'pinjaman_id' => $pinjaman->id,
                    'angsuran_ke' => $item['ke'],
                ],
                [
                    'jatuh_tempo' => $item['jatuh_tempo'],
                    'jumlah_tagihan' => $item['tagihan'],
                    'jumlah_bayar' => $item['bayar'],
                    'tanggal_bayar' => $item['tanggal_bayar'],
                    'status' => $item['status'],
                ]
            );

            if ($angsuran->wasRecentlyCreated) {
                $angsuran->forceFill(['created_at' => $item['tanggal_bayar'].' 10:00:00'])->saveQuietly();
            }
        }
    }
}

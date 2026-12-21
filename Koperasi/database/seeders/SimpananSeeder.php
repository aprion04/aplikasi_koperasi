<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Simpanan;
use Illuminate\Database\Seeder;

class SimpananSeeder extends Seeder
{
    /**
     * Seed data simpanan untuk anggota contoh.
     */
    public function run(): void
    {
        $data = [
            [
                'nik' => '3201010101010001',
                'pokok' => ['tanggal' => '2025-01-15', 'jumlah' => 100000],
                'wajib' => ['tanggal' => '2025-02-01', 'jumlah' => 50000],
                'sukarela' => ['tanggal' => '2025-03-10', 'jumlah' => 150000],
            ],
            [
                'nik' => '3201010101010002',
                'pokok' => ['tanggal' => '2025-02-20', 'jumlah' => 100000],
                'wajib' => ['tanggal' => '2025-03-01', 'jumlah' => 50000],
                'sukarela' => ['tanggal' => '2025-04-15', 'jumlah' => 200000],
            ],
            [
                'nik' => '3201010101010003',
                'pokok' => ['tanggal' => '2025-03-10', 'jumlah' => 100000],
                'wajib' => ['tanggal' => '2025-04-01', 'jumlah' => 50000],
                'sukarela' => ['tanggal' => '2025-05-05', 'jumlah' => 100000],
            ],
            [
                'nik' => '3201010101010004',
                'pokok' => ['tanggal' => '2025-04-05', 'jumlah' => 100000],
                'wajib' => ['tanggal' => '2025-05-01', 'jumlah' => 50000],
                'sukarela' => ['tanggal' => '2025-06-12', 'jumlah' => 250000],
            ],
            [
                'nik' => '3201010101010005',
                'pokok' => ['tanggal' => '2025-05-12', 'jumlah' => 100000],
                'wajib' => ['tanggal' => '2025-06-01', 'jumlah' => 50000],
                'sukarela' => ['tanggal' => '2025-07-20', 'jumlah' => 75000],
            ],
        ];

        foreach ($data as $item) {
            $anggota = Anggota::where('nik', $item['nik'])->first();

            if (! $anggota) {
                continue;
            }

            foreach (['pokok', 'wajib', 'sukarela'] as $jenis) {
                Simpanan::firstOrCreate(
                    [
                        'anggota_id' => $anggota->id,
                        'tanggal_simpan' => $item[$jenis]['tanggal'],
                        'jenis_simpanan' => $jenis,
                    ],
                    [
                        'jumlah_simpanan' => $item[$jenis]['jumlah'],
                    ]
                );
            }
        }
    }
}

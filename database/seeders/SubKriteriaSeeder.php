<?php

namespace Database\Seeders;

use App\Models\Kriteria;
use App\Models\SubKriteria;
use Illuminate\Database\Seeder;

class SubKriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $c3 = Kriteria::where('kode', 'C3')->first();

        if (! $c3) {
            return;
        }

        $daftarSkala = [
            [
                'nilai'         => 1,
                'nama_kategori' => 'Sangat Kurang',
                'keterangan'    => 'tidak tersedia fasilitas dasar atau kondisi tidak layak pakai',
            ],
            [
                'nilai'         => 2,
                'nama_kategori' => 'Kurang',
                'keterangan'    => 'hanya tersedia 1–2 fasilitas dasar (parkir dan toilet terbatas)',
            ],
            [
                'nilai'         => 3,
                'nama_kategori' => 'Cukup',
                'keterangan'    => 'tersedia parkir, toilet, dan musala sederhana; kuliner/istirahat terbatas',
            ],
            [
                'nilai'         => 4,
                'nama_kategori' => 'Baik',
                'keterangan'    => 'tersedia parkir memadai, toilet bersih, musala, kuliner, dan area istirahat',
            ],
            [
                'nilai'         => 5,
                'nama_kategori' => 'Sangat Baik',
                'keterangan'    => 'fasilitas lengkap dan terpadu (parkir luas, toilet, musala, kuliner, rekreasi/penginapan)',
            ],
        ];

        foreach ($daftarSkala as $item) {
            SubKriteria::updateOrCreate(
                [
                    'kriteria_id' => $c3->id,
                    'nilai'       => $item['nilai'],
                ],
                [
                    'nama_kategori' => $item['nama_kategori'],
                    'keterangan'    => $item['keterangan'],
                ]
            );
        }
    }
}

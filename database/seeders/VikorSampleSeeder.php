<?php

namespace Database\Seeders;

use App\Models\Destinasi;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class VikorSampleSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Default
        User::updateOrCreate(
            ['email' => 'admin@vikor.test'],
            [
                'name' => 'Admin SPK Purwakarta',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Data Kriteria (Total Bobot = 100.00%)
        $kriteriasData = [
            ['kode' => 'C1', 'nama' => 'Harga Tiket Masuk (Rp)', 'tipe' => 'cost', 'bobot' => 25.00],
            ['kode' => 'C2', 'nama' => 'Jarak dari Pusat Kota (Km)', 'tipe' => 'cost', 'bobot' => 20.00],
            ['kode' => 'C3', 'nama' => 'Kelengkapan Fasilitas (1-10)', 'tipe' => 'benefit', 'bobot' => 20.00],
            ['kode' => 'C4', 'nama' => 'Rating Pengunjung (1-5)', 'tipe' => 'benefit', 'bobot' => 20.00],
            ['kode' => 'C5', 'nama' => 'Aksesibilitas Jalan (1-5)', 'tipe' => 'benefit', 'bobot' => 15.00],
        ];

        $kriterias = [];
        foreach ($kriteriasData as $item) {
            $kriterias[$item['kode']] = Kriteria::updateOrCreate(
                ['kode' => $item['kode']],
                $item
            );
        }

        // 3. Data Destinasi Wisata Purwakarta
        $destinasisData = [
            [
                'kode' => 'A1',
                'nama' => 'Gunung Parang',
                'kategori' => 'Alam',
                'lokasi' => 'Kec. Tegalwaru, Purwakarta',
                'keterangan' => 'Wisata tebing andesit dan jalur panjat tebing via ferrata.',
            ],
            [
                'kode' => 'A2',
                'nama' => 'Situ Wanayasa',
                'kategori' => 'Alam',
                'lokasi' => 'Kec. Wanayasa, Purwakarta',
                'keterangan' => 'Danau alam sejuk di kaki Gunung Burangrang.',
            ],
            [
                'kode' => 'A3',
                'nama' => 'Curug Cipurut',
                'kategori' => 'Alam',
                'lokasi' => 'Kec. Wanayasa, Purwakarta',
                'keterangan' => 'Air terjun alami di kawasan cagar alam Gunung Burangrang.',
            ],
            [
                'kode' => 'A4',
                'nama' => 'Taman Air Mancur Sri Baduga',
                'kategori' => 'Hiburan',
                'lokasi' => 'Situ Buleud, Kec. Purwakarta',
                'keterangan' => 'Ikon wisata air mancur menari di pusat kota Purwakarta.',
            ],
            [
                'kode' => 'A5',
                'nama' => 'Cikao Park',
                'kategori' => 'Hiburan',
                'lokasi' => 'Kec. Jatiluhur, Purwakarta',
                'keterangan' => 'Taman rekreasi keluarga, waterpark, dan taman satwa.',
            ],
            [
                'kode' => 'A6',
                'nama' => 'Bale Panyawangan Diorama',
                'kategori' => 'Budaya & Edukasi',
                'lokasi' => 'Jl. KK Singawinata, Kec. Purwakarta',
                'keterangan' => 'Museum digital sejarah dan budaya Sunda Purwakarta.',
            ],
        ];

        $destinasis = [];
        foreach ($destinasisData as $item) {
            $destinasis[$item['kode']] = Destinasi::updateOrCreate(
                ['kode' => $item['kode']],
                $item
            );
        }

        // 4. Matriks Penilaian (Campuran angka bulat & desimal)
        $matriks = [
            'A1' => ['C1' => 20000, 'C2' => 24.5, 'C3' => 7, 'C4' => 4.6, 'C5' => 3],
            'A2' => ['C1' => 10000, 'C2' => 23.2, 'C3' => 8, 'C4' => 4.5, 'C5' => 4],
            'A3' => ['C1' => 10000, 'C2' => 27.8, 'C3' => 6, 'C4' => 4.4, 'C5' => 3],
            'A4' => ['C1' => 0,     'C2' => 0.5,  'C3' => 9, 'C4' => 4.8, 'C5' => 5],
            'A5' => ['C1' => 30000, 'C2' => 8.4,  'C3' => 9, 'C4' => 4.5, 'C5' => 5],
            'A6' => ['C1' => 5000,  'C2' => 0.8,  'C3' => 8, 'C4' => 4.7, 'C5' => 5],
        ];

        foreach ($matriks as $kodeDestinasi => $nilaiPerKriteria) {
            foreach ($nilaiPerKriteria as $kodeKriteria => $nilai) {
                Penilaian::updateOrCreate(
                    [
                        'destinasi_id' => $destinasis[$kodeDestinasi]->id,
                        'kriteria_id'  => $kriterias[$kodeKriteria]->id,
                    ],
                    ['nilai' => $nilai]
                );
            }
        }
    }
}

<?php

namespace App\Services;

use App\Models\Destinasi;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Support\Collection;

class VikorService
{
    /**
     * Cek kesiapan data sebelum perhitungan (bisa dipakai di Dashboard & Halaman Hitung VIKOR).
     */
    public function cekKesiapan(?string $kategori = null): array
    {
        $destinasis = $this->ambilDestinasi($kategori);
        $kriterias  = Kriteria::orderBy('kode')->get();
        $totalBobot = round((float) $kriterias->sum('bobot'), 2);

        $errors = [];

        if ($kriterias->isEmpty()) {
            $errors[] = 'Belum ada data kriteria. Tambahkan minimal 1 kriteria terlebih dahulu.';
        }

        // [DIUBAH] Validasi total bobot desimal tepat 1.00 (bukan 100%)
        if ($kriterias->isNotEmpty() && abs($totalBobot - 1.0) > 0.001) {
            $selisih       = round(1.0 - $totalBobot, 2);
            $totalFormat   = number_format($totalBobot, 2);
            $selisihFormat = number_format(abs($selisih), 2);
            $status        = $selisih > 0
                ? "kurang {$selisihFormat}"
                : "kelebihan {$selisihFormat}";

            $errors[] = "Total bobot kriteria saat ini {$totalFormat} ({$status}). Total bobot (W) harus tepat 1.00.";
        }

        if ($destinasis->count() < 2) {
            $labelKategori = $kategori ? "pada kategori {$kategori}" : '';
            $errors[] = "Minimal dibutuhkan 2 destinasi {$labelKategori} untuk menjalankan perhitungan VIKOR.";
        }

        // Cek kelengkapan sel Matriks Penilaian
        $destinasiBelumLengkap = [];
        if ($destinasis->isNotEmpty() && $kriterias->isNotEmpty()) {
            $jumlahKriteria = $kriterias->count();
            $kriteriaIds    = $kriterias->pluck('id');

            $hitungPerDestinasi = Penilaian::whereIn('destinasi_id', $destinasis->pluck('id'))
                ->whereIn('kriteria_id', $kriteriaIds)
                ->selectRaw('destinasi_id, COUNT(*) as total')
                ->groupBy('destinasi_id')
                ->pluck('total', 'destinasi_id');

            foreach ($destinasis as $destinasi) {
                $terisi = (int) ($hitungPerDestinasi[$destinasi->id] ?? 0);
                if ($terisi < $jumlahKriteria) {
                    $destinasiBelumLengkap[] = "{$destinasi->kode} - {$destinasi->nama}";
                }
            }

            if (! empty($destinasiBelumLengkap)) {
                $jumlah = count($destinasiBelumLengkap);
                $errors[] = "Ada {$jumlah} destinasi yang nilainya belum lengkap di Matriks Penilaian: "
                    . implode(', ', $destinasiBelumLengkap) . '.';
            }
        }

        return [
            'siap'                    => empty($errors),
            'errors'                  => $errors,
            'total_destinasi'         => $destinasis->count(),
            'total_kriteria'          => $kriterias->count(),
            'total_bobot'             => $totalBobot,
            'destinasi_belum_lengkap' => $destinasiBelumLengkap,
        ];
    }

    /**
     * Jalankan perhitungan SPK VIKOR lengkap langkah demi langkah.
     */
    public function hitung(float $v = 0.5, ?string $kategori = null): array
    {
        // Pastikan nilai v selalu berada di rentang 0 sampai 1
        $v = max(0.0, min(1.0, $v));

        $kesiapan = $this->cekKesiapan($kategori);
        if (! $kesiapan['siap']) {
            return [
                'status'   => false,
                'kesiapan' => $kesiapan,
                'errors'   => $kesiapan['errors'],
            ];
        }

        $destinasis = $this->ambilDestinasi($kategori);
        $kriterias  = Kriteria::orderBy('kode')->get();

        // Ambil semua penilaian dalam satu query (anti N+1)
        $penilaians = Penilaian::whereIn('destinasi_id', $destinasis->pluck('id'))
            ->whereIn('kriteria_id', $kriterias->pluck('id'))
            ->get()
            ->groupBy('destinasi_id')
            ->map(fn (Collection $rows) => $rows->keyBy('kriteria_id'));

        // -----------------------------------------------------------------
        // LANGKAH 1: Matriks Keputusan (X)
        // -----------------------------------------------------------------
        $matriksKeputusan = [];
        foreach ($destinasis as $destinasi) {
            foreach ($kriterias as $kriteria) {
                $nilai = (float) $penilaians[$destinasi->id][$kriteria->id]->nilai;
                $matriksKeputusan[$destinasi->id][$kriteria->id] = $nilai;
            }
        }

        // -----------------------------------------------------------------
        // LANGKAH 2: Nilai Ideal Positif (f*) & Ideal Negatif (f-)
        // -----------------------------------------------------------------
        $nilaiIdeal = [];
        foreach ($kriterias as $kriteria) {
            $kolomNilai = array_column($matriksKeputusan, $kriteria->id);
            $maks = max($kolomNilai);
            $min  = min($kolomNilai);

            if ($kriteria->tipe === 'benefit') {
                $fPlus  = $maks; // Semakin besar semakin baik
                $fMinus = $min;
            } else {
                $fPlus  = $min;  // Cost: semakin kecil semakin baik
                $fMinus = $maks;
            }

            $nilaiIdeal[$kriteria->id] = [
                'f_plus'  => $fPlus,
                'f_minus' => $fMinus,
                'selisih' => $fPlus - $fMinus,
            ];
        }

        // -----------------------------------------------------------------
        // LANGKAH 3: Matriks Normalisasi & Normalisasi Terbobot (w_i * n_ij)
        // -----------------------------------------------------------------
        $matriksNormalisasi = [];
        $matriksTerbobot    = [];

        foreach ($destinasis as $destinasi) {
            foreach ($kriterias as $kriteria) {
                $x       = $matriksKeputusan[$destinasi->id][$kriteria->id];
                $fPlus   = $nilaiIdeal[$kriteria->id]['f_plus'];
                $selisih = $nilaiIdeal[$kriteria->id]['selisih'];

                // [DIUBAH] Langsung pakai nilai bobot desimal (tanpa / 100)
                $bobotW  = (float) $kriteria->bobot;

                // Pengaman pembagian nol jika seluruh nilai alternatif pada kriteria ini sama
                $normalisasi = (abs($selisih) < 1e-12) ? 0.0 : (($fPlus - $x) / $selisih);
                $terbobot    = $bobotW * $normalisasi;

                $matriksNormalisasi[$destinasi->id][$kriteria->id] = $normalisasi;
                $matriksTerbobot[$destinasi->id][$kriteria->id]    = $terbobot;
            }
        }

        // -----------------------------------------------------------------
        // LANGKAH 4: Nilai Utility (S) & Regret (R)
        // -----------------------------------------------------------------
        $nilaiSR = [];
        foreach ($destinasis as $destinasi) {
            $barisTerbobot = $matriksTerbobot[$destinasi->id];

            $nilaiSR[$destinasi->id] = [
                'S' => array_sum($barisTerbobot),
                'R' => max($barisTerbobot),
            ];
        }

        $semuaS = array_column($nilaiSR, 'S');
        $semuaR = array_column($nilaiSR, 'R');

        $sPlus  = min($semuaS); // S* (terbaik = terkecil)
        $sMinus = max($semuaS); // S- (terburuk = terbesar)
        $rPlus  = min($semuaR); // R* (terbaik = terkecil)
        $rMinus = max($semuaR); // R- (terburuk = terbesar)

        // -----------------------------------------------------------------
        // LANGKAH 5: Indeks VIKOR (Q) & Pemeringkatan
        // -----------------------------------------------------------------
        $hasil = [];
        foreach ($destinasis as $destinasi) {
            $s = $nilaiSR[$destinasi->id]['S'];
            $r = $nilaiSR[$destinasi->id]['R'];

            // Pengaman pembagian nol jika S- == S* atau R- == R*
            $bagianS = (abs($sMinus - $sPlus) < 1e-12) ? 0.0 : (($s - $sPlus) / ($sMinus - $sPlus));
            $bagianR = (abs($rMinus - $rPlus) < 1e-12) ? 0.0 : (($r - $rPlus) / ($rMinus - $rPlus));

            $q = ($v * $bagianS) + ((1.0 - $v) * $bagianR);

            $hasil[] = [
                'destinasi' => $destinasi,
                'S'         => $s,
                'R'         => $r,
                'Q'         => $q,
            ];
        }

        // Urutkan dari Q terkecil ke terbesar (jika seri, urutkan berdasarkan S, R, lalu kode)
        usort($hasil, function (array $a, array $b): int {
            return ($a['Q'] <=> $b['Q'])
                ?: ($a['S'] <=> $b['S'])
                ?: ($a['R'] <=> $b['R'])
                ?: strcmp($a['destinasi']->kode, $b['destinasi']->kode);
        });

        // Tambahkan nomor peringkat 1..m
        foreach ($hasil as $index => &$row) {
            $row['peringkat'] = $index + 1;
        }
        unset($row);

        // -----------------------------------------------------------------
        // LANGKAH 6: Uji Solusi Kompromi (C1 & C2) & Kesimpulan
        // -----------------------------------------------------------------
        $kompromi = $this->ujiSolusiKompromi($hasil, $sPlus, $rPlus, $kategori);

        return [
            'status'              => true,
            'kesiapan'            => $kesiapan,
            'parameter'           => [
                'v'        => $v,
                'kategori' => $kategori ?? 'Semua Kategori',
            ],
            'destinasis'          => $destinasis,
            'kriterias'           => $kriterias,
            'matriks_keputusan'   => $matriksKeputusan,
            'nilai_ideal'         => $nilaiIdeal,
            'matriks_normalisasi' => $matriksNormalisasi,
            'matriks_terbobot'    => $matriksTerbobot,
            'nilai_sr'            => $nilaiSR,
            'batas_sr'            => [
                'S_plus'  => $sPlus,
                'S_minus' => $sMinus,
                'R_plus'  => $rPlus,
                'R_minus' => $rMinus,
            ],
            'peringkat'           => $hasil,
            'kompromi'            => $kompromi,
        ];
    }

    /**
     * Uji 2 syarat solusi kompromi VIKOR (Opricovic & Tzeng):
     * - C1 (Acceptable Advantage): Q(A2) - Q(A1) >= DQ, dengan DQ = 1 / (m - 1)
     * - C2 (Acceptable Stability): A1 juga terbaik pada S (S*) atau R (R*)
     */
    private function ujiSolusiKompromi(array $hasil, float $sPlus, float $rPlus, ?string $kategori): array
    {
        $m       = count($hasil);
        $dq      = 1.0 / ($m - 1);
        $rank1   = $hasil[0];
        $rank2   = $hasil[1];
        $selisih = $rank2['Q'] - $rank1['Q'];

        // Toleransi 1e-12 untuk mencegah galat presisi floating-point
        $c1Terpenuhi = ($selisih + 1e-12) >= $dq;
        $terbaikDiS  = abs($rank1['S'] - $sPlus) < 1e-12;
        $terbaikDiR  = abs($rank1['R'] - $rPlus) < 1e-12;
        $c2Terpenuhi = $terbaikDiS || $terbaikDiR;

        $solusiTerpilih = [];
        $labelKategori  = $kategori ? "kategori {$kategori} " : '';

        if ($c1Terpenuhi && $c2Terpenuhi) {
            $solusiTerpilih = [$rank1];
            $statusSolusi   = 'Solusi Tunggal Optimal';
            $kesimpulan     = "Berdasarkan metode VIKOR untuk destinasi wisata {$labelKategori}Purwakarta, "
                . "{$rank1['destinasi']->nama} ({$rank1['destinasi']->kode}) merupakan rekomendasi terbaik tunggal "
                . 'dengan nilai indeks Q terkecil sebesar ' . number_format($rank1['Q'], 4)
                . ' karena memenuhi syarat Acceptable Advantage (C1) dan Acceptable Stability (C2).';
        } elseif ($c1Terpenuhi && ! $c2Terpenuhi) {
            $solusiTerpilih = [$rank1, $rank2];
            $statusSolusi   = 'Solusi Kompromi (2 Alternatif)';
            $kesimpulan     = "Syarat Acceptable Advantage (C1) terpenuhi, tetapi Acceptable Stability (C2) tidak terpenuhi. "
                . 'Sesuai aturan VIKOR, solusi kompromi terbaik terdiri dari 2 destinasi teratas, yaitu '
                . "{$rank1['destinasi']->nama} (Q = " . number_format($rank1['Q'], 4) . ') dan '
                . "{$rank2['destinasi']->nama} (Q = " . number_format($rank2['Q'], 4) . ').';
        } else {
            // C1 tidak terpenuhi: kumpulkan seluruh alternatif yang memenuhi Q(Am) - Q(A1) < DQ
            foreach ($hasil as $item) {
                if (($item['Q'] - $rank1['Q']) < ($dq - 1e-12)) {
                    $solusiTerpilih[] = $item;
                }
            }

            // Pastikan minimal memuat peringkat 1 dan 2
            if (count($solusiTerpilih) < 2) {
                $solusiTerpilih = [$rank1, $rank2];
            }

            $daftarNama   = collect($solusiTerpilih)
                ->map(fn ($item) => "{$item['destinasi']->nama} (Q = " . number_format($item['Q'], 4) . ')')
                ->implode(', ');
            $statusSolusi = 'Solusi Kompromi (' . count($solusiTerpilih) . ' Alternatif)';
            $kesimpulan   = "Syarat Acceptable Advantage (C1) tidak terpenuhi karena selisih Q(A2) - Q(A1) = "
                . number_format($selisih, 4) . ' lebih kecil dari DQ = ' . number_format($dq, 4) . '. '
                . 'Sesuai aturan VIKOR, seluruh destinasi berikut direkomendasikan sebagai himpunan solusi kompromi terbaik: '
                . "{$daftarNama}.";
        }

        return [
            'jumlah_alternatif' => $m,
            'DQ'                => $dq,
            'selisih_q2_q1'     => $selisih,
            'c1_terpenuhi'      => $c1Terpenuhi,
            'c2_terpenuhi'      => $c2Terpenuhi,
            'terbaik_di_S'      => $terbaikDiS,
            'terbaik_di_R'      => $terbaikDiR,
            'status_solusi'     => $statusSolusi,
            'solusi_terpilih'   => $solusiTerpilih,
            'kesimpulan'        => $kesimpulan,
        ];
    }

    /**
     * Ambil daftar destinasi (semua atau per kategori tertentu).
     */
    private function ambilDestinasi(?string $kategori = null): Collection
    {
        return Destinasi::when(
            filled($kategori) && $kategori !== 'semua',
            fn ($query) => $query->where('kategori', $kategori)
        )->orderBy('kode')->get();
    }
}

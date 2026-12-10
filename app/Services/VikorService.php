<?php

namespace App\Services;

use App\Models\Destinasi;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Support\Collection;

class VikorService
{
    /**
     * Ambil daftar destinasi terurut berdasarkan id (A1, A2, ..., An).
     */
    private function ambilDestinasi(?string $kategori = null): Collection
    {
        return Destinasi::query()
            ->when(filled($kategori), fn ($q) => $q->where('kategori', $kategori))
            ->orderBy('id')
            ->get();
    }

    /**
     * Cek kesiapan data sebelum menjalankan perhitungan VIKOR.
     */
    public function cekKesiapan(?string $kategori = null): array
    {
        $destinasis = $this->ambilDestinasi($kategori);
        $kriterias  = Kriteria::orderBy('id')->get();
        $errors     = [];

        if ($destinasis->count() < 2) {
            $errors[] = filled($kategori)
                ? "Kategori \"{$kategori}\" hanya memiliki {$destinasis->count()} destinasi. Diperlukan minimal 2 destinasi untuk perbandingan VIKOR."
                : 'Diperlukan minimal 2 data destinasi wisata untuk perhitungan VIKOR.';
        }

        if ($kriterias->isEmpty()) {
            $errors[] = 'Belum ada data kriteria penilaian.';
        }

        $totalBobot = round((float) $kriterias->sum('bobot'), 4);
        if ($kriterias->isNotEmpty() && abs($totalBobot - 1.0) > 0.001) {
            $errors[] = 'Total bobot kriteria saat ini ' . number_format($totalBobot, 2) . ' (harus tepat 1.00).';
        }

        $totalSel  = $destinasis->count() * $kriterias->count();
        $selTerisi = 0;

        if ($totalSel > 0) {
            $selTerisi = Penilaian::query()
                ->whereIn('destinasi_id', $destinasis->pluck('id'))
                ->whereIn('kriteria_id', $kriterias->pluck('id'))
                ->whereNotNull('nilai')
                ->count();

            if ($selTerisi < $totalSel) {
                $selKosong = $totalSel - $selTerisi;
                $errors[]  = "Matriks penilaian belum lengkap. Masih terdapat {$selKosong} sel yang kosong.";
            }
        }

        return [
            'siap'        => empty($errors),
            'errors'      => $errors,
            'total_bobot' => $totalBobot,
            'total_sel'   => $totalSel,
            'sel_terisi'  => $selTerisi,
        ];
    }

    /**
     * Jalankan seluruh tahapan algoritma VIKOR (Langkah 1 - 5 + Uji Kompromi C1 & C2).
     */
    public function hitung(float $v = 0.5, ?string $kategori = null): array
    {
        $v        = max(0.0, min(1.0, $v));
        $kesiapan = $this->cekKesiapan($kategori);

        if (! $kesiapan['siap']) {
            return [
                'status'    => false,
                'errors'    => $kesiapan['errors'],
                'parameter' => [
                    'v'        => $v,
                    'kategori' => filled($kategori) ? $kategori : 'Semua Kategori',
                ],
            ];
        }

        $destinasis = $this->ambilDestinasi($kategori);
        $kriterias  = Kriteria::orderBy('id')->get();

        // Ambil matriks keputusan X (x_ij)
        $penilaians = Penilaian::query()
            ->whereIn('destinasi_id', $destinasis->pluck('id'))
            ->whereIn('kriteria_id', $kriterias->pluck('id'))
            ->get();

        $matriksKeputusan = [];
        foreach ($penilaians as $p) {
            $matriksKeputusan[$p->destinasi_id][$p->kriteria_id] = (float) $p->nilai;
        }

        // =====================================================================
        // TAHAP 1: Tentukan nilai terbaik (x_j+) & terburuk (x_j-), lalu
        //          Normalisasi matriks keputusan: r_ij = (x_j+ - x_ij) / (x_j+ - x_j-)
        // =====================================================================
        $nilaiIdeal = [];
        foreach ($kriterias as $kriteria) {
            $nilaiKolom = [];
            foreach ($destinasis as $destinasi) {
                $nilaiKolom[] = $matriksKeputusan[$destinasi->id][$kriteria->id] ?? 0.0;
            }

            if ($kriteria->tipe === 'benefit') {
                $xPlus  = max($nilaiKolom); // terbaik
                $xMinus = min($nilaiKolom); // terburuk
            } else {
                $xPlus  = min($nilaiKolom); // terbaik (cost: makin kecil makin baik)
                $xMinus = max($nilaiKolom); // terburuk
            }

            $nilaiIdeal[$kriteria->id] = [
                'x_plus'  => $xPlus,
                'x_minus' => $xMinus,
                // Alias untuk kompatibilitas view lama
                'f_plus'  => $xPlus,
                'f_minus' => $xMinus,
            ];
        }

        $matriksNormalisasi = [];
        foreach ($destinasis as $destinasi) {
            foreach ($kriterias as $kriteria) {
                $x       = $matriksKeputusan[$destinasi->id][$kriteria->id] ?? 0.0;
                $xPlus   = $nilaiIdeal[$kriteria->id]['x_plus'];
                $xMinus  = $nilaiIdeal[$kriteria->id]['x_minus'];
                $pembagi = $xPlus - $xMinus;

                $matriksNormalisasi[$destinasi->id][$kriteria->id] = abs($pembagi) < 1e-12
                    ? 0.0
                    : ($xPlus - $x) / $pembagi;
            }
        }

        // =====================================================================
        // TAHAP 2: Perbaikan/normalisasi bobot (Sigma w = 1), kalikan w_j * r_ij,
        //          lalu hitung Nilai Utilitas (S_i) dan Nilai Regret (R_i)
        // =====================================================================
        $totalBobotRaw    = (float) $kriterias->sum('bobot');
        $bobotNormalisasi = [];
        foreach ($kriterias as $kriteria) {
            $bobotNormalisasi[$kriteria->id] = $totalBobotRaw > 0
                ? ((float) $kriteria->bobot / $totalBobotRaw)
                : 0.0;
        }

        $matriksTerbobot = [];
        $nilaiSR         = [];

        foreach ($destinasis as $destinasi) {
            $jumlahS = 0.0;
            $maksR   = 0.0;

            foreach ($kriterias as $kriteria) {
                $r = $matriksNormalisasi[$destinasi->id][$kriteria->id];
                $w = $bobotNormalisasi[$kriteria->id];
                $terbobot = $w * $r;

                $matriksTerbobot[$destinasi->id][$kriteria->id] = $terbobot;
                $jumlahS += $terbobot;

                if ($terbobot > $maksR) {
                    $maksR = $terbobot;
                }
            }

            $nilaiSR[$destinasi->id] = [
                'S' => $jumlahS,
                'R' => $maksR,
            ];
        }

        // Cari nilai minimum & maksimum dari S dan R
        $semuaS = array_column($nilaiSR, 'S');
        $semuaR = array_column($nilaiSR, 'R');

        $sMin = min($semuaS); // S- pada notasi materi (nilai terbaik/minimum)
        $sMax = max($semuaS); // S+ pada notasi materi (nilai maksimum)
        $rMin = min($semuaR); // R- pada notasi materi (nilai terbaik/minimum)
        $rMax = max($semuaR); // R+ pada notasi materi (nilai maksimum)

        $batasSR = [
            'S_min'   => $sMin,
            'S_max'   => $sMax,
            'R_min'   => $rMin,
            'R_max'   => $rMax,
            // Alias kompatibilitas (S* = min, S- = max pada literatur Opricovic)
            'S_plus'  => $sMin,
            'S_minus' => $sMax,
            'R_plus'  => $rMin,
            'R_minus' => $rMax,
        ];

        // =====================================================================
        // TAHAP 3: Menentukan Nilai Indeks VIKOR (Q_i)
        //          Q_i = [(S_i - S_min)/(S_max - S_min)] * v
        //              + [(R_i - R_min)/(R_max - R_min)] * (1 - v)
        // =====================================================================
        $hasilSementara = [];
        $rentangS       = $sMax - $sMin;
        $rentangR       = $rMax - $rMin;

        foreach ($destinasis as $destinasi) {
            $s = $nilaiSR[$destinasi->id]['S'];
            $r = $nilaiSR[$destinasi->id]['R'];

            $komponenS = abs($rentangS) < 1e-12 ? 0.0 : (($s - $sMin) / $rentangS);
            $komponenR = abs($rentangR) < 1e-12 ? 0.0 : (($r - $rMin) / $rentangR);
            $q         = ($komponenS * $v) + ($komponenR * (1.0 - $v));

            $hasilSementara[] = [
                'destinasi'  => $destinasi,
                'S'          => $s,
                'R'          => $r,
                'komponen_S' => $komponenS,
                'komponen_R' => $komponenR,
                'Q'          => $q,
            ];
        }

        // =====================================================================
        // TAHAP 4: Pengurutan peringkat berdasarkan S, R, dan Q (nilai terkecil = #1)
        // =====================================================================
        $urutS = collect($hasilSementara)->sortBy('S')->values();
        $rankSMap = [];
        foreach ($urutS as $idx => $item) {
            $rankSMap[$item['destinasi']->id] = $idx + 1;
        }

        $urutR = collect($hasilSementara)->sortBy('R')->values();
        $rankRMap = [];
        foreach ($urutR as $idx => $item) {
            $rankRMap[$item['destinasi']->id] = $idx + 1;
        }

        // Urutkan utama berdasarkan Q terkecil (tie-breaker: S terkecil, lalu R terkecil)
        usort($hasilSementara, function ($a, $b) {
            if (abs($a['Q'] - $b['Q']) > 1e-12) {
                return $a['Q'] <=> $b['Q'];
            }
            if (abs($a['S'] - $b['S']) > 1e-12) {
                return $a['S'] <=> $b['S'];
            }
            return $a['R'] <=> $b['R'];
        });

        $peringkat = [];
        foreach ($hasilSementara as $index => $row) {
            $dId = $row['destinasi']->id;
            $peringkat[] = [
                'peringkat'   => $index + 1,
                'peringkat_S' => $rankSMap[$dId],
                'peringkat_R' => $rankRMap[$dId],
                'destinasi'   => $row['destinasi'],
                'S'           => $row['S'],
                'R'           => $row['R'],
                'komponen_S'  => $row['komponen_S'],
                'komponen_R'  => $row['komponen_R'],
                'Q'           => $row['Q'],
            ];
        }

        // =====================================================================
        // TAHAP 5: Solusi Alternatif Terbaik (Q Minimum) & Uji Kompromi C1, C2
        // =====================================================================
        $jumlahAlt = count($peringkat);
        $terbaik   = $peringkat[0];
        $kedua     = $peringkat[1] ?? null;

        $dq          = $jumlahAlt > 1 ? (1.0 / ($jumlahAlt - 1)) : 0.0;
        $selisihQ    = $kedua ? ($kedua['Q'] - $terbaik['Q']) : 0.0;
        $c1Terpenuhi = $jumlahAlt > 1 && ($selisihQ + 1e-9 >= $dq);

        $terbaikDiS  = abs($terbaik['S'] - $sMin) < 1e-9;
        $terbaikDiR  = abs($terbaik['R'] - $rMin) < 1e-9;
        $c2Terpenuhi = $terbaikDiS || $terbaikDiR;

        $solusiKompromi = [$terbaik['destinasi']];
        if ($c1Terpenuhi && $c2Terpenuhi) {
            $statusSolusi = 'Solusi Terbaik (Q Minimum)';
            $kesimpulan   = sprintf(
                '%s (%s) terpilih sebagai destinasi wisata terbaik (Peringkat #1) karena memiliki nilai indeks VIKOR (Q) minimum sebesar %.4f (S = %.4f, R = %.4f).',
                $terbaik['destinasi']->nama,
                $terbaik['destinasi']->kode,
                $terbaik['Q'],
                $terbaik['S'],
                $terbaik['R']
            );
        } elseif (! $c1Terpenuhi) {
            $statusSolusi = 'Himpunan Solusi Kompromi';
            for ($i = 1; $i < $jumlahAlt; $i++) {
                if (($peringkat[$i]['Q'] - $terbaik['Q']) < $dq) {
                    $solusiKompromi[] = $peringkat[$i]['destinasi'];
                }
            }
            $daftarNama = collect($solusiKompromi)->pluck('nama')->implode(', ');
            $kesimpulan = sprintf(
                '%s (%s) memiliki nilai Q minimum (%.4f), namun syarat C1 tidak terpenuhi (selisih %.4f < DQ %.4f). Maka himpunan solusi kompromi mencakup: %s.',
                $terbaik['destinasi']->nama,
                $terbaik['destinasi']->kode,
                $terbaik['Q'],
                $selisihQ,
                $dq,
                $daftarNama
            );
        } else {
            $statusSolusi = 'Himpunan Solusi Kompromi (A1 & A2)';
            if ($kedua) {
                $solusiKompromi[] = $kedua['destinasi'];
            }
            $kesimpulan = sprintf(
                '%s (%s) unggul di nilai Q (%.4f), namun syarat stabilitas C2 tidak terpenuhi sehingga alternatif #1 (%s) dan #2 (%s) sama-sama direkomendasikan sebagai solusi kompromi.',
                $terbaik['destinasi']->nama,
                $terbaik['destinasi']->kode,
                $terbaik['Q'],
                $terbaik['destinasi']->nama,
                $kedua ? $kedua['destinasi']->nama : '-'
            );
        }

        return [
            'status'              => true,
            'parameter'           => [
                'v'        => $v,
                'kategori' => filled($kategori) ? $kategori : 'Semua Kategori',
            ],
            'destinasis'          => $destinasis,
            'kriterias'           => $kriterias,
            'bobot_normalisasi'   => $bobotNormalisasi,
            'matriks_keputusan'   => $matriksKeputusan,
            'nilai_ideal'         => $nilaiIdeal,
            'matriks_normalisasi' => $matriksNormalisasi,
            'matriks_terbobot'    => $matriksTerbobot,
            'nilai_sr'            => $nilaiSR,
            'batas_sr'            => $batasSR,
            'peringkat'           => $peringkat,
            'kompromi'            => [
                'jumlah_alternatif' => $jumlahAlt,
                'DQ'                => $dq,
                'selisih_q2_q1'     => $selisihQ,
                'c1_terpenuhi'      => $c1Terpenuhi,
                'c2_terpenuhi'      => $c2Terpenuhi,
                'terbaik_di_S'      => $terbaikDiS,
                'terbaik_di_R'      => $terbaikDiR,
                'status_solusi'     => $statusSolusi,
                'solusi_kompromi'   => $solusiKompromi,
                'kesimpulan'        => $kesimpulan,
            ],
        ];
    }
}

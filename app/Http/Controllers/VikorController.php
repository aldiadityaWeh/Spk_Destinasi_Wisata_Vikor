<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Services\VikorService;
use Illuminate\Http\Request;

class VikorController extends Controller
{
    public function index(Request $request, VikorService $vikorService)
    {
        [$v, $kategori] = $this->parseParameter($request);

        // Jika klik tombol "Tutup Langkah"
        if ($request->boolean('reset')) {
            session()->forget('vikor_diproses');

            return redirect()->route('vikor.index');
        }

        $kategoriList = Destinasi::KATEGORI_LIST;
        $hasil        = $vikorService->hitung($v, $kategori);

        if (! $hasil['status']) {
            session()->forget('vikor_diproses');
            $sudahDiproses = false;
        } else {
            if ($request->boolean('proses')) {
                session(['vikor_diproses' => true]);

                return redirect()->route('vikor.index', array_filter([
                    'v'        => $request->query('v'),
                    'kategori' => $kategori,
                ]));
            }
            $sudahDiproses = (bool) session('vikor_diproses', false);
        }

        return view('vikor.index', compact('hasil', 'v', 'kategori', 'kategoriList', 'sudahDiproses'));
    }

    public function hasil(Request $request, VikorService $vikorService)
    {
        [$v, $kategori] = $this->parseParameter($request);
        $hasil          = $vikorService->hitung($v, $kategori);
        $sudahDiproses  = $hasil['status'] && (bool) session('vikor_diproses', false);

        return view('vikor.hasil', compact('hasil', 'v', 'kategori', 'sudahDiproses'));
    }

    public function cetak(Request $request, VikorService $vikorService)
    {
        if (! session('vikor_diproses', false)) {
            return redirect()->route('vikor.hasil')
                ->with('error', 'Silakan jalankan Proses VIKOR terlebih dahulu sebelum mencetak laporan.');
        }

        [$v, $kategori] = $this->parseParameter($request);
        $hasil          = $vikorService->hitung($v, $kategori);

        if (! $hasil['status']) {
            return redirect()->route('vikor.hasil', ['v' => $v, 'kategori' => $kategori])
                ->with('error', 'Data belum siap untuk dicetak.');
        }

        return view('vikor.cetak', compact('hasil', 'v', 'kategori'));
    }

    public function exportCsv(Request $request, VikorService $vikorService)
    {
        if (! session('vikor_diproses', false)) {
            return redirect()->route('vikor.hasil')
                ->with('error', 'Silakan jalankan Proses VIKOR terlebih dahulu sebelum mengexport data.');
        }

        [$v, $kategori] = $this->parseParameter($request);
        $hasil          = $vikorService->hitung($v, $kategori);

        if (! $hasil['status']) {
            return redirect()->route('vikor.hasil', ['v' => $v, 'kategori' => $kategori])
                ->with('error', 'Data belum siap untuk diexport.');
        }

        $labelKategori = $kategori ? str_replace(' ', '_', strtolower($kategori)) : 'semua_kategori';
        $filename      = "hasil_spk_vikor_{$labelKategori}_" . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($hasil) {
            $handle  = fopen('php://output', 'w');
            $format4 = fn (float $angka): string => number_format(abs($angka) < 1e-12 ? 0.0 : $angka, 4, '.', '');

            // BOM UTF-8 agar file terbuka rapi di Microsoft Excel
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, ['HASIL PERHITUNGAN SPK VIKOR - DESTINASI WISATA PURWAKARTA']);
            fputcsv($handle, ['Kategori', $hasil['parameter']['kategori']]);
            fputcsv($handle, ['Bobot Strategi (v)', $hasil['parameter']['v']]);
            fputcsv($handle, []);

            fputcsv($handle, ['Peringkat', 'Kode', 'Nama Destinasi', 'Kategori', 'Lokasi', 'Nilai S', 'Nilai R', 'Indeks VIKOR (Q)']);
            foreach ($hasil['peringkat'] as $row) {
                fputcsv($handle, [
                    $row['peringkat'],
                    $row['destinasi']->kode,
                    $row['destinasi']->nama,
                    $row['destinasi']->kategori,
                    $row['destinasi']->lokasi ?? '-',
                    $format4((float) $row['S']),
                    $format4((float) $row['R']),
                    $format4((float) $row['Q']),
                ]);
            }

            fputcsv($handle, []);
            fputcsv($handle, ['Status Solusi', $hasil['kompromi']['status_solusi']]);
            fputcsv($handle, ['Kesimpulan', $hasil['kompromi']['kesimpulan']]);

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function parseParameter(Request $request): array
    {
        $rawV = str_replace(',', '.', (string) $request->query('v', '0.5'));
        $v    = is_numeric($rawV) ? max(0.0, min(1.0, (float) $rawV)) : 0.5;

        $kategori = $request->query('kategori');
        if (! in_array($kategori, Destinasi::KATEGORI_LIST, true)) {
            $kategori = null;
        }

        return [$v, $kategori];
    }
}

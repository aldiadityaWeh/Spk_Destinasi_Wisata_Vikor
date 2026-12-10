<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\Kriteria;
use App\Services\VikorService;

class DashboardController extends Controller
{
    public function index(VikorService $vikorService)
    {
        $totalDestinasi = Destinasi::count();
        $totalKriteria  = Kriteria::count();
        $jumlahBenefit  = Kriteria::where('tipe', 'benefit')->count();
        $jumlahCost     = Kriteria::where('tipe', 'cost')->count();

        $distribusiKategori = Destinasi::selectRaw('kategori, COUNT(*) as total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori');

        $kesiapan = $vikorService->cekKesiapan();
        $hasilVikor = $kesiapan['siap'] ? $vikorService->hitung(0.5) : null;

        $peringkat    = $hasilVikor['peringkat'] ?? [];
        $top5         = array_slice($peringkat, 0, 5);
        $rekomendasi1 = $peringkat[0] ?? null;

        // Data untuk grafik batang Chart.js (Nilai Q)
        $chartLabels = collect($peringkat)->map(fn ($r) => $r['destinasi']->kode . ' - ' . $r['destinasi']->nama)->values();
        $chartValues = collect($peringkat)->map(fn ($r) => round($r['Q'], 4))->values();

        return view('dashboard.index', compact(
            'totalDestinasi',
            'totalKriteria',
            'jumlahBenefit',
            'jumlahCost',
            'distribusiKategori',
            'kesiapan',
            'hasilVikor',
            'top5',
            'rekomendasi1',
            'chartLabels',
            'chartValues'
        ));
    }
}

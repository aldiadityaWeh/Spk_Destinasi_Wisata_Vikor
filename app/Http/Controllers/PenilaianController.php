<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenilaianController extends Controller
{
    public function index()
    {
        $destinasis = Destinasi::orderBy('kode')->get();
        $kriterias  = Kriteria::with('subKriterias')->orderBy('kode')->get(); // <-- Ganti baris ini

        $matriks = [];
        foreach (Penilaian::all() as $item) {
            $matriks[$item->destinasi_id][$item->kriteria_id] = $item->nilai_bersih;
        }

        return view('penilaian.index', compact('destinasis', 'kriterias', 'matriks'));
    }

    public function store(Request $request)
    {
        $rawNilai = $request->input('nilai', []);

        // Normalisasi tanda koma menjadi titik pada seluruh sel matriks
        $normalized = [];
        foreach ($rawNilai as $destinasiId => $kriteriaRows) {
            foreach ($kriteriaRows as $kriteriaId => $val) {
                $trimmed = is_string($val) ? trim($val) : $val;
                $normalized[$destinasiId][$kriteriaId] = ($trimmed === '' || $trimmed === null)
                    ? null
                    : str_replace(',', '.', (string) $trimmed);
            }
        }

        $request->merge(['nilai' => $normalized]);

        $validated = $request->validate([
            'nilai'     => ['required', 'array'],
            'nilai.*.*' => ['nullable', 'numeric', 'min:0'],
        ], [
            'nilai.*.*.numeric' => 'Semua nilai penilaian harus berupa angka bulat atau desimal.',
            'nilai.*.*.min'     => 'Nilai penilaian tidak boleh bernilai negatif.',
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated['nilai'] as $destinasiId => $kriteriaRows) {
                foreach ($kriteriaRows as $kriteriaId => $nilai) {
                    if ($nilai === null || $nilai === '') {
                        Penilaian::where('destinasi_id', $destinasiId)
                            ->where('kriteria_id', $kriteriaId)
                            ->delete();
                        continue;
                    }

                    Penilaian::updateOrCreate(
                        [
                            'destinasi_id' => $destinasiId,
                            'kriteria_id'  => $kriteriaId,
                        ],
                        ['nilai' => (float) $nilai]
                    );
                }
            }
        });

        session()->forget('vikor_diproses');

        return redirect()->route('penilaian.index')
            ->with('success', 'Matriks penilaian berhasil disimpan.');
    }
}

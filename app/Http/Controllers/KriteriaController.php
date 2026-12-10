<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KriteriaController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $kriterias = Kriteria::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%")
                        ->orWhere('tipe', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->get();

        // Ambil seluruh bobot kriteria (C1..Cn) agar total & vektor W tetap akurat saat mencari
        $semuaBobot  = Kriteria::orderBy('id')->pluck('bobot');
        $totalBobot  = round((float) $semuaBobot->sum(), 2);
        $sisaBobot   = round(1.0 - $totalBobot, 2);
        $daftarBobot = $semuaBobot
            ->map(fn ($b) => number_format((float) $b, 2, '.', ''))
            ->implode(', ');

        return view('kriteria.index', compact('kriterias', 'totalBobot', 'sisaBobot', 'search', 'daftarBobot'));
    }

    public function create()
    {
        $totalBobot     = round((float) Kriteria::sum('bobot'), 2);
        $sisaBobot      = round(1.0 - $totalBobot, 2);
        $kodeBerikutnya = 'C' . (Kriteria::count() + 1);

        return view('kriteria.create', compact('totalBobot', 'sisaBobot', 'kodeBerikutnya'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'bobot' => str_replace(',', '.', (string) $request->input('bobot')),
        ]);

        $validated = $request->validate([
            'nama'  => ['required', 'string', 'max:100'],
            'tipe'  => ['required', 'in:benefit,cost'],
            'bobot' => ['required', 'numeric', 'min:0.01', 'max:1'],
        ]);

        DB::transaction(function () use ($validated) {
            // Pakai kode sementara pendek agar aman untuk batas varchar(10) & unique
            $kodeSementara = 'T' . (((int) Kriteria::max('id')) + 1);

            Kriteria::create([
                'kode'  => $kodeSementara,
                'nama'  => $validated['nama'],
                'tipe'  => $validated['tipe'],
                'bobot' => $validated['bobot'],
            ]);

            $this->urutkanUlangKode();
        });

        session()->forget('vikor_diproses');

        return redirect()
            ->route('kriteria.index')
            ->with('success', 'Kriteria baru berhasil ditambahkan dengan kode otomatis.');
    }

    public function edit(Kriteria $kriteria)
    {
        $totalBobot = round((float) Kriteria::sum('bobot'), 2);

        return view('kriteria.edit', compact('kriteria', 'totalBobot'));
    }

    public function update(Request $request, Kriteria $kriteria)
    {
        $request->merge([
            'bobot' => str_replace(',', '.', (string) $request->input('bobot')),
        ]);

        $validated = $request->validate([
            'nama'  => ['required', 'string', 'max:100'],
            'tipe'  => ['required', 'in:benefit,cost'],
            'bobot' => ['required', 'numeric', 'min:0.01', 'max:1'],
        ]);

        $kriteria->update($validated);
        session()->forget('vikor_diproses');

        return redirect()
            ->route('kriteria.index')
            ->with('success', "Kriteria {$kriteria->kode} berhasil diperbarui.");
    }

    public function destroy(Kriteria $kriteria)
    {
        DB::transaction(function () use ($kriteria) {
            $kriteria->delete();
            $this->urutkanUlangKode();
        });

        session()->forget('vikor_diproses');
        
        return redirect()
            ->route('kriteria.index')
            ->with('success', 'Kriteria berhasil dihapus dan urutan kode telah diperbarui otomatis.');
    }

    public function normalisasi()
    {
        $kriterias = Kriteria::orderBy('id')->get();

        if ($kriterias->isEmpty()) {
            return redirect()
                ->route('kriteria.index')
                ->with('error', 'Belum ada data kriteria untuk dinormalisasi.');
        }

        $totalBobot = (float) $kriterias->sum('bobot');

        if ($totalBobot <= 0) {
            return redirect()
                ->route('kriteria.index')
                ->with('error', 'Total bobot bernilai 0.00, tidak dapat dilakukan normalisasi.');
        }

        if (abs($totalBobot - 1.0) <= 0.001) {
            return redirect()
                ->route('kriteria.index')
                ->with('success', 'Total bobot sudah tepat 1.00.');
        }

        $items = [];
        $totalBase = 0;

        foreach ($kriterias as $kriteria) {
            $raw  = ((float) $kriteria->bobot / $totalBobot) * 100;
            $base = (int) floor($raw);

            $items[] = [
                'model'     => $kriteria,
                'base'      => $base,
                'remainder' => $raw - $base,
            ];

            $totalBase += $base;
        }

        $sisaPoin = 100 - $totalBase;
        usort($items, fn ($a, $b) => $b['remainder'] <=> $a['remainder']);

        for ($i = 0; $i < $sisaPoin; $i++) {
            $items[$i]['base'] += 1;
        }

        DB::transaction(function () use ($items) {
            foreach ($items as $item) {
                $item['model']->update([
                    'bobot' => round($item['base'] / 100, 2),
                ]);
            }
        });

        return redirect()
            ->route('kriteria.index')
            ->with('success', 'Bobot seluruh kriteria berhasil dinormalisasi secara proporsional menjadi tepat 1.00.');
    }

    /**
     * Susun ulang kode seluruh kriteria secara berurutan menjadi C1, C2, ..., Cn.
     */
    private function urutkanUlangKode(): void
    {
        $kriterias = Kriteria::orderBy('id')->get();

        // Tahap 1: ubah ke kode sementara (T1, T2, ...) agar tidak bentrok dengan UNIQUE index
        foreach ($kriterias as $kriteria) {
            $kriteria->update(['kode' => 'T' . $kriteria->id]);
        }

        // Tahap 2: susun ulang berurutan dari C1 sampai Cn
        foreach ($kriterias->values() as $index => $kriteria) {
            $kriteria->update(['kode' => 'C' . ($index + 1)]);
        }
    }
}

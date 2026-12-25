<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KriteriaController extends Controller
{
    /**
     * Daftar skala statis default (1-5) yang terkunci (key & nama kategori tidak berubah).
     */
    private const SKALA_DEFAULT = [
        1 => 'Sangat Kurang',
        2 => 'Kurang',
        3 => 'Cukup',
        4 => 'Baik',
        5 => 'Sangat Baik',
    ];

    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $kriterias = Kriteria::query()
            ->withCount('subKriterias')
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
            'nama'         => ['required', 'string', 'max:100'],
            'tipe'         => ['required', 'in:benefit,cost'],
            'bobot'        => ['required', 'numeric', 'min:0.01', 'max:1'],
            'pakai_skala'  => ['nullable', 'boolean'],
            'keterangan'   => ['nullable', 'array'],
            'keterangan.*' => ['nullable', 'string', 'max:255'],
        ]);

        $pakaiSkala = $request->boolean('pakai_skala');

        DB::transaction(function () use ($validated, $pakaiSkala) {
            $kodeSementara = 'T' . (((int) Kriteria::max('id')) + 1);

            $kriteria = Kriteria::create([
                'kode'  => $kodeSementara,
                'nama'  => $validated['nama'],
                'tipe'  => $validated['tipe'],
                'bobot' => $validated['bobot'],
            ]);

            $this->simpanSkalaDefault($kriteria, $pakaiSkala, $validated['keterangan'] ?? []);
            $this->urutkanUlangKode();
        });

        session()->forget('vikor_diproses');

        return redirect()
            ->route('kriteria.index')
            ->with('success', 'Kriteria baru berhasil ditambahkan dengan kode otomatis.');
    }

    public function edit(Kriteria $kriteria)
    {
        $kriteria->load('subKriterias');

        $totalBobot = round((float) Kriteria::sum('bobot'), 2);
        $pakaiSkala = $kriteria->subKriterias->isNotEmpty();

        // Ambil keterangan lama untuk masing-masing skor statis 1..5
        $keteranganLama = [];
        foreach ($kriteria->subKriterias as $sub) {
            $skor = (int) round((float) $sub->nilai);
            if ($skor >= 1 && $skor <= 5) {
                $keteranganLama[$skor] = $sub->keterangan;
            }
        }

        return view('kriteria.edit', compact('kriteria', 'totalBobot', 'pakaiSkala', 'keteranganLama'));
    }

    public function update(Request $request, Kriteria $kriteria)
    {
        $request->merge([
            'bobot' => str_replace(',', '.', (string) $request->input('bobot')),
        ]);

        $validated = $request->validate([
            'nama'         => ['required', 'string', 'max:100'],
            'tipe'         => ['required', 'in:benefit,cost'],
            'bobot'        => ['required', 'numeric', 'min:0.01', 'max:1'],
            'pakai_skala'  => ['nullable', 'boolean'],
            'keterangan'   => ['nullable', 'array'],
            'keterangan.*' => ['nullable', 'string', 'max:255'],
        ]);

        $pakaiSkala = $request->boolean('pakai_skala');

        DB::transaction(function () use ($kriteria, $validated, $pakaiSkala) {
            $kriteria->update([
                'nama'  => $validated['nama'],
                'tipe'  => $validated['tipe'],
                'bobot' => $validated['bobot'],
            ]);

            $this->simpanSkalaDefault($kriteria, $pakaiSkala, $validated['keterangan'] ?? []);
        });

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
     * Simpan skala statis 1-5 (label kategori terkunci, keterangan opsional bisa diisi/diubah).
     */
    private function simpanSkalaDefault(Kriteria $kriteria, bool $pakaiSkala, array $keteranganInput = []): void
    {
        if (! $pakaiSkala) {
            $kriteria->subKriterias()->delete();
            return;
        }

        // Pastikan hanya skor 1..5 yang ada
        $kriteria->subKriterias()
            ->whereNotIn('nilai', array_keys(self::SKALA_DEFAULT))
            ->delete();

        foreach (self::SKALA_DEFAULT as $nilai => $label) {
            $ket = trim((string) ($keteranganInput[$nilai] ?? ''));

            $kriteria->subKriterias()->updateOrCreate(
                ['nilai' => $nilai],
                [
                    'nama_kategori' => $label,
                    'keterangan'    => $ket !== '' ? $ket : null,
                ]
            );
        }
    }

    /**
     * Susun ulang kode seluruh kriteria secara berurutan menjadi C1, C2, ..., Cn.
     */
    private function urutkanUlangKode(): void
    {
        $kriterias = Kriteria::orderBy('id')->get();

        foreach ($kriterias as $kriteria) {
            $kriteria->update(['kode' => 'T' . $kriteria->id]);
        }

        foreach ($kriterias->values() as $index => $kriteria) {
            $kriteria->update(['kode' => 'C' . ($index + 1)]);
        }
    }
}

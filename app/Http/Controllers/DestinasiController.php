<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DestinasiController extends Controller
{
    private const KATEGORI_DEFAULT = [
        'Alam',
        'Air & Waduk',
        'Budaya & Sejarah',
        'Kuliner',
        'Religi',
        'Keluarga & Edukasi',
    ];

    public function index(Request $request)
    {
        $search   = trim((string) $request->query('search', ''));
        $kategori = trim((string) $request->query('kategori', ''));

        // Urutkan berdasarkan id agar A10 tidak melompat ke atas A2
        $destinasis = Destinasi::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%")
                        ->orWhere('lokasi', 'like', "%{$search}%");
                });
            })
            ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
            ->orderBy('id')
            ->get();

        $kategoriList = $this->daftarKategori();

        return view('destinasi.index', compact('destinasis', 'search', 'kategori', 'kategoriList'));
    }

    public function create()
    {
        $kategoriList   = $this->daftarKategori();
        $kodeBerikutnya = 'A' . (Destinasi::count() + 1);

        return view('destinasi.create', compact('kategoriList', 'kodeBerikutnya'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'       => ['required', 'string', 'max:150'],
            'kategori'   => ['required', 'string', 'max:100'],
            'lokasi'     => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated) {
            // Pakai kode sementara pendek agar aman untuk batas varchar(10) & unique
            $kodeSementara = 'T' . (((int) Destinasi::max('id')) + 1);

            Destinasi::create([
                'kode'       => $kodeSementara,
                'nama'       => $validated['nama'],
                'kategori'   => $validated['kategori'],
                'lokasi'     => $validated['lokasi'] ?? null,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            $this->urutkanUlangKode();
        });

        session()->forget('vikor_diproses');

        return redirect()
            ->route('destinasi.index')
            ->with('success', 'Destinasi baru berhasil ditambahkan dengan kode otomatis.');
    }

    public function edit(Destinasi $destinasi)
    {
        $kategoriList = $this->daftarKategori();

        return view('destinasi.edit', compact('destinasi', 'kategoriList'));
    }

    public function update(Request $request, Destinasi $destinasi)
    {
        $validated = $request->validate([
            'nama'       => ['required', 'string', 'max:150'],
            'kategori'   => ['required', 'string', 'max:100'],
            'lokasi'     => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $destinasi->update($validated);
        session()->forget('vikor_diproses');
        
        return redirect()
            ->route('destinasi.index')
            ->with('success', "Destinasi {$destinasi->kode} berhasil diperbarui.");
    }

    public function destroy(Destinasi $destinasi)
    {
        DB::transaction(function () use ($destinasi) {
            $destinasi->delete();
            $this->urutkanUlangKode();
        });

        session()->forget('vikor_diproses');

        return redirect()
            ->route('destinasi.index')
            ->with('success', 'Destinasi berhasil dihapus dan urutan kode telah diperbarui otomatis.');
    }

    /**
     * Susun ulang kode seluruh destinasi secara berurutan menjadi A1, A2, ..., An.
     */
    private function urutkanUlangKode(): void
    {
        $destinasis = Destinasi::orderBy('id')->get();

        // Tahap 1: ubah ke kode sementara (T1, T2, ...) agar tidak bentrok dengan UNIQUE index
        foreach ($destinasis as $destinasi) {
            $destinasi->update(['kode' => 'T' . $destinasi->id]);
        }

        // Tahap 2: susun ulang berurutan dari A1 sampai An
        foreach ($destinasis->values() as $index => $destinasi) {
            $destinasi->update(['kode' => 'A' . ($index + 1)]);
        }
    }

    /**
     * Gabungkan kategori yang sudah ada di database dengan daftar bawaan agar tidak ada yang hilang.
     */
    private function daftarKategori(): array
    {
        $dariDb = Destinasi::query()
            ->whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->distinct()
            ->pluck('kategori')
            ->all();

        $gabungan = array_values(array_unique(array_merge($dariDb, self::KATEGORI_DEFAULT)));
        sort($gabungan);

        return $gabungan;
    }
}

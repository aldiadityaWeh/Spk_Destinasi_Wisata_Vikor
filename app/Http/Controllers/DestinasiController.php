<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DestinasiController extends Controller
{
    public function index(Request $request)
    {
        $kategoriList = Destinasi::KATEGORI_LIST;
        $kategori     = $request->query('kategori');
        $search       = $request->query('search');

        $destinasis = Destinasi::query()
            ->when(filled($kategori), fn ($q) => $q->where('kategori', $kategori))
            ->when(filled($search), function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('kode', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%")
                        ->orWhere('lokasi', 'like', "%{$search}%");
                });
            })
            ->orderBy('kode')
            ->get();

        return view('destinasi.index', compact('destinasis', 'kategoriList', 'kategori', 'search'));
    }

    public function create()
    {
        $kategoriList = Destinasi::KATEGORI_LIST;
        return view('destinasi.create', compact('kategoriList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode'       => ['required', 'string', 'max:10', 'unique:destinasis,kode'],
            'nama'       => ['required', 'string', 'max:150'],
            'kategori'   => ['required', 'string', Rule::in(Destinasi::KATEGORI_LIST)],
            'lokasi'     => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $data['kode'] = strtoupper(trim($data['kode']));
        Destinasi::create($data);

        return redirect()->route('destinasi.index')
            ->with('success', "Destinasi {$data['nama']} berhasil ditambahkan.");
    }

    public function edit(Destinasi $destinasi)
    {
        $kategoriList = Destinasi::KATEGORI_LIST;
        return view('destinasi.edit', compact('destinasi', 'kategoriList'));
    }

    public function update(Request $request, Destinasi $destinasi)
    {
        $data = $request->validate([
            'kode'       => ['required', 'string', 'max:10', Rule::unique('destinasis', 'kode')->ignore($destinasi->id)],
            'nama'       => ['required', 'string', 'max:150'],
            'kategori'   => ['required', 'string', Rule::in(Destinasi::KATEGORI_LIST)],
            'lokasi'     => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $data['kode'] = strtoupper(trim($data['kode']));
        $destinasi->update($data);

        return redirect()->route('destinasi.index')
            ->with('success', "Destinasi {$data['nama']} berhasil diperbarui.");
    }

    public function destroy(Destinasi $destinasi)
    {
        $nama = $destinasi->nama;
        $destinasi->delete();

        return redirect()->route('destinasi.index')
            ->with('success', "Destinasi {$nama} berhasil dihapus.");
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriterias  = Kriteria::orderBy('kode')->get();
        $totalBobot = round((float) $kriterias->sum('bobot'), 2);
        $sisaBobot  = round(100.0 - $totalBobot, 2);

        return view('kriteria.index', compact('kriterias', 'totalBobot', 'sisaBobot'));
    }

    public function create()
    {
        $totalBobot = round((float) Kriteria::sum('bobot'), 2);
        $sisaBobot  = round(100.0 - $totalBobot, 2);

        return view('kriteria.create', compact('totalBobot', 'sisaBobot'));
    }

    public function store(Request $request)
    {
        // Ubah tanda koma menjadi titik agar input desimal lokal tidak error
        if ($request->filled('bobot')) {
            $request->merge(['bobot' => str_replace(',', '.', trim((string) $request->bobot))]);
        }

        $data = $request->validate([
            'kode'  => ['required', 'string', 'max:10', 'unique:kriterias,kode'],
            'nama'  => ['required', 'string', 'max:100'],
            'tipe'  => ['required', Rule::in(['benefit', 'cost'])],
            'bobot' => ['required', 'numeric', 'min:0.01', 'max:100'],
        ], [
            'bobot.min' => 'Bobot minimal adalah 0.01%.',
            'bobot.max' => 'Bobot maksimal adalah 100%.',
        ]);

        $data['kode']  = strtoupper(trim($data['kode']));
        $data['bobot'] = round((float) $data['bobot'], 2);

        Kriteria::create($data);

        return redirect()->route('kriteria.index')
            ->with('success', "Kriteria {$data['nama']} berhasil ditambahkan.");
    }

    public function edit(Kriteria $kriterium)
    {
        $kriteria   = $kriterium;
        $totalBobot = round((float) Kriteria::sum('bobot'), 2);
        $sisaBobot  = round(100.0 - $totalBobot, 2);

        return view('kriteria.edit', compact('kriteria', 'totalBobot', 'sisaBobot'));
    }

    public function update(Request $request, Kriteria $kriterium)
    {
        if ($request->filled('bobot')) {
            $request->merge(['bobot' => str_replace(',', '.', trim((string) $request->bobot))]);
        }

        $data = $request->validate([
            'kode'  => ['required', 'string', 'max:10', Rule::unique('kriterias', 'kode')->ignore($kriterium->id)],
            'nama'  => ['required', 'string', 'max:100'],
            'tipe'  => ['required', Rule::in(['benefit', 'cost'])],
            'bobot' => ['required', 'numeric', 'min:0.01', 'max:100'],
        ], [
            'bobot.min' => 'Bobot minimal adalah 0.01%.',
            'bobot.max' => 'Bobot maksimal adalah 100%.',
        ]);

        $data['kode']  = strtoupper(trim($data['kode']));
        $data['bobot'] = round((float) $data['bobot'], 2);

        $kriterium->update($data);

        return redirect()->route('kriteria.index')
            ->with('success', "Kriteria {$data['nama']} berhasil diperbarui.");
    }

    public function destroy(Kriteria $kriterium)
    {
        $nama = $kriterium->nama;
        $kriterium->delete();

        return redirect()->route('kriteria.index')
            ->with('success', "Kriteria {$nama} berhasil dihapus.");
    }
}

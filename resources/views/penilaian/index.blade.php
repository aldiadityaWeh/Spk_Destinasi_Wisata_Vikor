<x-app-layout title="Matriks Penilaian">

    @php
        $totalSel  = $destinasis->count() * $kriterias->count();
        $selTerisi = 0;

        foreach ($destinasis as $d) {
            foreach ($kriterias as $k) {
                $val = $matriks[$d->id][$k->id] ?? null;
                if ($val !== null && $val !== '') {
                    $selTerisi++;
                }
            }
        }

        $matriksLengkap = $totalSel > 0 && $selTerisi === $totalSel;
    @endphp

    {{-- Header Halaman --}}
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Matriks Penilaian</h1>
            <p class="mt-0.5 text-sm text-slate-500">
                Masukkan nilai kinerja setiap destinasi wisata pada masing-masing kriteria.
            </p>
        </div>

        @if ($matriksLengkap)
            <a href="{{ route('vikor.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0d1526] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800">
                <span>Hitung VIKOR</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        @endif
    </div>

    {{-- Kondisi Jika Destinasi atau Kriteria Masih Kosong --}}
    @if ($destinasis->isEmpty() || $kriterias->isEmpty())
        <div class="rounded-2xl border border-amber-200 bg-amber-50/90 p-7 text-center shadow-sm">
            <h2 class="text-base font-bold text-amber-900">Matriks Belum Dapat Dibentuk</h2>
            <p class="mt-1 text-sm text-amber-800">
                Anda memerlukan minimal data <strong>Destinasi</strong> dan <strong>Kriteria</strong> terlebih dahulu sebelum mengisi nilai matriks.
            </p>
            <div class="mt-5 flex flex-wrap items-center justify-center gap-3">
                @if ($destinasis->isEmpty())
                    <a href="{{ route('destinasi.create') }}"
                        class="rounded-xl bg-teal-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700">
                        + Tambah Destinasi
                    </a>
                @endif
                @if ($kriterias->isEmpty())
                    <a href="{{ route('kriteria.create') }}"
                        class="rounded-xl bg-teal-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700">
                        + Tambah Kriteria
                    </a>
                @endif
            </div>
        </div>
    @else
        {{-- Form Tabel Matriks Penilaian --}}
        <form method="POST" action="{{ route('penilaian.store') }}">
            @csrf

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full border-separate border-spacing-0 text-left text-sm">
                        <thead class="text-slate-600">
                            {{-- Baris 1: Atribut (Benefit/Cost) & Bobot --}}
                            <tr>
                                <th rowspan="2"
                                    class="sticky left-0 z-20 min-w-[230px] border-b border-r border-slate-200 bg-slate-50 px-5 py-3.5 align-middle text-sm font-bold uppercase tracking-wider text-slate-700 shadow-[2px_0_6px_-2px_rgba(15,23,42,0.06)]">
                                    ALTERNATIF
                                </th>

                                @foreach ($kriterias as $kriteria)
                                    <th class="whitespace-nowrap border-b border-l border-slate-200/80 bg-slate-100/70 px-3 py-2 text-center align-middle">
                                        <div class="inline-flex items-center justify-center gap-1.5 text-xs font-semibold">
                                            <span class="rounded-md px-2 py-0.5 {{ $kriteria->tipe === 'benefit' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                                {{ ucfirst($kriteria->tipe) }}
                                            </span>
                                            <span class="font-mono tabular-nums text-slate-700">
                                                {{ number_format((float) $kriteria->bobot, 2) }}
                                            </span>
                                        </div>
                                    </th>
                                @endforeach
                            </tr>

                            {{-- Baris 2: Kode & Nama Kriteria (Tanpa Satuan/Skala dalam Kurung) --}}
                            <tr>
                                @foreach ($kriterias as $kriteria)
                                    @php
                                        $namaBersih = trim(preg_replace('/\s*\([^)]*\)/', '', $kriteria->nama));
                                    @endphp
                                    <th class="min-w-[165px] border-b border-l border-slate-200/80 bg-slate-50 px-4 py-3 text-center align-middle">
                                        <div class="flex flex-col items-center justify-center gap-1">
                                            <span class="inline-flex rounded bg-teal-50 px-2 py-0.5 font-mono text-xs font-bold text-teal-700">
                                                {{ $kriteria->kode }}
                                            </span>
                                            <span class="text-sm font-bold leading-snug text-slate-800" title="{{ $kriteria->nama }}">
                                                {{ $namaBersih }}
                                            </span>
                                        </div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($destinasis as $destinasi)
                                <tr class="group transition-colors hover:bg-slate-50/80">
                                    {{-- Kolom Kiri (Sticky) --}}
                                    <td class="sticky left-0 z-10 border-b border-r border-slate-200 bg-white px-5 py-3 shadow-[2px_0_6px_-2px_rgba(15,23,42,0.06)] transition-colors group-hover:bg-slate-50 group-last:border-b-0">
                                        <div class="flex items-center gap-3">
                                            <span class="inline-flex w-9 shrink-0 items-center justify-center rounded-lg bg-[#0d1526] py-1 font-mono text-xs font-bold text-white">
                                                {{ $destinasi->kode }}
                                            </span>
                                            <div class="min-w-0">
                                                <p class="font-semibold leading-snug text-slate-900">
                                                    {{ $destinasi->nama }}
                                                </p>
                                                <p class="text-[11px] text-slate-400">
                                                    {{ $destinasi->kategori }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Sel Input Nilai per Kriteria --}}
                                    @foreach ($kriterias as $kriteria)
                                        @php
                                            $fieldKey = "nilai.{$destinasi->id}.{$kriteria->id}";
                                            $nilaiSel = old($fieldKey, $matriks[$destinasi->id][$kriteria->id] ?? '');
                                            $kosong   = $nilaiSel === '' || $nilaiSel === null;
                                            $inputStyle = $errors->has($fieldKey)
                                                ? 'border-rose-400 bg-rose-50 text-rose-900'
                                                : ($kosong
                                                    ? 'border-amber-300 bg-amber-50/70 text-slate-900 hover:border-amber-400'
                                                    : 'border-slate-300 bg-white text-slate-900 hover:border-slate-400');
                                        @endphp
                                        <td class="border-b border-l border-slate-100 px-3 py-2.5 text-center align-middle group-last:border-b-0">
                                            <input type="text"
                                                inputmode="decimal"
                                                name="nilai[{{ $destinasi->id }}][{{ $kriteria->id }}]"
                                                value="{{ $nilaiSel }}"
                                                placeholder="0"
                                                required
                                                aria-label="Nilai {{ $destinasi->nama }} untuk {{ $kriteria->nama }}"
                                                class="mx-auto block w-full min-w-[96px] max-w-[140px] rounded-xl border px-3 py-2 text-center font-mono text-sm tabular-nums outline-none transition focus:border-teal-600 focus:bg-white focus:ring-2 focus:ring-teal-500/20 {{ $inputStyle }}">
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Footer Form & Tombol Simpan --}}
                <div class="flex flex-col gap-3 border-t border-slate-200 bg-slate-50 px-5 py-3.5 sm:flex-row sm:items-center sm:justify-between">
                    <span class="text-xs font-medium text-slate-500">
                        {{ $destinasis->count() }} Alternatif &times; {{ $kriterias->count() }} Kriteria
                    </span>
                    <button type="submit"
                        class="inline-flex shrink-0 cursor-pointer items-center justify-center gap-2 rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Simpan Matriks Penilaian</span>
                    </button>
                </div>
            </div>
        </form>
    @endif

</x-app-layout>

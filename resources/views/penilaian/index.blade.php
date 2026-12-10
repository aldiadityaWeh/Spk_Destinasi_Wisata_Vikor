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

    {{-- Header Halaman Ringkas --}}
    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
        <div>
            <h1 class="text-xl font-bold tracking-tight text-slate-900">Matriks Penilaian</h1>
            <p class="text-xs text-slate-500">
                Masukkan nilai kinerja setiap destinasi wisata pada masing-masing kriteria.
            </p>
        </div>
    </div>

    {{-- Kondisi Jika Destinasi atau Kriteria Masih Kosong --}}
    @if ($destinasis->isEmpty() || $kriterias->isEmpty())
        <div class="rounded-2xl border border-amber-200 bg-amber-50/90 p-6 text-center shadow-sm">
            <h2 class="text-base font-bold text-amber-900">Matriks Belum Dapat Dibentuk</h2>
            <p class="mt-1 text-sm text-amber-800">
                Anda memerlukan minimal data <strong>Destinasi</strong> dan <strong>Kriteria</strong> terlebih dahulu sebelum mengisi nilai matriks.
            </p>
            <div class="mt-4 flex flex-wrap items-center justify-center gap-3">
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
        {{-- Form Tabel Matriks Penilaian (Full Screen Tanpa Scroll) --}}
        <form method="POST" action="{{ route('penilaian.store') }}">
            @csrf

            <div class="w-full overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="p-3">
                    <table class="w-full table-fixed border-separate border-spacing-0 text-left text-xs sm:text-sm">
                        <thead>
                            {{-- Baris Luar Matriks: Label Cost / Benefit & Bobot di Atas Tiap Kolom --}}
                            <tr>
                                <th class="w-12 bg-white pb-1.5"></th>
                                <th class="w-44 bg-white pb-1.5 lg:w-52"></th>
                                @foreach ($kriterias as $kriteria)
                                    <th class="bg-white px-1 pb-1.5 text-center align-bottom">
                                        <div class="inline-flex flex-wrap items-center justify-center gap-1 rounded-full border px-2 py-0.5 text-[11px] font-semibold leading-tight {{ $kriteria->tipe === 'benefit' ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                                            <span>{{ ucfirst($kriteria->tipe) }}</span>
                                            <span class="opacity-40">&bull;</span>
                                            <span class="font-mono tabular-nums">{{ number_format((float) $kriteria->bobot, 2) }}</span>
                                        </div>
                                    </th>
                                @endforeach
                            </tr>

                            {{-- Baris Header Utama Matriks: A, Alternatif, serta Kode C & Nama Kriteria --}}
                            <tr>
                                <th class="w-12 rounded-tl-xl border-y border-l border-r border-teal-600 bg-teal-700 px-2 py-2.5 text-center align-middle text-xs font-bold uppercase tracking-wider text-white sm:text-sm">
                                    A
                                </th>
                                <th class="w-44 border-y border-r border-teal-600 bg-teal-700 px-3 py-2.5 text-left align-middle text-xs font-bold uppercase tracking-wider text-white sm:text-sm lg:w-52">
                                    Alternatif
                                </th>
                                @foreach ($kriterias as $kriteria)
                                    @php
                                        $namaBersih = trim(preg_replace('/\s*\([^)]*\)/', '', $kriteria->nama));
                                    @endphp
                                    <th class="border-y border-r border-teal-600 bg-teal-700 px-2 py-2.5 text-center align-middle {{ $loop->last ? 'rounded-tr-xl' : '' }}">
                                        <div class="flex flex-col items-center justify-center gap-0.5">
                                            <span class="rounded bg-white/15 px-2 py-0.5 font-mono text-xs font-extrabold tracking-wide text-white sm:text-sm">
                                                {{ $kriteria->kode }}
                                            </span>
                                            <span class="break-words text-xs font-bold leading-tight text-teal-50 sm:text-sm" title="{{ $kriteria->nama }}">
                                                {{ $namaBersih }}
                                            </span>
                                        </div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($destinasis as $destinasi)
                                @php
                                    $barisTerakhir = $loop->last;
                                @endphp
                                <tr class="group">
                                    {{-- Kolom 1: Kode Alternatif --}}
                                    <td class="border-b border-l border-r border-slate-300 bg-white px-2 py-1.5 text-center align-middle font-mono text-xs font-bold text-teal-800 group-even:bg-slate-50 group-hover:bg-teal-50/70 sm:text-sm {{ $barisTerakhir ? 'rounded-bl-xl' : '' }}">
                                        {{ $destinasi->kode }}
                                    </td>

                                    {{-- Kolom 2: Nama Alternatif & Kategori --}}
                                    <td class="border-b border-r border-slate-300 bg-white px-3 py-1.5 align-middle group-even:bg-slate-50 group-hover:bg-teal-50/70">
                                        <p class="truncate text-xs font-semibold leading-tight text-slate-900 sm:text-sm" title="{{ $destinasi->nama }}">
                                            {{ $destinasi->nama }}
                                        </p>
                                        <p class="truncate text-[10px] leading-tight text-slate-500">
                                            {{ $destinasi->kategori }}
                                        </p>
                                    </td>

                                    {{-- Kolom Input Nilai per Kriteria --}}
                                    @foreach ($kriterias as $kriteria)
                                        @php
                                            $fieldKey = "nilai.{$destinasi->id}.{$kriteria->id}";
                                            $nilaiSel = old($fieldKey, $matriks[$destinasi->id][$kriteria->id] ?? '');
                                            $kosong   = $nilaiSel === '' || $nilaiSel === null;
                                            $inputStyle = $errors->has($fieldKey)
                                                ? 'border-rose-400 bg-rose-50 text-rose-900'
                                                : ($kosong
                                                    ? 'border-amber-300 bg-amber-50/80 text-slate-900 hover:border-amber-400'
                                                    : 'border-slate-300 bg-white text-slate-900 hover:border-teal-400');
                                        @endphp
                                        <td class="border-b border-r border-slate-300 bg-white px-1.5 py-1.5 text-center align-middle group-even:bg-slate-50/70 group-hover:bg-teal-50/40 {{ $barisTerakhir && $loop->last ? 'rounded-br-xl' : '' }}">
                                            <input type="text"
                                                inputmode="decimal"
                                                name="nilai[{{ $destinasi->id }}][{{ $kriteria->id }}]"
                                                value="{{ $nilaiSel }}"
                                                placeholder="0"
                                                required
                                                aria-label="Nilai {{ $destinasi->nama }} untuk {{ $kriteria->nama }}"
                                                class="block w-full min-w-0 rounded-lg border px-1.5 py-1 text-center font-mono text-xs tabular-nums outline-none transition focus:border-teal-600 focus:bg-white focus:ring-2 focus:ring-teal-500/20 sm:text-sm {{ $inputStyle }}">
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Footer Form & Tombol Simpan --}}
                <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-200 bg-slate-50 px-4 py-2.5">
                    <span class="text-xs font-semibold text-slate-600">
                        Matriks {{ $destinasis->count() }} Alternatif &times; {{ $kriterias->count() }} Kriteria
                    </span>
                    <button type="submit"
                        class="inline-flex shrink-0 cursor-pointer items-center justify-center rounded-xl bg-teal-600 px-5 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-teal-700 sm:text-sm">
                        Simpan Matriks
                    </button>
                </div>
            </div>
        </form>
    @endif

</x-app-layout>

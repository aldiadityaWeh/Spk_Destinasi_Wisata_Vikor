<x-app-layout title="Perhitungan VIKOR">

    @php
        $sudahDiproses = request()->boolean('proses');
    @endphp

    {{-- Header Halaman --}}
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Perhitungan Metode VIKOR</h1>
            <p class="mt-0.5 text-sm text-slate-500">
                Langkah-langkah perhitungan Vikor
            </p>
        </div>

        @if ($hasil['status'] && $sudahDiproses)
            <a href="{{ route('vikor.index') }}"
                class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                Tutup Langkah
            </a>
        @endif
    </div>

    {{-- Jika Data Belum Siap --}}
    @if (! $hasil['status'])
        @php
            $daftarError = $hasil['errors'] ?? ['Data belum memenuhi syarat untuk perhitungan VIKOR.'];
        @endphp
        <div class="rounded-2xl border border-amber-200 bg-amber-50/90 p-6 text-amber-900 shadow-sm">
            <h2 class="text-base font-bold">Perhitungan VIKOR Belum Dapat Dijalankan</h2>
            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-amber-800">
                @foreach ($daftarError as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <div class="mt-5 flex flex-wrap gap-2.5">
                <a href="{{ route('destinasi.index') }}"
                    class="rounded-xl border border-amber-300 bg-white px-4 py-2 text-xs font-semibold text-amber-900 transition hover:bg-amber-100">
                    Cek Data Destinasi
                </a>
                <a href="{{ route('kriteria.index') }}"
                    class="rounded-xl border border-amber-300 bg-white px-4 py-2 text-xs font-semibold text-amber-900 transition hover:bg-amber-100">
                    Cek Bobot Kriteria
                </a>
                <a href="{{ route('penilaian.index') }}"
                    class="rounded-xl bg-amber-600 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-amber-700">
                    Lengkapi Matriks Penilaian
                </a>
            </div>
        </div>
    @else
        @php
            $destinasis         = $hasil['destinasis'];
            $kriterias          = $hasil['kriterias'];
            $bobotNormalisasi   = $hasil['bobot_normalisasi'];
            $matriksKeputusan   = $hasil['matriks_keputusan'];
            $nilaiIdeal         = $hasil['nilai_ideal'];
            $matriksNormalisasi = $hasil['matriks_normalisasi'];
            $matriksTerbobot    = $hasil['matriks_terbobot'];
            $nilaiSR            = $hasil['nilai_sr'];
            $batasSR            = $hasil['batas_sr'];
            $peringkat          = $hasil['peringkat'];

            $formatAngka = fn (float $angka): string => rtrim(rtrim(number_format($angka, 4, '.', ''), '0'), '.');
            $urutKode    = collect($peringkat)->sortBy(fn ($r) => $r['destinasi']->id)->values();
        @endphp

        <div class="space-y-5">

            {{-- DATA AWAL: Matriks Keputusan (X) --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-5 py-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Data Awal</span>
                    <h3 class="text-base font-bold text-slate-900">
                        @if ($sudahDiproses)
                            Matriks Keputusan (X) &amp; Nilai Terbaik (x<sub>j</sub><sup>+</sup>) / Terburuk (x<sub>j</sub><sup>&minus;</sup>)
                        @else
                            Matriks Keputusan (X)
                        @endif
                    </h3>

                    @if ($sudahDiproses)
                        <div class="mt-2.5 flex flex-wrap items-center gap-x-5 gap-y-2 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs text-slate-700">
                            <span class="rounded-md bg-teal-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-teal-800">Rumus</span>
                            <span class="font-mono">
                                <strong class="font-sans text-emerald-700">Benefit:</strong>
                                x<sub>j</sub><sup>+</sup> = max(x<sub>ij</sub>), &nbsp; x<sub>j</sub><sup>&minus;</sup> = min(x<sub>ij</sub>)
                            </span>
                            <span class="hidden text-slate-300 sm:inline">|</span>
                            <span class="font-mono">
                                <strong class="font-sans text-rose-700">Cost:</strong>
                                x<sub>j</sub><sup>+</sup> = min(x<sub>ij</sub>), &nbsp; x<sub>j</sub><sup>&minus;</sup> = max(x<sub>ij</sub>)
                            </span>
                        </div>
                    @endif
                </div>

                <div class="p-3 sm:p-4">
                    <table class="w-full table-fixed border-separate border-spacing-0 text-left text-xs sm:text-sm">
                        <thead>
                            <tr>
                                <th class="w-12 bg-white pb-1.5"></th>
                                <th class="w-40 bg-white pb-1.5 lg:w-52"></th>
                                @foreach ($kriterias as $k)
                                    <th class="bg-white px-1 pb-1.5 text-center align-bottom">
                                        <div class="inline-flex flex-wrap items-center justify-center gap-1 rounded-full border px-2 py-0.5 text-[11px] font-semibold leading-tight {{ $k->tipe === 'benefit' ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                                            <span>{{ ucfirst($k->tipe) }}</span>
                                            <span class="opacity-40">&bull;</span>
                                            <span class="font-mono tabular-nums">{{ number_format($bobotNormalisasi[$k->id], 2) }}</span>
                                        </div>
                                    </th>
                                @endforeach
                            </tr>

                            <tr>
                                <th class="w-12 rounded-tl-xl border-y border-l border-r border-teal-600 bg-teal-700 px-2 py-2.5 text-center align-middle text-xs font-bold uppercase tracking-wider text-white sm:text-sm">
                                    A
                                </th>
                                <th class="w-40 border-y border-r border-teal-600 bg-teal-700 px-3 py-2.5 text-left align-middle text-xs font-bold uppercase tracking-wider text-white sm:text-sm lg:w-52">
                                    Alternatif
                                </th>
                                @foreach ($kriterias as $k)
                                    @php
                                        $namaBersih = trim(preg_replace('/\s*\([^)]*\)/', '', $k->nama));
                                    @endphp
                                    <th class="border-y border-r border-teal-600 bg-teal-700 px-2 py-2 text-center align-middle {{ $loop->last ? 'rounded-tr-xl' : '' }}">
                                        <div class="flex flex-col items-center justify-center gap-0.5">
                                            <span class="rounded bg-white/15 px-2 py-0.5 font-mono text-xs font-extrabold tracking-wide text-white">
                                                {{ $k->kode }}
                                            </span>
                                            <span class="break-words text-[11px] font-bold leading-tight text-teal-50 sm:text-xs" title="{{ $k->nama }}">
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
                                    $bulatBawah = ! $sudahDiproses && $loop->last;
                                @endphp
                                <tr class="group">
                                    <td class="border-b border-l border-r border-slate-300 bg-white px-2 py-2 text-center align-middle font-mono font-bold text-teal-800 group-even:bg-slate-50/70 group-hover:bg-teal-50/40 {{ $bulatBawah ? 'rounded-bl-xl' : '' }}">
                                        {{ $destinasi->kode }}
                                    </td>
                                    <td class="border-b border-r border-slate-300 bg-white px-3 py-2 align-middle group-even:bg-slate-50/70 group-hover:bg-teal-50/40">
                                        <p class="truncate font-semibold leading-tight text-slate-900" title="{{ $destinasi->nama }}">
                                            {{ $destinasi->nama }}
                                        </p>
                                    </td>
                                    @foreach ($kriterias as $k)
                                        <td class="border-b border-r border-slate-300 bg-white px-2 py-2 text-center align-middle font-mono text-xs tabular-nums text-slate-700 group-even:bg-slate-50/70 group-hover:bg-teal-50/40 {{ $bulatBawah && $loop->last ? 'rounded-br-xl' : '' }}">
                                            {{ $formatAngka((float) ($matriksKeputusan[$destinasi->id][$k->id] ?? 0)) }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>

                        @if ($sudahDiproses)
                            <tfoot class="font-mono text-xs tabular-nums">
                                <tr class="text-teal-800">
                                    <td colspan="2" class="border-b border-l border-r border-slate-300 bg-teal-50/80 px-3 py-2 font-sans font-bold">
                                        Nilai Terbaik (x<sub>j</sub><sup>+</sup>)
                                    </td>
                                    @foreach ($kriterias as $k)
                                        <td class="border-b border-r border-slate-300 bg-teal-50/80 px-2 py-2 text-center font-bold">
                                            {{ $formatAngka((float) $nilaiIdeal[$k->id]['x_plus']) }}
                                        </td>
                                    @endforeach
                                </tr>
                                <tr class="text-rose-700">
                                    <td colspan="2" class="rounded-bl-xl border-b border-l border-r border-slate-300 bg-rose-50/70 px-3 py-2 font-sans font-bold">
                                        Nilai Terburuk (x<sub>j</sub><sup>&minus;</sup>)
                                    </td>
                                    @foreach ($kriterias as $k)
                                        <td class="border-b border-r border-slate-300 bg-rose-50/70 px-2 py-2 text-center font-bold {{ $loop->last ? 'rounded-br-xl' : '' }}">
                                            {{ $formatAngka((float) $nilaiIdeal[$k->id]['x_minus']) }}
                                        </td>
                                    @endforeach
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>

                {{-- Tombol Proses VIKOR (Muncul sebelum langkah ditampilkan) --}}
                @if (! $sudahDiproses)
                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 bg-slate-50 px-5 py-3.5">
                        <span class="text-xs text-slate-600">
                            Klik <strong>Proses VIKOR</strong> untuk menampilkan seluruh langkah perhitungan.
                        </span>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('vikor.index', array_merge(request()->query(), ['proses' => 1])) }}"
                                id="btn-proses-vikor"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-600 px-5 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-teal-700 sm:text-sm">
                                <svg id="icon-proses-loading" class="hidden h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                </svg>
                                <span id="text-proses-vikor">Proses VIKOR</span>
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            {{-- LANGKAH PERHITUNGAN (Hanya tampil setelah klik Proses VIKOR) --}}
            @if ($sudahDiproses)

                {{-- TAHAP 1: Matriks Hasil Normalisasi (R_ij) --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-5 py-4">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Tahap 1 &mdash; Normalisasi</span>
                        <h3 class="text-base font-bold text-slate-900">Matriks Hasil Normalisasi (R)</h3>

                        <div class="mt-2.5 flex flex-wrap items-center gap-x-5 gap-y-2 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs text-slate-700">
                            <span class="rounded-md bg-teal-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-teal-800">Rumus</span>
                            <div class="inline-flex items-center font-mono text-sm font-semibold text-slate-900">
                                <span>r<sub>ij</sub>&nbsp;=&nbsp;</span>
                                <span class="inline-flex flex-col items-center leading-tight">
                                    <span class="border-b border-slate-800 px-1.5 pb-0.5">x<sub>j</sub><sup>+</sup> &minus; x<sub>ij</sub></span>
                                    <span class="px-1.5 pt-0.5">x<sub>j</sub><sup>+</sup> &minus; x<sub>j</sub><sup>&minus;</sup></span>
                                </span>
                            </div>
                            <span class="text-slate-500">
                                di mana <strong class="font-mono text-slate-700">x<sub>j</sub><sup>+</sup></strong> = elemen terbaik kriteria j, <strong class="font-mono text-slate-700">x<sub>j</sub><sup>&minus;</sup></strong> = elemen terburuk kriteria j.
                            </span>
                        </div>
                    </div>

                    <div class="p-3 sm:p-4">
                        <table class="w-full table-fixed border-separate border-spacing-0 text-left text-xs sm:text-sm">
                            <thead>
                                <tr>
                                    <th class="w-12 rounded-tl-xl border-y border-l border-r border-teal-600 bg-teal-700 px-2 py-2.5 text-center align-middle text-xs font-bold uppercase tracking-wider text-white sm:text-sm">
                                        A
                                    </th>
                                    <th class="w-40 border-y border-r border-teal-600 bg-teal-700 px-3 py-2.5 text-left align-middle text-xs font-bold uppercase tracking-wider text-white sm:text-sm lg:w-52">
                                        Alternatif
                                    </th>
                                    @foreach ($kriterias as $k)
                                        @php
                                            $namaBersih = trim(preg_replace('/\s*\([^)]*\)/', '', $k->nama));
                                        @endphp
                                        <th class="border-y border-r border-teal-600 bg-teal-700 px-2 py-2 text-center align-middle {{ $loop->last ? 'rounded-tr-xl' : '' }}" title="{{ $k->nama }}">
                                            <div class="flex flex-col items-center justify-center gap-0.5">
                                                <span class="rounded bg-white/15 px-2 py-0.5 font-mono text-xs font-extrabold tracking-wide text-white">
                                                    {{ $k->kode }}
                                                </span>
                                                <span class="break-words text-[11px] font-bold leading-tight text-teal-50 sm:text-xs">
                                                    {{ $namaBersih }}
                                                </span>
                                            </div>
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($destinasis as $destinasi)
                                    @php $barisTerakhir = $loop->last; @endphp
                                    <tr class="group">
                                        <td class="border-b border-l border-r border-slate-300 bg-white px-2 py-2 text-center align-middle font-mono font-bold text-teal-800 group-even:bg-slate-50/70 group-hover:bg-teal-50/40 {{ $barisTerakhir ? 'rounded-bl-xl' : '' }}">
                                            {{ $destinasi->kode }}
                                        </td>
                                        <td class="border-b border-r border-slate-300 bg-white px-3 py-2 align-middle group-even:bg-slate-50/70 group-hover:bg-teal-50/40">
                                            <p class="truncate font-semibold leading-tight text-slate-900" title="{{ $destinasi->nama }}">
                                                {{ $destinasi->nama }}
                                            </p>
                                        </td>
                                        @foreach ($kriterias as $k)
                                            <td class="border-b border-r border-slate-300 bg-white px-2 py-2 text-center align-middle font-mono text-xs tabular-nums text-slate-700 group-even:bg-slate-50/70 group-hover:bg-teal-50/40 {{ $barisTerakhir && $loop->last ? 'rounded-br-xl' : '' }}">
                                                {{ number_format((float) ($matriksNormalisasi[$destinasi->id][$k->id] ?? 0), 4) }}
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- TAHAP 2: Perkalian Bobot (w_j * r_ij) & Menghitung Nilai S dan R --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-5 py-4">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Tahap 2 &mdash; Menghitung Nilai S dan R</span>
                        <h3 class="text-base font-bold text-slate-900">Matriks Normalisasi Terbobot (w<sub>j</sub> &times; r<sub>ij</sub>), Nilai S<sub>i</sub>, dan Nilai R<sub>i</sub></h3>

                        <div class="mt-2.5 flex flex-wrap items-center gap-x-6 gap-y-3 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs text-slate-700">
                            <span class="rounded-md bg-teal-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-teal-800">Rumus</span>

                            <div class="inline-flex items-center font-mono text-sm font-semibold text-slate-900">
                                <span>S<sub>i</sub>&nbsp;=&nbsp;&Sigma;<sub>j=1</sub><sup>n</sup>&nbsp;w<sub>j</sub>&nbsp;&middot;&nbsp;</span>
                                <span class="inline-flex flex-col items-center leading-tight">
                                    <span class="border-b border-slate-800 px-1.5 pb-0.5">x<sub>j</sub><sup>+</sup> &minus; x<sub>ij</sub></span>
                                    <span class="px-1.5 pt-0.5">x<sub>j</sub><sup>+</sup> &minus; x<sub>j</sub><sup>&minus;</sup></span>
                                </span>
                            </div>

                            <span class="hidden text-slate-300 sm:inline">|</span>

                            <div class="inline-flex items-center font-mono text-sm font-semibold text-slate-900">
                                <span>R<sub>i</sub>&nbsp;=&nbsp;max<sub>j</sub>&nbsp;[&nbsp;w<sub>j</sub>&nbsp;&middot;&nbsp;</span>
                                <span class="inline-flex flex-col items-center leading-tight">
                                    <span class="border-b border-slate-800 px-1.5 pb-0.5">x<sub>j</sub><sup>+</sup> &minus; x<sub>ij</sub></span>
                                    <span class="px-1.5 pt-0.5">x<sub>j</sub><sup>+</sup> &minus; x<sub>j</sub><sup>&minus;</sup></span>
                                </span>
                                <span>&nbsp;]</span>
                            </div>

                            <span class="text-slate-500">
                                dengan <strong class="font-mono text-slate-700">&Sigma;w<sub>j</sub> = 1</strong> (w<sub>j</sub> = bobot kriteria j).
                            </span>
                        </div>
                    </div>

                    <div class="p-3 sm:p-4">
                        <table class="w-full table-fixed border-separate border-spacing-0 text-left text-xs sm:text-sm">
                            <thead>
                                <tr>
                                    <th class="w-12 bg-white pb-1.5"></th>
                                    <th class="w-36 bg-white pb-1.5 lg:w-48"></th>
                                    @foreach ($kriterias as $k)
                                        <th class="bg-white px-1 pb-1.5 text-center align-bottom">
                                            <span class="inline-flex items-center rounded-full border border-teal-200 bg-teal-50 px-2 py-0.5 font-mono text-[11px] font-semibold tabular-nums text-teal-800">
                                                w = {{ number_format($bobotNormalisasi[$k->id], 2) }}
                                            </span>
                                        </th>
                                    @endforeach
                                    <th class="w-24 bg-white pb-1.5"></th>
                                    <th class="w-24 bg-white pb-1.5"></th>
                                </tr>

                                <tr>
                                    <th class="w-12 rounded-tl-xl border-y border-l border-r border-teal-600 bg-teal-700 px-2 py-2.5 text-center align-middle text-xs font-bold uppercase tracking-wider text-white sm:text-sm">
                                        A
                                    </th>
                                    <th class="w-36 border-y border-r border-teal-600 bg-teal-700 px-3 py-2.5 text-left align-middle text-xs font-bold uppercase tracking-wider text-white sm:text-sm lg:w-48">
                                        Alternatif
                                    </th>
                                    @foreach ($kriterias as $k)
                                        <th class="border-y border-r border-teal-600 bg-teal-700 px-2 py-2.5 text-center align-middle font-mono text-xs font-extrabold text-white sm:text-sm" title="{{ $k->nama }}">
                                            {{ $k->kode }}
                                        </th>
                                    @endforeach
                                    <th class="w-24 border-y border-r border-teal-600 bg-teal-800 px-2 py-2.5 text-center align-middle text-xs font-bold text-teal-100">
                                        Nilai S<sub>i</sub>
                                    </th>
                                    <th class="w-24 rounded-tr-xl border-y border-r border-teal-600 bg-[#0d1526] px-2 py-2.5 text-center align-middle text-xs font-bold text-white">
                                        Nilai R<sub>i</sub>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($destinasis as $destinasi)
                                    <tr class="group">
                                        <td class="border-b border-l border-r border-slate-300 bg-white px-2 py-2 text-center align-middle font-mono font-bold text-teal-800 group-even:bg-slate-50/70 group-hover:bg-teal-50/40">
                                            {{ $destinasi->kode }}
                                        </td>
                                        <td class="border-b border-r border-slate-300 bg-white px-3 py-2 align-middle group-even:bg-slate-50/70 group-hover:bg-teal-50/40">
                                            <p class="truncate font-semibold leading-tight text-slate-900" title="{{ $destinasi->nama }}">
                                                {{ $destinasi->nama }}
                                            </p>
                                        </td>
                                        @foreach ($kriterias as $k)
                                            <td class="border-b border-r border-slate-300 bg-white px-1.5 py-2 text-center align-middle font-mono text-xs tabular-nums text-slate-600 group-even:bg-slate-50/70 group-hover:bg-teal-50/40">
                                                {{ number_format((float) ($matriksTerbobot[$destinasi->id][$k->id] ?? 0), 4) }}
                                            </td>
                                        @endforeach
                                        <td class="border-b border-r border-slate-300 bg-teal-50/60 px-2 py-2 text-center align-middle font-mono text-xs font-bold tabular-nums text-teal-800">
                                            {{ number_format((float) $nilaiSR[$destinasi->id]['S'], 4) }}
                                        </td>
                                        <td class="border-b border-r border-slate-300 bg-slate-100/80 px-2 py-2 text-center align-middle font-mono text-xs font-bold tabular-nums text-slate-800">
                                            {{ number_format((float) $nilaiSR[$destinasi->id]['R'], 4) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="font-mono text-xs tabular-nums">
                                <tr class="text-teal-800">
                                    <td colspan="{{ $kriterias->count() + 2 }}" class="border-b border-l border-r border-slate-300 bg-teal-50/80 px-3 py-2 text-right font-sans font-bold">
                                        MIN (S<sup>&minus;</sup> &amp; R<sup>&minus;</sup>)
                                    </td>
                                    <td class="border-b border-r border-slate-300 bg-teal-50/80 px-2 py-2 text-center font-bold">
                                        {{ number_format($batasSR['S_min'], 4) }}
                                    </td>
                                    <td class="border-b border-r border-slate-300 bg-teal-50/80 px-2 py-2 text-center font-bold">
                                        {{ number_format($batasSR['R_min'], 4) }}
                                    </td>
                                </tr>
                                <tr class="text-slate-800">
                                    <td colspan="{{ $kriterias->count() + 2 }}" class="rounded-bl-xl border-b border-l border-r border-slate-300 bg-slate-100 px-3 py-2 text-right font-sans font-bold">
                                        MAX (S<sup>+</sup> &amp; R<sup>+</sup>)
                                    </td>
                                    <td class="border-b border-r border-slate-300 bg-slate-100 px-2 py-2 text-center font-bold">
                                        {{ number_format($batasSR['S_max'], 4) }}
                                    </td>
                                    <td class="rounded-br-xl border-b border-r border-slate-300 bg-slate-100 px-2 py-2 text-center font-bold">
                                        {{ number_format($batasSR['R_max'], 4) }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                {{-- TAHAP 3: Menentukan Nilai Indeks (Q_i) --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-5 py-4">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Tahap 3 &mdash; Menentukan Nilai Indeks</span>
                        <h3 class="text-base font-bold text-slate-900">Perhitungan Indeks VIKOR (Q<sub>i</sub>)</h3>

                        <div class="mt-2.5 flex flex-wrap items-center gap-x-5 gap-y-3 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs text-slate-700">
                            <span class="rounded-md bg-teal-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-teal-800">Rumus</span>
                            <div class="inline-flex flex-wrap items-center font-mono text-sm font-semibold text-slate-900">
                                <span>Q<sub>i</sub>&nbsp;=&nbsp;[&nbsp;</span>
                                <span class="inline-flex flex-col items-center leading-tight">
                                    <span class="border-b border-slate-800 px-1.5 pb-0.5">S<sub>i</sub> &minus; S<sup>&minus;</sup></span>
                                    <span class="px-1.5 pt-0.5">S<sup>+</sup> &minus; S<sup>&minus;</sup></span>
                                </span>
                                <span>&nbsp;]&nbsp;&middot;&nbsp;v&nbsp;+&nbsp;[&nbsp;</span>
                                <span class="inline-flex flex-col items-center leading-tight">
                                    <span class="border-b border-slate-800 px-1.5 pb-0.5">R<sub>i</sub> &minus; R<sup>&minus;</sup></span>
                                    <span class="px-1.5 pt-0.5">R<sup>+</sup> &minus; R<sup>&minus;</sup></span>
                                </span>
                                <span>&nbsp;]&nbsp;&middot;&nbsp;(1 &minus; v)</span>
                            </div>
                            <span class="font-mono text-[11px] text-slate-500">
                                v = {{ number_format($v, 2) }}, &nbsp; (1 &minus; v) = {{ number_format(1 - $v, 2) }}, &nbsp;
                                S<sup>&minus;</sup> = {{ number_format($batasSR['S_min'], 4) }}, &nbsp; S<sup>+</sup> = {{ number_format($batasSR['S_max'], 4) }}, &nbsp;
                                R<sup>&minus;</sup> = {{ number_format($batasSR['R_min'], 4) }}, &nbsp; R<sup>+</sup> = {{ number_format($batasSR['R_max'], 4) }}
                            </span>
                        </div>
                    </div>

                    <div class="p-3 sm:p-4">
                        <table class="w-full table-fixed border-separate border-spacing-0 text-left text-xs sm:text-sm">
                            <thead>
                                <tr>
                                    <th class="w-14 rounded-tl-xl border-y border-l border-r border-teal-600 bg-teal-700 px-2 py-2.5 text-center text-xs font-bold uppercase tracking-wider text-white">
                                        A
                                    </th>
                                    <th class="border-y border-r border-teal-600 bg-teal-700 px-3 py-2.5 text-left text-xs font-bold uppercase tracking-wider text-white">
                                        Alternatif
                                    </th>
                                    <th class="w-40 border-y border-r border-teal-600 bg-teal-700 px-3 py-2.5 text-center text-xs font-bold text-white sm:w-48">
                                        (S<sub>i</sub> &minus; S<sup>&minus;</sup>) / (S<sup>+</sup> &minus; S<sup>&minus;</sup>)
                                    </th>
                                    <th class="w-40 border-y border-r border-teal-600 bg-teal-700 px-3 py-2.5 text-center text-xs font-bold text-white sm:w-48">
                                        (R<sub>i</sub> &minus; R<sup>&minus;</sup>) / (R<sup>+</sup> &minus; R<sup>&minus;</sup>)
                                    </th>
                                    <th class="w-28 rounded-tr-xl border-y border-r border-teal-600 bg-teal-800 px-3 py-2.5 text-center text-xs font-bold uppercase tracking-wider text-teal-100 sm:w-32">
                                        Indeks Q<sub>i</sub>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($urutKode as $row)
                                    @php $barisTerakhir = $loop->last; @endphp
                                    <tr class="group">
                                        <td class="border-b border-l border-r border-slate-300 bg-white px-2 py-2 text-center align-middle font-mono font-bold text-teal-800 group-even:bg-slate-50/70 group-hover:bg-teal-50/40 {{ $barisTerakhir ? 'rounded-bl-xl' : '' }}">
                                            {{ $row['destinasi']->kode }}
                                        </td>
                                        <td class="border-b border-r border-slate-300 bg-white px-3 py-2 align-middle group-even:bg-slate-50/70 group-hover:bg-teal-50/40">
                                            <p class="truncate font-semibold leading-tight text-slate-900" title="{{ $row['destinasi']->nama }}">
                                                {{ $row['destinasi']->nama }}
                                            </p>
                                        </td>
                                        <td class="border-b border-r border-slate-300 bg-white px-3 py-2 text-center align-middle font-mono text-xs tabular-nums text-slate-700 group-even:bg-slate-50/70 group-hover:bg-teal-50/40">
                                            {{ number_format($row['komponen_S'], 4) }}
                                        </td>
                                        <td class="border-b border-r border-slate-300 bg-white px-3 py-2 text-center align-middle font-mono text-xs tabular-nums text-slate-700 group-even:bg-slate-50/70 group-hover:bg-teal-50/40">
                                            {{ number_format($row['komponen_R'], 4) }}
                                        </td>
                                        <td class="border-b border-r border-slate-300 bg-teal-50/60 px-3 py-2 text-center align-middle font-mono text-xs font-extrabold tabular-nums text-teal-800 {{ $barisTerakhir ? 'rounded-br-xl' : '' }}">
                                            {{ number_format($row['Q'], 4) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- TAHAP 4 & 5: HASIL PERANGKINGAN (S, R, Q) --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-5 py-4">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Tahap 4 &amp; 5 &mdash; Perangkingan Akhir</span>
                        <h3 class="text-base font-bold text-slate-900">Hasil Pengurutan Nilai S, R, dan Indeks Q</h3>

                        <div class="mt-2.5 flex flex-wrap items-center gap-x-4 gap-y-1.5 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs text-slate-700">
                            <span class="rounded-md bg-teal-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-teal-800">Aturan</span>
                            <span class="font-mono font-semibold text-slate-900">Solusi Terbaik = min(Q<sub>i</sub>)</span>
                            <span class="text-slate-500">(Urutan peringkat disusun dari nilai S, R, dan Q terkecil ke terbesar)</span>
                        </div>
                    </div>

                    <div class="p-3 sm:p-4">
                        <table class="w-full table-fixed border-separate border-spacing-0 text-left text-xs sm:text-sm">
                            <thead>
                                <tr>
                                    <th class="w-24 rounded-tl-xl border-y border-l border-r border-teal-600 bg-teal-700 px-3 py-2.5 text-center text-xs font-bold uppercase tracking-wider text-white">
                                        Rank
                                    </th>
                                    <th class="w-14 border-y border-r border-teal-600 bg-teal-700 px-2 py-2.5 text-center text-xs font-bold uppercase tracking-wider text-white">
                                        A
                                    </th>
                                    <th class="border-y border-r border-teal-600 bg-teal-700 px-3 py-2.5 text-left text-xs font-bold uppercase tracking-wider text-white">
                                        Alternatif
                                    </th>
                                    <th class="w-32 border-y border-r border-teal-600 bg-teal-700 px-3 py-2.5 text-center text-xs font-bold uppercase tracking-wider text-white sm:w-36">
                                        Nilai S (Rank)
                                    </th>
                                    <th class="w-32 border-y border-r border-teal-600 bg-teal-700 px-3 py-2.5 text-center text-xs font-bold uppercase tracking-wider text-white sm:w-36">
                                        Nilai R (Rank)
                                    </th>
                                    <th class="w-28 rounded-tr-xl border-y border-r border-teal-600 bg-teal-800 px-3 py-2.5 text-center text-xs font-bold uppercase tracking-wider text-teal-100 sm:w-32">
                                        Nilai Q
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($peringkat as $row)
                                    @php
                                        $barisTerakhir = $loop->last;
                                        $rowBg = $row['peringkat'] === 1
                                            ? 'bg-teal-50/70'
                                            : 'bg-white group-even:bg-slate-50/70 group-hover:bg-teal-50/40';
                                    @endphp
                                    <tr class="group">
                                        <td class="border-b border-l border-r border-slate-300 px-2 py-2 text-center align-middle font-bold {{ $rowBg }} {{ $barisTerakhir ? 'rounded-bl-xl' : '' }}">
                                            @if ($row['peringkat'] === 1)
                                                <span class="inline-flex rounded-full bg-teal-600 px-2.5 py-0.5 text-[11px] font-bold text-white">
                                                    #1 Terbaik
                                                </span>
                                            @else
                                                <span class="font-mono text-slate-600">#{{ $row['peringkat'] }}</span>
                                            @endif
                                        </td>
                                        <td class="border-b border-r border-slate-300 px-2 py-2 text-center align-middle font-mono font-bold text-teal-800 {{ $rowBg }}">
                                            {{ $row['destinasi']->kode }}
                                        </td>
                                        <td class="border-b border-r border-slate-300 px-3 py-2 align-middle {{ $rowBg }}">
                                            <p class="truncate font-semibold leading-tight text-slate-900" title="{{ $row['destinasi']->nama }}">
                                                {{ $row['destinasi']->nama }}
                                            </p>
                                            <p class="truncate text-[10px] leading-tight text-slate-500">
                                                {{ $row['destinasi']->kategori }}
                                            </p>
                                        </td>
                                        <td class="border-b border-r border-slate-300 px-3 py-2 text-center align-middle font-mono text-xs tabular-nums text-slate-700 {{ $rowBg }}">
                                            {{ number_format($row['S'], 4) }}
                                            <span class="ml-0.5 text-[10px] text-slate-400">(#{{ $row['peringkat_S'] }})</span>
                                        </td>
                                        <td class="border-b border-r border-slate-300 px-3 py-2 text-center align-middle font-mono text-xs tabular-nums text-slate-700 {{ $rowBg }}">
                                            {{ number_format($row['R'], 4) }}
                                            <span class="ml-0.5 text-[10px] text-slate-400">(#{{ $row['peringkat_R'] }})</span>
                                        </td>
                                        <td class="border-b border-r border-slate-300 px-3 py-2 text-center align-middle font-mono text-xs font-extrabold tabular-nums {{ $row['peringkat'] === 1 ? 'bg-teal-100/70 text-teal-800' : $rowBg . ' text-slate-900' }} {{ $barisTerakhir ? 'rounded-br-xl' : '' }}">
                                            {{ number_format($row['Q'], 4) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Pintasan Bawah ke Halaman Hasil & Cetak --}}
                    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-200 bg-slate-50 px-5 py-3">
                        <span class="text-xs text-slate-500">
                            Ingin melihat ringkasan kesimpulan, export Excel/CSV, atau mencetak laporan A4?
                        </span>
                        <a href="{{ route('vikor.hasil') }}"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-[#0d1526] px-4 py-2 text-xs font-semibold text-white transition hover:bg-slate-800">
                            <span>Lihat Hasil Perhitungan</span>
                        </a>
                    </div>
                </div>

            @endif

        </div>
    @endif

    {{-- Overlay Loading Proses VIKOR --}}
    <div id="vikor-loading-overlay"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm">
        <div class="flex w-full max-w-xs flex-col items-center rounded-2xl border border-slate-200 bg-white px-6 py-7 text-center shadow-xl">
            <div class="h-11 w-11 animate-spin rounded-full border-4 border-teal-100 border-t-teal-600"></div>
            <p class="mt-4 text-sm font-bold text-slate-900">Memproses...</p>
        </div>
    </div>
    @push('scripts')
        <script src="{{ asset('js/vikor.js') }}"></script>
    @endpush
</x-app-layout>

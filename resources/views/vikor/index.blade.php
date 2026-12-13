<x-app-layout title="Perhitungan VIKOR">
    {{-- Header Halaman --}}
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Perhitungan Metode VIKOR</h1>
            <p class="mt-0.5 text-sm text-slate-500">
                Langkah-langkah perhitungan Vikor
            </p>
        </div>

        @if ($hasil['status'] && $sudahDiproses)
            <a href="{{ route('vikor.index', ['reset' => 1]) }}"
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
            $kompromi           = $hasil['kompromi'] ?? [];

            // Khusus Matriks Keputusan (X) & Tahap 1 (Nilai Ideal): 25000 -> 25.000, 5 -> 5, 2.5 -> 2,5
            $formatAsli = function (float $angka): string {
                if (abs($angka) < 1e-12) {
                    return '0';
                }
                if (abs($angka - round($angka)) < 1e-9) {
                    return number_format($angka, 0, ',', '.');
                }

                return rtrim(rtrim(number_format($angka, 4, ',', '.'), '0'), ',');
            };

            // Khusus Matriks R (tanpa nol berlebih di belakang koma)
            $formatAngka = fn (float $angka): string => abs($angka) < 1e-12
                ? '0'
                : rtrim(rtrim(number_format($angka, 4, '.', ''), '0'), '.');

            // Khusus Matriks W.R: 0 tetap 0, selain 0 minimal 2 desimal (0.1 -> 0.10, 0.2 -> 0.20, 0.075 -> 0.075)
            $formatWR = function (float $angka): string {
                if (abs(round($angka, 4)) < 1e-12) {
                    return '0';
                }

                $formatted = rtrim(number_format($angka, 4, '.', ''), '0');
                $parts     = explode('.', $formatted);
                $desimal   = $parts[1] ?? '';

                return strlen($desimal) < 2
                    ? number_format($angka, 2, '.', '')
                    : $formatted;
            };

            $urutKode = collect($peringkat)->sortBy(fn ($r) => $r['destinasi']->id)->values();
        @endphp

        <div class="space-y-5">

            {{-- DATA AWAL: Matriks Keputusan (X) --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-5 py-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Data Awal</span>
                    <h3 class="text-base font-bold text-slate-900">Matriks Keputusan (X)</h3>
                </div>

                <div class="p-3 sm:p-4">
                    <table class="w-full table-fixed border-separate border-spacing-0 text-left text-xs sm:text-sm">
                        <thead>
                            <tr>
                                <th class="w-12 bg-white pb-1.5"></th>
                                <th class="w-40 bg-white pb-1.5 lg:w-52"></th>
                                @foreach ($kriterias as $k)
                                    @php
                                        $isBenefit = strtolower(trim((string) $k->tipe)) === 'benefit';
                                    @endphp
                                    <th class="bg-white px-1 pb-1.5 text-center align-bottom">
                                        <div class="inline-flex flex-wrap items-center justify-center gap-1 rounded-full border px-2 py-0.5 text-[11px] font-semibold leading-tight {{ $isBenefit ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                                            <span>{{ ucfirst(strtolower(trim((string) $k->tipe))) }}</span>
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
                                            {{ $formatAsli((float) ($matriksKeputusan[$destinasi->id][$k->id] ?? 0)) }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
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

                {{-- TAHAP 1: Menentukan Nilai Terbaik (x_j+) dan Terburuk (x_j-) --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-5 py-4">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Tahap 1 &mdash; Nilai Ideal</span>
                        <h3 class="text-base font-bold text-slate-900">
                            Menentukan Nilai Terbaik (x<sub>j</sub><sup>+</sup>) dan Nilai Terburuk (x<sub>j</sub><sup>&minus;</sup>)
                        </h3>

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
                    </div>

                    <div class="p-3 sm:p-4">
                        <table class="w-full table-fixed border-separate border-spacing-0 text-left text-xs sm:text-sm">
                            <thead>
                                <tr>
                                    <th class="w-52 bg-white pb-1.5 lg:w-64"></th>
                                    @foreach ($kriterias as $k)
                                        @php
                                            $isBenefit = strtolower(trim((string) $k->tipe)) === 'benefit';
                                        @endphp
                                        <th class="bg-white px-1 pb-1.5 text-center align-bottom">
                                            <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[11px] font-semibold leading-tight {{ $isBenefit ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                                                {{ ucfirst(strtolower(trim((string) $k->tipe))) }}
                                            </span>
                                        </th>
                                    @endforeach
                                </tr>
                                <tr>
                                    <th class="w-52 rounded-tl-xl border-y border-l border-r border-teal-600 bg-teal-700 px-3 py-2.5 text-left align-middle text-xs font-bold uppercase tracking-wider text-white sm:text-sm lg:w-64">
                                        Keterangan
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
                            <tbody class="font-mono text-xs tabular-nums">
                                <tr class="text-teal-800">
                                    <td class="border-b border-l border-r border-slate-300 bg-teal-50/80 px-3 py-2.5 font-sans font-bold">
                                        Nilai Terbaik (x<sub>j</sub><sup>+</sup>)
                                    </td>
                                    @foreach ($kriterias as $k)
                                        <td class="border-b border-r border-slate-300 bg-teal-50/80 px-2 py-2.5 text-center font-bold">
                                            {{ $formatAsli((float) $nilaiIdeal[$k->id]['x_plus']) }}
                                        </td>
                                    @endforeach
                                </tr>
                                <tr class="text-rose-700">
                                    <td class="rounded-bl-xl border-b border-l border-r border-slate-300 bg-rose-50/70 px-3 py-2.5 font-sans font-bold">
                                        Nilai Terburuk (x<sub>j</sub><sup>&minus;</sup>)
                                    </td>
                                    @foreach ($kriterias as $k)
                                        <td class="border-b border-r border-slate-300 bg-rose-50/70 px-2 py-2.5 text-center font-bold {{ $loop->last ? 'rounded-br-xl' : '' }}">
                                            {{ $formatAsli((float) $nilaiIdeal[$k->id]['x_minus']) }}
                                        </td>
                                    @endforeach
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- TAHAP 2: Normalisasi Matriks (R) --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-5 py-4">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Tahap 2 &mdash; Normalisasi</span>
                        <h3 class="text-base font-bold text-slate-900">Normalisasi Matriks (R)</h3>

                        <div class="mt-2.5 flex flex-wrap items-center gap-x-6 gap-y-2.5 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs text-slate-700">
                            <span class="rounded-md bg-teal-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-teal-800">Rumus</span>
                            <div class="inline-flex items-center font-mono text-sm font-semibold text-slate-900">
                                <span>r<sub>ij</sub>&nbsp;=&nbsp;</span>
                                <span class="inline-flex flex-col items-center leading-tight">
                                    <span class="border-b border-slate-800 px-1.5 pb-0.5">x<sub>ij</sub> &minus; x<sub>j</sub><sup>+</sup></span>
                                    <span class="px-1.5 pt-0.5">x<sub>j</sub><sup>&minus;</sup> &minus; x<sub>j</sub><sup>+</sup></span>
                                </span>
                                <span class="ml-1.5 font-sans text-xs font-bold text-rose-700">(Cost)</span>
                            </div>
                            <span class="hidden text-slate-300 sm:inline">|</span>
                            <div class="inline-flex items-center font-mono text-sm font-semibold text-slate-900">
                                <span>r<sub>ij</sub>&nbsp;=&nbsp;</span>
                                <span class="inline-flex flex-col items-center leading-tight">
                                    <span class="border-b border-slate-800 px-1.5 pb-0.5">x<sub>j</sub><sup>+</sup> &minus; x<sub>ij</sub></span>
                                    <span class="px-1.5 pt-0.5">x<sub>j</sub><sup>+</sup> &minus; x<sub>j</sub><sup>&minus;</sup></span>
                                </span>
                                <span class="ml-1.5 font-sans text-xs font-bold text-emerald-700">(Benefit)</span>
                            </div>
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
                                                {{ $formatAngka((float) ($matriksNormalisasi[$destinasi->id][$k->id] ?? 0)) }}
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- TAHAP 3.1: Matriks Normalisasi Terbobot (W . R) --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-5 py-4">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Tahap 3.1 &mdash; Perkalian Bobot</span>
                        <h3 class="text-base font-bold text-slate-900">Matriks Normalisasi Terbobot (W &middot; R)</h3>

                        <div class="mt-2.5 flex flex-wrap items-center gap-x-5 gap-y-2 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs text-slate-700">
                            <span class="rounded-md bg-teal-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-teal-800">Rumus</span>
                            <span class="font-mono text-sm font-semibold text-slate-900">
                                (W &middot; R)<sub>ij</sub> = w<sub>j</sub> &middot; r<sub>ij</sub>
                            </span>
                        </div>
                    </div>

                    <div class="p-3 sm:p-4">
                        <table class="w-full table-fixed border-separate border-spacing-0 text-left text-xs sm:text-sm">
                            <thead>
                                <tr>
                                    <th class="w-12 bg-white pb-1.5"></th>
                                    <th class="w-40 bg-white pb-1.5 lg:w-52"></th>
                                    @foreach ($kriterias as $k)
                                        <th class="bg-white px-1 pb-1.5 text-center align-bottom">
                                            <span class="inline-flex items-center rounded-full border border-teal-200 bg-teal-50 px-2 py-0.5 font-mono text-[11px] font-semibold tabular-nums text-teal-800">
                                                w = {{ number_format($bobotNormalisasi[$k->id], 2) }}
                                            </span>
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
                                                {{ $formatWR((float) ($matriksTerbobot[$destinasi->id][$k->id] ?? 0)) }}
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- TAHAP 3.2: Menghitung Nilai S dan R (3 angka di belakang koma) --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-5 py-4">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Tahap 3.2 &mdash; Menghitung Nilai S dan R</span>
                        <h3 class="text-base font-bold text-slate-900">Nilai Utilitas (S<sub>i</sub>) dan Nilai Regret (R<sub>i</sub>)</h3>

                        <div class="mt-2.5 flex flex-wrap items-center gap-x-6 gap-y-2 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs text-slate-700">
                            <span class="rounded-md bg-teal-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-teal-800">Rumus</span>
                            <span class="font-mono text-sm font-semibold text-slate-900">
                                S<sub>i</sub> = (jumlah tiap baris W &middot; R)
                            </span>
                            <span class="hidden text-slate-300 sm:inline">|</span>
                            <span class="font-mono text-sm font-semibold text-slate-900">
                                R<sub>i</sub> = (nilai terbesar tiap baris W &middot; R)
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
                                    <th class="w-32 border-y border-r border-teal-600 bg-teal-800 px-3 py-2.5 text-center text-xs font-bold text-teal-100 sm:w-40">
                                        Nilai S<sub>i</sub>
                                    </th>
                                    <th class="w-32 rounded-tr-xl border-y border-r border-teal-600 bg-[#0d1526] px-3 py-2.5 text-center text-xs font-bold text-white sm:w-40">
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
                                        <td class="border-b border-r border-slate-300 bg-teal-50/60 px-3 py-2 text-center align-middle font-mono text-xs font-bold tabular-nums text-teal-800">
                                            {{ number_format((float) $nilaiSR[$destinasi->id]['S'], 3) }}
                                        </td>
                                        <td class="border-b border-r border-slate-300 bg-slate-100/80 px-3 py-2 text-center align-middle font-mono text-xs font-bold tabular-nums text-slate-800">
                                            {{ number_format((float) $nilaiSR[$destinasi->id]['R'], 3) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="font-mono text-xs tabular-nums">
                                <tr class="text-teal-800">
                                    <td colspan="2" class="border-b border-l border-r border-slate-300 bg-teal-50/80 px-3 py-2 text-right font-sans font-bold">
                                        MIN (S<sup>&minus;</sup> &amp; R<sup>&minus;</sup>)
                                    </td>
                                    <td class="border-b border-r border-slate-300 bg-teal-50/80 px-3 py-2 text-center font-bold">
                                        {{ number_format((float) $batasSR['S_min'], 3) }}
                                    </td>
                                    <td class="border-b border-r border-slate-300 bg-teal-50/80 px-3 py-2 text-center font-bold">
                                        {{ number_format((float) $batasSR['R_min'], 3) }}
                                    </td>
                                </tr>
                                <tr class="text-slate-800">
                                    <td colspan="2" class="rounded-bl-xl border-b border-l border-r border-slate-300 bg-slate-100 px-3 py-2 text-right font-sans font-bold">
                                        MAX (S<sup>+</sup> &amp; R<sup>+</sup>)
                                    </td>
                                    <td class="border-b border-r border-slate-300 bg-slate-100 px-3 py-2 text-center font-bold">
                                        {{ number_format((float) $batasSR['S_max'], 3) }}
                                    </td>
                                    <td class="rounded-br-xl border-b border-r border-slate-300 bg-slate-100 px-3 py-2 text-center font-bold">
                                        {{ number_format((float) $batasSR['R_max'], 3) }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                {{-- TAHAP 4: Menentukan Nilai Indeks (Q_i) (3 angka di belakang koma) --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-5 py-4">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Tahap 4 &mdash; Menentukan Nilai Indeks</span>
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
                                S<sup>&minus;</sup> = {{ number_format((float) $batasSR['S_min'], 3) }}, &nbsp; S<sup>+</sup> = {{ number_format((float) $batasSR['S_max'], 3) }}, &nbsp;
                                R<sup>&minus;</sup> = {{ number_format((float) $batasSR['R_min'], 3) }}, &nbsp; R<sup>+</sup> = {{ number_format((float) $batasSR['R_max'], 3) }}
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
                                            {{ number_format((float) $row['komponen_S'], 3) }}
                                        </td>
                                        <td class="border-b border-r border-slate-300 bg-white px-3 py-2 text-center align-middle font-mono text-xs tabular-nums text-slate-700 group-even:bg-slate-50/70 group-hover:bg-teal-50/40">
                                            {{ number_format((float) $row['komponen_R'], 3) }}
                                        </td>
                                        <td class="border-b border-r border-slate-300 bg-teal-50/60 px-3 py-2 text-center align-middle font-mono text-xs font-extrabold tabular-nums text-teal-800 {{ $barisTerakhir ? 'rounded-br-xl' : '' }}">
                                            {{ number_format((float) $row['Q'], 3) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- TAHAP 5: Perangkingan dan Kesimpulan --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-5 py-4">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Tahap 5 &mdash; Perangkingan &amp; Kesimpulan</span>
                        <h3 class="text-base font-bold text-slate-900">Hasil Pengurutan Nilai S, R, dan Indeks Q</h3>

                        <div class="mt-2.5 flex flex-wrap items-center gap-x-4 gap-y-1.5 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs text-slate-700">
                            <span class="rounded-md bg-teal-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-teal-800">Aturan</span>
                            <span class="font-mono font-semibold text-slate-900">Solusi Terbaik = min(Q<sub>i</sub>)</span>
                            <span class="text-slate-500">(Diurutkan dari nilai Q terkecil ke terbesar)</span>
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
                                        Nilai S
                                    </th>
                                    <th class="w-32 border-y border-r border-teal-600 bg-teal-700 px-3 py-2.5 text-center text-xs font-bold uppercase tracking-wider text-white sm:w-36">
                                        Nilai R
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
                                                    1 Terbaik
                                                </span>
                                            @else
                                                <span class="font-mono text-slate-600">{{ $row['peringkat'] }}</span>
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
                                            {{ number_format((float) $row['S'], 3) }}
                                        </td>
                                        <td class="border-b border-r border-slate-300 px-3 py-2 text-center align-middle font-mono text-xs tabular-nums text-slate-700 {{ $rowBg }}">
                                            {{ number_format((float) $row['R'], 3) }}
                                        </td>
                                        <td class="border-b border-r border-slate-300 px-3 py-2 text-center align-middle font-mono text-xs font-extrabold tabular-nums {{ $row['peringkat'] === 1 ? 'bg-teal-100/70 text-teal-800' : $rowBg . ' text-slate-900' }} {{ $barisTerakhir ? 'rounded-br-xl' : '' }}">
                                            {{ number_format((float) $row['Q'], 3) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        {{-- Ringkasan Kesimpulan --}}
                        @if (! empty($kompromi['kesimpulan']))
                            <div class="mt-4 rounded-xl border border-teal-200 bg-teal-50/60 px-4 py-3.5 text-xs leading-relaxed text-slate-700 sm:text-sm">
                                <p>
                                    <span class="font-bold uppercase tracking-wider text-teal-800">Kesimpulan:</span>
                                    {{ $kompromi['kesimpulan'] }}
                                </p>
                            </div>
                        @endif
                    </div>

                    {{-- Pintasan Bawah ke Halaman Hasil & Cetak --}}
                    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-200 bg-slate-50 px-5 py-3">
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

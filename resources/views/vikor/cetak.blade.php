<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Hasil SPK VIKOR - Destinasi Wisata Purwakarta</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-purwakarta.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            @page {
                size: A4 portrait;
                margin: 14mm;
            }
            body {
                background: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            tr, .break-inside-avoid {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body class="bg-slate-100 py-6 text-slate-800 antialiased print:bg-white print:py-0">

    @php
        $format4 = fn (float $angka): string => number_format(abs($angka) < 1e-12 ? 0.0 : $angka, 4, '.', '');
    @endphp

    {{-- Bilah Tombol Cetak (Otomatis hilang saat diprint) --}}
    <div class="mx-auto mb-4 flex max-w-4xl items-center justify-between px-4 print:hidden">
        <a href="{{ route('vikor.hasil', ['v' => $v, 'kategori' => $kategori]) }}"
            class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
            <span>Kembali</span>
        </a>
        <button type="button" onclick="window.print()"
            class="inline-flex cursor-pointer items-center gap-2 rounded-xl bg-teal-600 px-5 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-teal-700">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            <span>Cetak</span>
        </button>
    </div>

    {{-- Lembar Laporan A4 --}}
    <div class="mx-auto max-w-4xl rounded-2xl border border-slate-200 bg-white p-8 shadow-sm print:max-w-none print:rounded-none print:border-0 print:p-0 print:shadow-none">

        {{-- Kop Laporan --}}
        <div class="flex items-center gap-4 border-b-2 border-slate-900 pb-4">
            <img src="{{ asset('images/logo-purwakarta.png') }}"
                 alt="Logo Purwakarta"
                 class="h-16 w-auto shrink-0 object-contain">
            <div class="flex-1 text-center">
                <p class="text-[11px] font-bold uppercase tracking-widest text-teal-700">
                    Sistem Pendukung Keputusan Metode VIKOR
                </p>
                <h1 class="mt-0.5 text-lg font-extrabold uppercase tracking-tight text-slate-900 sm:text-xl">
                    Laporan Rekomendasi Destinasi Wisata Purwakarta
                </h1>
                <p class="mt-0.5 text-xs text-slate-500">
                    Kabupaten Purwakarta, Provinsi Jawa Barat
                </p>
            </div>
            <div class="hidden w-16 shrink-0 sm:block"></div>
        </div>

        {{-- Info Ringkas Perhitungan --}}
        <div class="mt-5 grid grid-cols-3 gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3.5 text-xs">
            <div>
                <span class="block text-[10px] font-semibold uppercase tracking-wider text-slate-400">Jumlah Alternatif</span>
                <strong class="mt-0.5 block text-slate-800">{{ count($hasil['peringkat']) }} Destinasi Wisata</strong>
            </div>
            <div>
                <span class="block text-[10px] font-semibold uppercase tracking-wider text-slate-400">Nilai Strategi (v)</span>
                <strong class="mt-0.5 block font-mono tabular-nums text-slate-800">{{ number_format($v, 2) }}</strong>
            </div>
            <div>
                <span class="block text-[10px] font-semibold uppercase tracking-wider text-slate-400">Tanggal Cetak</span>
                <strong class="mt-0.5 block text-slate-800">{{ now()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') }} WIB</strong>
            </div>
        </div>

        {{-- 1. Tabel Peringkat Akhir --}}
        <div class="mt-6">
            <h2 class="mb-2.5 text-xs font-bold uppercase tracking-wider text-slate-800 sm:text-sm">
                1. Tabel Pemeringkatan Destinasi Wisata
            </h2>
            <table class="w-full border-collapse border border-slate-300 text-left text-xs">
                <thead>
                    <tr class="bg-teal-700 text-white">
                        <th class="border border-teal-600 px-3 py-2 text-center font-bold uppercase tracking-wider">Rank</th>
                        <th class="border border-teal-600 px-3 py-2 text-center font-bold uppercase tracking-wider">A</th>
                        <th class="border border-teal-600 px-3 py-2 font-bold uppercase tracking-wider">Nama Destinasi</th>
                        <th class="border border-teal-600 px-3 py-2 font-bold uppercase tracking-wider">Kategori</th>
                        <th class="border border-teal-600 px-3 py-2 text-center font-bold uppercase tracking-wider">Nilai S</th>
                        <th class="border border-teal-600 px-3 py-2 text-center font-bold uppercase tracking-wider">Nilai R</th>
                        <th class="border border-teal-600 bg-teal-800 px-3 py-2 text-center font-bold uppercase tracking-wider text-teal-100">Nilai Q</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($hasil['peringkat'] as $row)
                        <tr class="{{ $row['peringkat'] === 1 ? 'bg-teal-50 font-semibold' : 'odd:bg-white even:bg-slate-50/70' }}">
                            <td class="border border-slate-300 px-3 py-2 text-center font-mono font-bold {{ $row['peringkat'] === 1 ? 'text-teal-800' : 'text-slate-700' }}">
                                {{ $row['peringkat'] }}
                            </td>
                            <td class="border border-slate-300 px-3 py-2 text-center font-mono font-bold text-teal-800">
                                {{ $row['destinasi']->kode }}
                            </td>
                            <td class="border border-slate-300 px-3 py-2 text-slate-900">
                                {{ $row['destinasi']->nama }}
                            </td>
                            <td class="border border-slate-300 px-3 py-2 text-slate-700">
                                {{ $row['destinasi']->kategori }}
                            </td>
                            <td class="border border-slate-300 px-3 py-2 text-center font-mono tabular-nums text-slate-700">
                                {{ $format4((float) $row['S']) }}
                            </td>
                            <td class="border border-slate-300 px-3 py-2 text-center font-mono tabular-nums text-slate-700">
                                {{ $format4((float) $row['R']) }}
                            </td>
                            <td class="border border-slate-300 px-3 py-2 text-center font-mono font-extrabold tabular-nums {{ $row['peringkat'] === 1 ? 'bg-teal-100/80 text-teal-900' : 'text-slate-900' }}">
                                {{ $format4((float) $row['Q']) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- 2. Kesimpulan Hasil Rekomendasi --}}
        <div class="break-inside-avoid mt-6">
            <h2 class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-800 sm:text-sm">
                2. Kesimpulan Hasil Rekomendasi
            </h2>
            <div class="rounded-xl border border-slate-300 bg-slate-50 p-4 text-xs leading-relaxed text-slate-700">
                <p class="mb-1.5">
                    <strong class="text-slate-900">Status Solusi:</strong>
                    <span class="ml-1 inline-block rounded-md bg-teal-100 px-2.5 py-0.5 font-bold text-teal-800">
                        {{ $hasil['kompromi']['status_solusi'] }}
                    </span>
                </p>
                <p>{{ $hasil['kompromi']['kesimpulan'] }}</p>
            </div>
        </div>
    </div>

</body>
</html>

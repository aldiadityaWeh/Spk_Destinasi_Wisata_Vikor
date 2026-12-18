<x-app-layout title="Hasil Perhitungan">

    {{-- Header Halaman & Tombol Aksi --}}
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Hasil Perhitungan VIKOR</h1>
            <p class="mt-0.5 text-sm text-slate-500">
                Hasil akhir dan kesimpulan rekomendasi destinasi wisata Kabupaten Purwakarta Metode Vikor.
            </p>
        </div>

        @if ($hasil['status'] && ($sudahDiproses ?? false))
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('vikor.exportCsv', ['v' => $v, 'kategori' => $kategori]) }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 shadow-sm transition hover:border-teal-400 hover:bg-teal-50 hover:text-teal-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Export Excel</span>
                </a>
                <a href="{{ route('vikor.cetak', ['v' => $v, 'kategori' => $kategori]) }}" target="_blank"
                    class="inline-flex items-center gap-2 rounded-xl bg-teal-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-teal-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak PDF</span>
                </a>
            </div>
        @endif
    </div>

    {{-- 1. Jika Data Belum Siap --}}
    @if (! $hasil['status'])
        @php
            $daftarError = $hasil['errors'] ?? ['Data belum memenuhi syarat untuk perhitungan VIKOR.'];
        @endphp
        <div class="rounded-2xl border border-amber-200 bg-amber-50/90 p-6 text-amber-900 shadow-sm">
            <h2 class="text-base font-bold">Hasil Perhitungan Belum Tersedia</h2>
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

    {{-- 2. Jika Data Siap, tetapi Tombol "Proses VIKOR" Belum Ditekan --}}
    @elseif (! ($sudahDiproses ?? false))
        <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-teal-50 text-teal-700">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
            </div>
            <h2 class="mt-4 text-base font-bold text-slate-900">Perhitungan VIKOR Belum Diproses</h2>
            <p class="mx-auto mt-1.5 max-w-md text-sm text-slate-500">
                Hasil kesimpulan belum tersedia. Silakan buka halaman Perhitungan VIKOR.
            </p>
            <div class="mt-5">
                <a href="{{ route('vikor.index') }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-teal-600 px-5 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-teal-700 sm:text-sm">
                    <span>Ke Perhitungan VIKOR</span>
                </a>
            </div>
        </div>

    {{-- 3. Jika Sudah Diproses: Tampilkan Matriks Hasil & Kesimpulan --}}
    @else
        @php
            $peringkat = $hasil['peringkat'];
            $terbaik   = $peringkat[0] ?? null;
            $format4   = fn (float $angka): string => number_format(abs($angka) < 1e-12 ? 0.0 : $angka, 4, '.', '');
        @endphp

        {{-- TABEL HASIL PEMERINGKATAN LENGKAP --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-5 py-4">
                <h3 class="text-base font-bold text-slate-900">Matriks Hasil Pemeringkatan Destinasi Wisata</h3>
                <p class="mt-0.5 text-xs text-slate-500">
                    Diurutkan berdasarkan nilai akhir indeks VIKOR (Q) dari yang terkecil hingga terbesar.
                </p>
            </div>

            <div class="p-3 sm:p-4">
                <table class="w-full table-fixed border-separate border-spacing-0 text-left text-xs sm:text-sm">
                    <thead>
                        <tr>
                            <th class="w-24 rounded-tl-xl border-y border-l border-r border-teal-600 bg-teal-700 px-2 py-2.5 text-center text-xs font-bold uppercase tracking-wider text-white">
                                Ranking
                            </th>
                            <th class="w-14 border-y border-r border-teal-600 bg-teal-700 px-2 py-2.5 text-center text-xs font-bold uppercase tracking-wider text-white">
                                A
                            </th>
                            <th class="border-y border-r border-teal-600 bg-teal-700 px-3 py-2.5 text-left text-xs font-bold uppercase tracking-wider text-white">
                                Destinasi Wisata
                            </th>
                            <th class="hidden w-36 border-y border-r border-teal-600 bg-teal-700 px-3 py-2.5 text-left text-xs font-bold uppercase tracking-wider text-white md:table-cell">
                                Kategori
                            </th>
                            <th class="w-24 border-y border-r border-teal-600 bg-teal-700 px-2 py-2.5 text-center text-xs font-bold uppercase tracking-wider text-white sm:w-28">
                                Nilai S
                            </th>
                            <th class="w-24 border-y border-r border-teal-600 bg-teal-700 px-2 py-2.5 text-center text-xs font-bold uppercase tracking-wider text-white sm:w-28">
                                Nilai R
                            </th>
                            <th class="w-24 rounded-tr-xl border-y border-r border-teal-600 bg-teal-800 px-2 py-2.5 text-center text-xs font-bold uppercase tracking-wider text-teal-100 sm:w-28">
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
                                <td class="border-b border-l border-r border-slate-300 px-2 py-2.5 text-center align-middle font-bold {{ $rowBg }} {{ $barisTerakhir ? 'rounded-bl-xl' : '' }}">
                                    @if ($row['peringkat'] === 1)
                                        <span class="inline-flex rounded-full bg-teal-600 px-2.5 py-0.5 text-[11px] font-bold text-white">
                                            1 Terbaik
                                        </span>
                                    @else
                                        <span class="font-mono text-slate-600">{{ $row['peringkat'] }}</span>
                                    @endif
                                </td>
                                <td class="border-b border-r border-slate-300 px-2 py-2.5 text-center align-middle font-mono font-bold text-teal-800 {{ $rowBg }}">
                                    {{ $row['destinasi']->kode }}
                                </td>
                                <td class="border-b border-r border-slate-300 px-3 py-2.5 align-middle {{ $rowBg }}">
                                    <p class="truncate font-semibold leading-tight text-slate-900" title="{{ $row['destinasi']->nama }}">
                                        {{ $row['destinasi']->nama }}
                                    </p>
                                    <p class="truncate text-[10px] text-slate-500 md:hidden">
                                        {{ $row['destinasi']->kategori }}
                                    </p>
                                </td>
                                <td class="hidden border-b border-r border-slate-300 px-3 py-2.5 align-middle text-xs text-slate-600 md:table-cell {{ $rowBg }}">
                                    <span class="block truncate">{{ $row['destinasi']->kategori }}</span>
                                </td>
                                <td class="border-b border-r border-slate-300 px-2 py-2.5 text-center align-middle font-mono text-xs tabular-nums text-slate-700 {{ $rowBg }}">
                                    {{ $format4((float) $row['S']) }}
                                </td>
                                <td class="border-b border-r border-slate-300 px-2 py-2.5 text-center align-middle font-mono text-xs tabular-nums text-slate-700 {{ $rowBg }}">
                                    {{ $format4((float) $row['R']) }}
                                </td>
                                <td class="border-b border-r border-slate-300 px-2 py-2.5 text-center align-middle font-mono text-xs font-extrabold tabular-nums {{ $row['peringkat'] === 1 ? 'bg-teal-100/70 text-teal-800' : $rowBg . ' text-slate-900' }} {{ $barisTerakhir ? 'rounded-br-xl' : '' }}">
                                    {{ $format4((float) $row['Q']) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- KESIMPULAN HASIL ANALISIS SPK --}}
            @if ($terbaik)
                <div class="border-t border-slate-200 bg-teal-50/50 px-5 py-4">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-teal-800">
                        Kesimpulan
                    </h4>
                    <p class="mt-1.5 text-sm leading-relaxed text-slate-700">
                        Berdasarkan hasil analisis Sistem Pendukung Keputusan (SPK) menggunakan metode VIKOR terhadap
                        <strong class="text-slate-900">{{ count($peringkat) }} alternatif destinasi wisata</strong>,
                        alternatif yang paling tepat dan direkomendasikan sebagai tujuan berwisata di Kabupaten Purwakarta adalah
                        <strong class="text-teal-800">Alternatif {{ $terbaik['destinasi']->kode }} ({{ $terbaik['destinasi']->nama }})</strong>
                        dengan nilai akhir indeks VIKOR (<span class="font-mono font-semibold">Q</span>) minimum sebesar
                        <strong class="font-mono text-teal-800">{{ $format4((float) $terbaik['Q']) }}</strong>
                        (nilai utilitas <span class="font-mono">S = {{ $format4((float) $terbaik['S']) }}</span> dan
                        nilai regret <span class="font-mono">R = {{ $format4((float) $terbaik['R']) }}</span>).
                    </p>
                </div>
            @endif
        </div>
    @endif

</x-app-layout>

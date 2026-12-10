<x-app-layout title="Perhitungan VIKOR">

    {{-- Header Halaman & Tombol Aksi --}}
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Perhitungan Metode VIKOR</h1>
            <p class="mt-0.5 text-sm text-slate-500">
                Proses komputasi lengkap (Langkah 1&ndash;6) beserta pengujian solusi kompromi C<sub>1</sub> &amp; C<sub>2</sub>.
            </p>
        </div>

        @if ($hasil['status'])
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('vikor.exportCsv', ['v' => $v, 'kategori' => $kategori]) }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 shadow-sm transition hover:border-teal-400 hover:bg-teal-50 hover:text-teal-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Export CSV / Excel</span>
                </a>
                <a href="{{ route('vikor.cetak', ['v' => $v, 'kategori' => $kategori]) }}" target="_blank"
                    class="inline-flex items-center gap-2 rounded-xl bg-teal-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-teal-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span>Cetak / Simpan PDF</span>
                </a>
            </div>
        @endif
    </div>

    {{-- Panel Kontrol Parameter (Kategori & Bobot Strategi v) --}}
    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
        <form method="GET" action="{{ route('vikor.index') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-12 sm:items-end">
            <div class="sm:col-span-5">
                <label for="kategori" class="mb-1.5 block text-xs font-semibold text-slate-700">
                    Filter Kategori Wisata
                </label>
                <select id="kategori" name="kategori"
                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-800 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20">
                    <option value="">Semua Kategori Destinasi</option>
                    @foreach ($kategoriList as $kat)
                        <option value="{{ $kat }}" @selected($kategori === $kat)>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-4">
                <label for="v" class="mb-1.5 block text-xs font-semibold text-slate-700">
                    Bobot Strategi Utilitas (v) &mdash; <span class="font-normal text-slate-400">0.0 s.d. 1.0</span>
                </label>
                <input type="number" id="v" name="v" step="0.1" min="0" max="1"
                    value="{{ number_format($v, 1, '.', '') }}"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 font-mono text-sm text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20">
            </div>

            <div class="flex items-center gap-2 sm:col-span-3">
                <button type="submit"
                    class="flex-1 cursor-pointer rounded-xl bg-[#0d1526] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800">
                    Hitung Ulang
                </button>
                @if ($kategori || abs($v - 0.5) > 0.001)
                    <a href="{{ route('vikor.index') }}"
                        class="rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </div>
        </form>
        <p class="mt-2.5 text-[11px] text-slate-400">
            Nilai baku <strong>v = 0.5</strong> (konsensus seimbang). Nilai <strong>v &gt; 0.5</strong> memprioritaskan utilitas kelompok (S), sedangkan <strong>v &lt; 0.5</strong> memprioritaskan penyesalan individu minimum (R).
        </p>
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
            // Langsung ambil seluruh hasil perhitungan dari VikorService (tanpa query/hitung ulang)
            $destinasis       = $hasil['destinasis'];
            $kriterias        = $hasil['kriterias'];
            $matriksKeputusan = $hasil['matriks_keputusan'];
            $nilaiIdeal       = $hasil['nilai_ideal'];
            $matriksTerbobot  = $hasil['matriks_terbobot'];
            $nilaiSR          = $hasil['nilai_sr'];
            $batasSR          = $hasil['batas_sr'];
            $peringkat        = $hasil['peringkat'];
            $kompromi         = $hasil['kompromi'];
            $terbaik          = $peringkat[0] ?? null;

            $formatAngka = fn (float $angka): string => rtrim(rtrim(number_format($angka, 4, '.', ''), '0'), '.');
        @endphp

        {{-- HERO KESIMPULAN REKOMENDASI --}}
        <div class="mb-6 rounded-2xl border border-teal-500/30 bg-gradient-to-br from-[#0d1526] via-slate-900 to-[#0f2933] p-6 text-white shadow-lg">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-3xl">
                    <div class="mb-2.5 flex flex-wrap items-center gap-2">
                        <span class="rounded-full bg-teal-500/20 px-3 py-0.5 text-xs font-bold text-teal-300">
                            {{ $kompromi['status_solusi'] }}
                        </span>
                        <span class="rounded-full bg-white/10 px-3 py-0.5 text-xs font-medium text-slate-300">
                            Kategori: {{ $hasil['parameter']['kategori'] }}
                        </span>
                        <span class="rounded-full bg-white/10 px-3 py-0.5 font-mono text-xs font-medium text-slate-300">
                            v = {{ number_format($v, 2) }}
                        </span>
                    </div>

                    @if ($terbaik)
                        <h2 class="text-xl font-extrabold tracking-tight text-white sm:text-2xl">
                            Rekomendasi #1: {{ $terbaik['destinasi']->nama }} ({{ $terbaik['destinasi']->kode }})
                        </h2>
                    @endif

                    <p class="mt-2 text-sm leading-relaxed text-slate-300">
                        {{ $kompromi['kesimpulan'] }}
                    </p>
                </div>

                @if ($terbaik)
                    <div class="grid shrink-0 grid-cols-3 gap-2.5 sm:gap-3">
                        <div class="rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-center">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Nilai S</p>
                            <p class="mt-1 font-mono text-base font-bold tabular-nums text-white">{{ number_format($terbaik['S'], 4) }}</p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-center">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Nilai R</p>
                            <p class="mt-1 font-mono text-base font-bold tabular-nums text-white">{{ number_format($terbaik['R'], 4) }}</p>
                        </div>
                        <div class="rounded-xl border border-teal-400/40 bg-teal-500/20 px-4 py-3 text-center">
                            <p class="text-[10px] font-semibold uppercase tracking-wider text-teal-200">Indeks Q</p>
                            <p class="mt-1 font-mono text-base font-extrabold tabular-nums text-teal-300">{{ number_format($terbaik['Q'], 4) }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- HASIL UTAMA: LANGKAH 5 & 6 (PERINGKAT AKHIR & UJI KOMPROMI) --}}
        <div class="mb-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Tabel Peringkat Akhir --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm lg:col-span-8">
                <div class="border-b border-slate-200 px-5 py-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Langkah 5 &mdash; Hasil Akhir</span>
                    <h3 class="text-base font-bold text-slate-900">Pemeringkatan Indeks VIKOR (Q<sub>i</sub>)</h3>
                    <p class="text-xs text-slate-500">Diurutkan dari nilai Q terkecil (paling mendekati solusi ideal) ke terbesar.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-3.5 font-semibold">Rank</th>
                                <th class="px-4 py-3.5 font-semibold">Kode</th>
                                <th class="px-4 py-3.5 font-semibold">Destinasi Wisata</th>
                                <th class="px-4 py-3.5 text-right font-semibold">S<sub>i</sub></th>
                                <th class="px-4 py-3.5 text-right font-semibold">R<sub>i</sub></th>
                                <th class="px-5 py-3.5 text-right font-semibold">Indeks Q<sub>i</sub></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($peringkat as $row)
                                <tr class="transition hover:bg-slate-50/80 {{ $row['peringkat'] === 1 ? 'bg-teal-50/40' : '' }}">
                                    <td class="px-5 py-3.5 font-bold">
                                        @if ($row['peringkat'] === 1)
                                            <span class="inline-flex rounded-full bg-teal-600 px-2.5 py-0.5 text-xs font-bold text-white">
                                                #1
                                            </span>
                                        @else
                                            <span class="font-mono text-slate-600">#{{ $row['peringkat'] }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="inline-flex rounded-lg bg-slate-100 px-2.5 py-1 font-mono text-xs font-bold text-slate-700">
                                            {{ $row['destinasi']->kode }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <p class="font-semibold text-slate-900">{{ $row['destinasi']->nama }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $row['destinasi']->kategori }}</p>
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-mono text-xs tabular-nums text-slate-600">
                                        {{ number_format($row['S'], 4) }}
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-mono text-xs tabular-nums text-slate-600">
                                        {{ number_format($row['R'], 4) }}
                                    </td>
                                    <td class="px-5 py-3.5 text-right font-mono text-xs font-extrabold tabular-nums {{ $row['peringkat'] === 1 ? 'text-teal-700' : 'text-slate-900' }}">
                                        {{ number_format($row['Q'], 4) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Kartu Uji Solusi Kompromi (Langkah 6: C1 & C2) --}}
            <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-4">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Langkah 6 &mdash; Validasi</span>
                    <h3 class="text-base font-bold text-slate-900">Pengujian Solusi Kompromi</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Memastikan peringkat #1 unggul secara signifikan dan stabil.</p>

                    {{-- Syarat C1 --}}
                    <div class="mt-4 rounded-xl border p-3.5 {{ $kompromi['c1_terpenuhi'] ? 'border-emerald-200 bg-emerald-50/70' : 'border-amber-200 bg-amber-50/70' }}">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-xs font-bold text-slate-800">Syarat C<sub>1</sub> (Acceptable Advantage)</p>
                            <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $kompromi['c1_terpenuhi'] ? 'bg-emerald-600 text-white' : 'bg-amber-600 text-white' }}">
                                {{ $kompromi['c1_terpenuhi'] ? 'Terpenuhi' : 'Tidak Terpenuhi' }}
                            </span>
                        </div>
                        <p class="mt-1.5 font-mono text-[11px] text-slate-600">
                            Q(A<sup>(2)</sup>) &minus; Q(A<sup>(1)</sup>) &ge; DQ
                        </p>
                        <p class="mt-1 font-mono text-xs font-semibold tabular-nums text-slate-800">
                            {{ number_format($kompromi['selisih_q2_q1'], 4) }} {{ $kompromi['c1_terpenuhi'] ? '&ge;' : '&lt;' }} {{ number_format($kompromi['DQ'], 4) }}
                            <span class="font-sans text-[11px] font-normal text-slate-500">(DQ = 1/{{ max(1, $kompromi['jumlah_alternatif'] - 1) }})</span>
                        </p>
                    </div>

                    {{-- Syarat C2 --}}
                    <div class="mt-3 rounded-xl border p-3.5 {{ $kompromi['c2_terpenuhi'] ? 'border-emerald-200 bg-emerald-50/70' : 'border-amber-200 bg-amber-50/70' }}">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-xs font-bold text-slate-800">Syarat C<sub>2</sub> (Acceptable Stability)</p>
                            <span class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $kompromi['c2_terpenuhi'] ? 'bg-emerald-600 text-white' : 'bg-amber-600 text-white' }}">
                                {{ $kompromi['c2_terpenuhi'] ? 'Terpenuhi' : 'Tidak Terpenuhi' }}
                            </span>
                        </div>
                        <p class="mt-1.5 text-xs text-slate-600">
                            Alternatif #1 harus menjadi terbaik pada nilai <strong>S</strong> atau <strong>R</strong>:
                        </p>
                        <div class="mt-2 flex flex-wrap gap-2 text-[11px] font-semibold">
                            <span class="rounded-md px-2 py-0.5 {{ $kompromi['terbaik_di_S'] ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                Terbaik di S: {{ $kompromi['terbaik_di_S'] ? 'Ya' : 'Tidak' }}
                            </span>
                            <span class="rounded-md px-2 py-0.5 {{ $kompromi['terbaik_di_R'] ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                Terbaik di R: {{ $kompromi['terbaik_di_R'] ? 'Ya' : 'Tidak' }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Nilai Ekstrem S*, S-, R*, R- --}}
                <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                    <p class="mb-2 text-[11px] font-bold uppercase tracking-wider text-slate-500">Parameter Ekstrem (Langkah 4)</p>
                    <div class="grid grid-cols-2 gap-2 font-mono text-xs tabular-nums">
                        <div class="flex justify-between rounded-lg bg-white px-2.5 py-1.5 shadow-xs">
                            <span class="text-slate-500">S<sup>*</sup></span>
                            <strong class="text-slate-900">{{ number_format($batasSR['S_plus'], 4) }}</strong>
                        </div>
                        <div class="flex justify-between rounded-lg bg-white px-2.5 py-1.5 shadow-xs">
                            <span class="text-slate-500">S<sup>&minus;</sup></span>
                            <strong class="text-slate-900">{{ number_format($batasSR['S_minus'], 4) }}</strong>
                        </div>
                        <div class="flex justify-between rounded-lg bg-white px-2.5 py-1.5 shadow-xs">
                            <span class="text-slate-500">R<sup>*</sup></span>
                            <strong class="text-slate-900">{{ number_format($batasSR['R_plus'], 4) }}</strong>
                        </div>
                        <div class="flex justify-between rounded-lg bg-white px-2.5 py-1.5 shadow-xs">
                            <span class="text-slate-500">R<sup>&minus;</sup></span>
                            <strong class="text-slate-900">{{ number_format($batasSR['R_minus'], 4) }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RINCIAN TAHAPAN PERHITUNGAN (LANGKAH 1 - 4) --}}
        <div class="space-y-6">

            {{-- LANGKAH 1 & 2: Matriks Keputusan + Nilai f* dan f- --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-5 py-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Langkah 1 &amp; 2</span>
                    <h3 class="text-base font-bold text-slate-900">Matriks Keputusan (X) &amp; Nilai Ideal Terbaik (f<sub>j</sub><sup>*</sup>) / Terburuk (f<sub>j</sub><sup>&minus;</sup>)</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50 text-xs text-slate-600">
                            <tr>
                                <th class="px-5 py-3.5 font-bold uppercase tracking-wider text-slate-500">Alternatif</th>
                                @foreach ($kriterias as $k)
                                    <th class="whitespace-nowrap px-4 py-3 text-right">
                                        <span class="block font-mono font-bold text-slate-800">{{ $k->kode }}</span>
                                        <span class="block text-[10px] font-semibold {{ $k->tipe === 'benefit' ? 'text-emerald-600' : 'text-rose-600' }}">
                                            {{ ucfirst($k->tipe) }} (W: {{ number_format((float) $k->bobot, 2) }})
                                        </span>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($destinasis as $destinasi)
                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="px-5 py-3">
                                        <span class="mr-2 inline-flex rounded-md bg-slate-100 px-2 py-0.5 font-mono text-xs font-bold text-slate-700">{{ $destinasi->kode }}</span>
                                        <span class="font-medium text-slate-800">{{ $destinasi->nama }}</span>
                                    </td>
                                    @foreach ($kriterias as $k)
                                        <td class="px-4 py-3 text-right font-mono text-xs tabular-nums text-slate-700">
                                            {{ $formatAngka((float) ($matriksKeputusan[$destinasi->id][$k->id] ?? 0)) }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="border-t-2 border-slate-200 bg-slate-50 font-mono text-xs tabular-nums">
                            <tr class="text-teal-700">
                                <td class="px-5 py-3 font-sans font-bold">Nilai Terbaik (f<sub>j</sub><sup>*</sup>)</td>
                                @foreach ($kriterias as $k)
                                    <td class="px-4 py-3 text-right font-bold">
                                        {{ $formatAngka((float) $nilaiIdeal[$k->id]['f_plus']) }}
                                    </td>
                                @endforeach
                            </tr>
                            <tr class="border-t border-slate-200 text-rose-700">
                                <td class="px-5 py-3 font-sans font-bold">Nilai Terburuk (f<sub>j</sub><sup>&minus;</sup>)</td>
                                @foreach ($kriterias as $k)
                                    <td class="px-4 py-3 text-right font-bold">
                                        {{ $formatAngka((float) $nilaiIdeal[$k->id]['f_minus']) }}
                                    </td>
                                @endforeach
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- LANGKAH 3 & 4: Matriks Normalisasi Terbobot + S_i dan R_i --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-5 py-4">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Langkah 3 &amp; 4</span>
                    <h3 class="text-base font-bold text-slate-900">Matriks Normalisasi Terbobot, Utilitas (S<sub>i</sub>), &amp; Regret (R<sub>i</sub>)</h3>
                    <p class="text-xs text-slate-500">
                        Setiap sel dihitung dengan w<sub>j</sub> &times; (f<sub>j</sub><sup>*</sup> &minus; x<sub>ij</sub>) / (f<sub>j</sub><sup>*</sup> &minus; f<sub>j</sub><sup>&minus;</sup>), lalu S<sub>i</sub> = jumlah baris dan R<sub>i</sub> = nilai maksimum baris.
                    </p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50 text-xs text-slate-600">
                            <tr>
                                <th class="px-5 py-3.5 font-bold uppercase tracking-wider text-slate-500">Alternatif</th>
                                @foreach ($kriterias as $k)
                                    <th class="px-3.5 py-3.5 text-right font-mono font-bold text-slate-700">{{ $k->kode }}</th>
                                @endforeach
                                <th class="border-l border-slate-200 bg-teal-50/70 px-4 py-3.5 text-right font-bold text-teal-800">
                                    S<sub>i</sub> (Total)
                                </th>
                                <th class="bg-slate-100 px-4 py-3.5 text-right font-bold text-slate-800">
                                    R<sub>i</sub> (Max)
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach ($destinasis as $destinasi)
                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="px-5 py-3">
                                        <span class="mr-2 inline-flex rounded-md bg-slate-100 px-2 py-0.5 font-mono text-xs font-bold text-slate-700">{{ $destinasi->kode }}</span>
                                        <span class="font-medium text-slate-800">{{ $destinasi->nama }}</span>
                                    </td>
                                    @foreach ($kriterias as $k)
                                        <td class="px-3.5 py-3 text-right font-mono text-xs tabular-nums text-slate-600">
                                            {{ number_format((float) ($matriksTerbobot[$destinasi->id][$k->id] ?? 0), 4) }}
                                        </td>
                                    @endforeach
                                    <td class="border-l border-slate-200 bg-teal-50/30 px-4 py-3 text-right font-mono text-xs font-bold tabular-nums text-teal-800">
                                        {{ number_format((float) $nilaiSR[$destinasi->id]['S'], 4) }}
                                    </td>
                                    <td class="bg-slate-50/70 px-4 py-3 text-right font-mono text-xs font-bold tabular-nums text-slate-800">
                                        {{ number_format((float) $nilaiSR[$destinasi->id]['R'], 4) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    @endif

</x-app-layout>

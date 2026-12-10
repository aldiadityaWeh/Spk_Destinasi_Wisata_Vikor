<x-app-layout title="Dashboard">

    @php
        $bobotValid = abs($kesiapan['total_bobot'] - 1.0) <= 0.001;
    @endphp

    {{-- Header Halaman --}}
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Dashboard</h1>
            <p class="mt-0.5 text-sm text-slate-500">
                Ringkasan data destinasi wisata Purwakarta dan hasil pemeringkatan metode VIKOR.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('vikor.index') }}"
                class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 sm:text-sm">
                Perhitungan VIKOR
            </a>
            <a href="{{ route('vikor.hasil') }}"
                class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-teal-600 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-teal-700 sm:text-sm">
                <span>Lihat Hasil</span>
            </a>
        </div>
    </div>

    {{-- 4 Kartu Statistik Ringkas --}}
    <div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        {{-- Total Destinasi --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Destinasi</p>
            <p class="mt-1.5 font-mono text-2xl font-extrabold tabular-nums text-slate-900">
                {{ $totalDestinasi }}
            </p>
            <p class="mt-1 text-xs text-slate-500">Alternatif wisata terdaftar</p>
        </div>

        {{-- Total Kriteria --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Kriteria</p>
            <p class="mt-1.5 font-mono text-2xl font-extrabold tabular-nums text-slate-900">
                {{ $totalKriteria }}
            </p>
            <div class="mt-1.5 flex items-center gap-1.5 text-[11px] font-semibold">
                <span class="rounded bg-emerald-50 px-1.5 py-0.5 text-emerald-700">{{ $jumlahBenefit }} Benefit</span>
                <span class="rounded bg-rose-50 px-1.5 py-0.5 text-rose-700">{{ $jumlahCost }} Cost</span>
            </div>
        </div>

        {{-- Total Bobot --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Bobot (W)</p>
            <p class="mt-1.5 font-mono text-2xl font-extrabold tabular-nums {{ $bobotValid ? 'text-teal-700' : 'text-amber-600' }}">
                {{ number_format($kesiapan['total_bobot'], 2) }}
            </p>
            <p class="mt-1 text-xs font-medium {{ $bobotValid ? 'text-teal-600' : 'text-amber-600' }}">
                {{ $bobotValid ? 'Valid (Tepat 1.00)' : 'Belum 1.00' }}
            </p>
        </div>

        {{-- Rekomendasi #1 --}}
        <div class="rounded-2xl border border-teal-600/30 bg-teal-700 p-4 text-white shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-[11px] font-bold uppercase tracking-wider text-teal-100">Rekomendasi #1</p>
                <span class="rounded bg-white/15 px-2 py-0.5 font-mono text-[11px] font-bold text-white">
                    {{ $rekomendasi1 ? $rekomendasi1['destinasi']->kode : '-' }}
                </span>
            </div>

            @if ($rekomendasi1)
                <p class="mt-1.5 truncate text-base font-bold text-white" title="{{ $rekomendasi1['destinasi']->nama }}">
                    {{ $rekomendasi1['destinasi']->nama }}
                </p>
                <p class="mt-1 font-mono text-xs text-teal-100">
                    Nilai Q = {{ number_format($rekomendasi1['Q'], 4) }}
                </p>
            @else
                <p class="mt-1.5 text-sm font-semibold text-teal-100">Belum tersedia</p>
                <p class="mt-1 text-xs text-teal-200">Lengkapi data &amp; matriks nilai.</p>
            @endif
        </div>
    </div>

    {{-- Tabel Top 5 Peringkat --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 px-5 py-3.5">
            <div>
                <h2 class="text-base font-bold text-slate-900">Top 5 Peringkat Destinasi Wisata</h2>
                <p class="text-xs text-slate-500">Diurutkan berdasarkan nilai indeks VIKOR (Q) terkecil.</p>
            </div>
            <a href="{{ route('vikor.hasil') }}" class="text-xs font-semibold text-teal-700 transition hover:text-teal-800 hover:underline">
                Lihat Selengkapnya &rarr;
            </a>
        </div>

        <div class="p-3 sm:p-4">
            <table class="w-full table-fixed border-separate border-spacing-0 text-left text-xs sm:text-sm">
                <thead>
                    <tr>
                        <th class="w-24 rounded-tl-xl border-y border-l border-r border-teal-600 bg-teal-700 px-2 py-2.5 text-center text-xs font-bold uppercase tracking-wider text-white">
                            Rank
                        </th>
                        <th class="w-14 border-y border-r border-teal-600 bg-teal-700 px-2 py-2.5 text-center text-xs font-bold uppercase tracking-wider text-white">
                            A
                        </th>
                        <th class="border-y border-r border-teal-600 bg-teal-700 px-3 py-2.5 text-left text-xs font-bold uppercase tracking-wider text-white">
                            Nama Destinasi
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
                    @forelse ($top5 as $row)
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
                                <p class="truncate text-[10px] text-slate-500 md:hidden">
                                    {{ $row['destinasi']->kategori }}
                                </p>
                            </td>
                            <td class="hidden border-b border-r border-slate-300 px-3 py-2 align-middle text-xs text-slate-600 md:table-cell {{ $rowBg }}">
                                <span class="block truncate">{{ $row['destinasi']->kategori }}</span>
                            </td>
                            <td class="border-b border-r border-slate-300 px-2 py-2 text-center align-middle font-mono text-xs tabular-nums text-slate-700 {{ $rowBg }}">
                                {{ number_format($row['S'], 4) }}
                            </td>
                            <td class="border-b border-r border-slate-300 px-2 py-2 text-center align-middle font-mono text-xs tabular-nums text-slate-700 {{ $rowBg }}">
                                {{ number_format($row['R'], 4) }}
                            </td>
                            <td class="border-b border-r border-slate-300 px-2 py-2 text-center align-middle font-mono text-xs font-extrabold tabular-nums {{ $row['peringkat'] === 1 ? 'bg-teal-100/70 text-teal-800' : $rowBg . ' text-slate-900' }} {{ $barisTerakhir ? 'rounded-br-xl' : '' }}">
                                {{ number_format($row['Q'], 4) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="rounded-b-xl border-b border-l border-r border-slate-300 px-5 py-8 text-center text-sm text-slate-400">
                                Belum ada hasil peringkat. Lengkapi data destinasi, kriteria, dan matriks penilaian terlebih dahulu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</x-app-layout>

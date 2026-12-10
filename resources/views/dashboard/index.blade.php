<x-app-layout title="Dashboard">

    @php
        $bobotValid = abs($kesiapan['total_bobot'] - 1.0) <= 0.001;
    @endphp

    {{-- Header Halaman --}}
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Dashboard</h1>
            <p class="mt-0.5 text-sm text-slate-500">
                Ringkasan data destinasi wisata Purwakarta dan hasil pemeringkatan metode VIKOR (v = 0.5).
            </p>
        </div>
        <a href="{{ route('vikor.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700">
            <span>Lihat Perhitungan Lengkap</span>
            <span aria-hidden="true">&rarr;</span>
        </a>
    </div>

    {{-- 4 Kartu Statistik (KPI) --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        {{-- Total Destinasi --}}
        <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Destinasi</p>
                    <p class="mt-2 font-mono text-3xl font-extrabold tabular-nums text-slate-900">
                        {{ $totalDestinasi }}
                    </p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-500">
                Tersebar di <strong class="text-slate-700">{{ $distribusiKategori->count() }}</strong> kategori wisata
            </p>
        </div>

        {{-- Total Kriteria --}}
        <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Kriteria</p>
                    <p class="mt-2 font-mono text-3xl font-extrabold tabular-nums text-slate-900">
                        {{ $totalKriteria }}
                    </p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                </div>
            </div>
            <div class="mt-3 flex items-center gap-1.5 text-xs">
                <span class="rounded-md bg-emerald-50 px-2 py-0.5 font-semibold text-emerald-700">
                    {{ $jumlahBenefit }} Benefit
                </span>
                <span class="rounded-md bg-rose-50 px-2 py-0.5 font-semibold text-rose-700">
                    {{ $jumlahCost }} Cost
                </span>
            </div>
        </div>

        {{-- Status Bobot --}}
        <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Bobot (W)</p>
                    <p class="mt-2 font-mono text-3xl font-extrabold tabular-nums {{ $bobotValid ? 'text-teal-600' : 'text-amber-600' }}">
                        {{ number_format($kesiapan['total_bobot'], 2) }}
                    </p>
                </div>
                <div class="flex h-10 w-10 items-center justify-center rounded-xl {{ $bobotValid ? 'bg-teal-50 text-teal-600' : 'bg-amber-50 text-amber-600' }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                @if ($bobotValid)
                    <span class="inline-flex items-center gap-1.5 rounded-md bg-teal-50 px-2 py-0.5 text-xs font-semibold text-teal-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-teal-600"></span>
                        Valid (Tepat 1.00)
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 rounded-md bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                        Belum 1.00 — Perlu Disesuaikan
                    </span>
                @endif
            </div>
        </div>

        {{-- Rekomendasi #1 --}}
        <div class="flex flex-col justify-between rounded-2xl border border-teal-500/30 bg-gradient-to-br from-[#0d1526] to-slate-900 p-5 text-white shadow-sm">
            <div>
                <div class="flex items-center justify-between">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-teal-400">Rekomendasi #1</p>
                    <span class="rounded-md bg-white/10 px-2 py-0.5 font-mono text-[11px] font-bold text-teal-300">
                        {{ $rekomendasi1 ? $rekomendasi1['destinasi']->kode : '-' }}
                    </span>
                </div>

                @if ($rekomendasi1)
                    <p class="mt-2 truncate text-base font-bold text-white" title="{{ $rekomendasi1['destinasi']->nama }}">
                        {{ $rekomendasi1['destinasi']->nama }}
                    </p>
                    <p class="mt-0.5 text-xs text-slate-300">
                        {{ $rekomendasi1['destinasi']->kategori }}
                    </p>
                @else
                    <p class="mt-2 text-sm font-semibold text-slate-300">Belum tersedia</p>
                    <p class="mt-0.5 text-xs text-slate-400">Lengkapi bobot dan matriks nilai.</p>
                @endif
            </div>

            @if ($rekomendasi1)
                <div class="mt-3">
                    <span class="inline-flex items-center rounded-md bg-teal-500/20 px-2.5 py-1 font-mono text-xs font-semibold tabular-nums text-teal-300">
                        Nilai Q = {{ number_format($rekomendasi1['Q'], 4) }}
                    </span>
                </div>
            @endif
        </div>
    </div>

    {{-- Baris Tengah: Grafik Indeks Q + Distribusi Kategori --}}
    <div class="mb-6 grid grid-cols-1 gap-5 lg:grid-cols-12">

        {{-- Grafik Nilai Q --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-8">
            <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Perbandingan Indeks VIKOR (Q)</h2>
                    <p class="text-xs text-slate-500">Semakin kecil nilai Q (mendekati 0), semakin tinggi prioritas rekomendasi.</p>
                </div>
                @if ($hasilVikor)
                    <span class="inline-flex w-fit rounded-lg bg-teal-50 px-2.5 py-1 text-xs font-semibold text-teal-700">
                        {{ $hasilVikor['kompromi']['status_solusi'] }}
                    </span>
                @endif
            </div>

            @if ($hasilVikor && count($chartLabels) > 0)
                <div class="relative h-64 w-full">
                    <canvas id="chartVikorQ"></canvas>
                </div>
            @else
                <div class="flex h-64 flex-col items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 text-center">
                    <p class="text-sm font-semibold text-slate-600">Grafik belum dapat ditampilkan</p>
                    <p class="mt-1 text-xs text-slate-400">Pastikan minimal ada 2 destinasi, total bobot 1.00, dan matriks penilaian lengkap.</p>
                </div>
            @endif
        </div>

        {{-- Distribusi Kategori Wisata --}}
        <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-4">
            <div>
                <h2 class="text-base font-bold text-slate-900">Destinasi per Kategori</h2>
                <p class="text-xs text-slate-500">Sebaran alternatif wisata Purwakarta.</p>

                <div class="mt-4 space-y-3">
                    @foreach (\App\Models\Destinasi::KATEGORI_LIST as $kat)
                        @php
                            $jumlah = (int) ($distribusiKategori[$kat] ?? 0);
                            $persen = $totalDestinasi > 0 ? round(($jumlah / $totalDestinasi) * 100) : 0;
                        @endphp
                        <div>
                            <div class="mb-1 flex items-center justify-between text-xs">
                                <span class="font-semibold text-slate-700">{{ $kat }}</span>
                                <span class="font-mono tabular-nums text-slate-500">{{ $jumlah }} ({{ $persen }}%)</span>
                            </div>
                            <div class="h-2 w-full overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-teal-600 transition-all duration-300" style="width: {{ $persen }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            @if ($hasilVikor)
                <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-3.5 text-xs text-slate-600">
                    <p class="font-bold text-slate-800">Ringkasan Solusi</p>
                    <p class="mt-1 leading-relaxed">{{ $hasilVikor['kompromi']['kesimpulan'] }}</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Tabel Mini Top 5 Peringkat --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-2 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Top 5 Peringkat Destinasi Wisata</h2>
                <p class="text-xs text-slate-500">Diurutkan berdasarkan nilai indeks kompromi VIKOR (Q) terkecil.</p>
            </div>
            <a href="{{ route('vikor.index') }}" class="text-xs font-semibold text-teal-700 transition hover:text-teal-800 hover:underline">
                Buka Detail &amp; Export &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Peringkat</th>
                        <th class="px-5 py-3.5 font-semibold">Kode</th>
                        <th class="px-5 py-3.5 font-semibold">Nama Destinasi</th>
                        <th class="px-5 py-3.5 font-semibold">Kategori</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Nilai S</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Nilai R</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Indeks Q</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($top5 as $row)
                        <tr class="transition hover:bg-slate-50/80 {{ $row['peringkat'] === 1 ? 'bg-teal-50/40' : '' }}">
                            <td class="px-5 py-3.5 font-bold">
                                @if ($row['peringkat'] === 1)
                                    <span class="inline-flex items-center rounded-full bg-teal-600 px-2.5 py-0.5 text-xs font-bold text-white">
                                        #1 Terbaik
                                    </span>
                                @else
                                    <span class="font-mono text-slate-600">#{{ $row['peringkat'] }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex rounded-lg bg-slate-100 px-2.5 py-1 font-mono text-xs font-bold text-slate-700">
                                    {{ $row['destinasi']->kode }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 font-semibold text-slate-900">
                                {{ $row['destinasi']->nama }}
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex rounded-full bg-teal-50 px-2.5 py-0.5 text-xs font-semibold text-teal-700">
                                    {{ $row['destinasi']->kategori }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right font-mono text-xs tabular-nums text-slate-600">
                                {{ number_format($row['S'], 4) }}
                            </td>
                            <td class="px-5 py-3.5 text-right font-mono text-xs tabular-nums text-slate-600">
                                {{ number_format($row['R'], 4) }}
                            </td>
                            <td class="px-5 py-3.5 text-right font-mono text-xs font-bold tabular-nums {{ $row['peringkat'] === 1 ? 'text-teal-700' : 'text-slate-900' }}">
                                {{ number_format($row['Q'], 4) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-sm text-slate-400">
                                Belum ada hasil peringkat. Lengkapi data destinasi, kriteria, dan matriks penilaian terlebih dahulu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @push('scripts')
        @if ($hasilVikor && count($chartLabels) > 0)
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                const ctx = document.getElementById('chartVikorQ');
                const labels = @json($chartLabels);
                const values = @json($chartValues);

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Indeks VIKOR (Q)',
                            data: values,
                            backgroundColor: values.map((_, idx) => idx === 0 ? '#0d9488' : '#334155'),
                            borderRadius: 6,
                            minBarLength: 8,
                            barThickness: 20
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: (context) => `Nilai Q: ${Number(context.raw).toFixed(4)}`
                                }
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                max: 1,
                                grid: { color: '#f1f5f9' },
                                title: {
                                    display: true,
                                    text: 'Nilai Q (0 = Paling Optimal, 1 = Paling Rendah)',
                                    color: '#64748b',
                                    font: { size: 11 }
                                }
                            },
                            y: {
                                grid: { display: false },
                                ticks: { color: '#334155', font: { size: 12, weight: '600' } }
                            }
                        }
                    }
                });
            </script>
        @endif
    @endpush

</x-app-layout>

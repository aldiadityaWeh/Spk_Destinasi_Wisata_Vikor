<x-app-layout title="Dashboard">

    @php
        $bobotValid = abs($kesiapan['total_bobot'] - 1.0) <= 0.001;
    @endphp

    {{-- Header Halaman --}}
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Dashboard</h1>
            <p class="mt-0.5 text-sm text-slate-500">
                Ringkasan data destinasi wisata Purwakarta dan hasil pemeringkatan metode VIKOR.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('vikor.index') }}"
                class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 sm:text-sm">
                Perhitungan VIKOR
            </a>
            <a href="{{ route('vikor.hasil') }}"
                class="inline-flex items-center justify-center rounded-xl bg-teal-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-teal-700 sm:text-sm">
                Lihat Hasil
            </a>
        </div>
    </div>

    {{-- 4 Kartu Statistik Seragam --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        {{-- Total Destinasi --}}
        <div class="flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-4">
            <p class="text-xs font-medium text-slate-500">Total Destinasi</p>
            <p class="mt-2 font-mono text-2xl font-bold tabular-nums text-slate-900">
                {{ $totalDestinasi }}
            </p>
            <p class="mt-2 border-t border-slate-100 pt-2 text-xs text-slate-400">
                Alternatif wisata terdaftar
            </p>
        </div>

        {{-- Total Kriteria --}}
        <div class="flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-4">
            <p class="text-xs font-medium text-slate-500">Total Kriteria</p>
            <p class="mt-2 font-mono text-2xl font-bold tabular-nums text-slate-900">
                {{ $totalKriteria }}
            </p>
            <div class="mt-2 flex items-center gap-2 border-t border-slate-100 pt-2 text-xs font-medium">
                <span class="text-emerald-600">{{ $jumlahBenefit }} Benefit</span>
                <span class="text-slate-300">&bull;</span>
                <span class="text-rose-600">{{ $jumlahCost }} Cost</span>
            </div>
        </div>

        {{-- Total Bobot --}}
        <div class="flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-4">
            <p class="text-xs font-medium text-slate-500">Total Bobot (W)</p>
            <p class="mt-2 font-mono text-2xl font-bold tabular-nums {{ $bobotValid ? 'text-teal-700' : 'text-amber-600' }}">
                {{ number_format($kesiapan['total_bobot'], 2) }}
            </p>
            <p class="mt-2 border-t border-slate-100 pt-2 text-xs font-medium {{ $bobotValid ? 'text-teal-600' : 'text-amber-600' }}">
                {{ $bobotValid ? 'Valid (Tepat 1.00)' : 'Belum 1.00' }}
            </p>
        </div>

        {{-- Rekomendasi #1 (Bersih & Senada) --}}
        <div class="flex flex-col justify-between rounded-2xl border border-teal-200/90 border-l-4 border-l-teal-600 bg-white p-4">
            <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-teal-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-teal-600"></span>
                    Rekomendasi 1
                </span>
                @if ($rekomendasi1)
                    <span class="rounded-md bg-teal-50 px-2 py-0.5 font-mono text-[11px] font-bold text-teal-700">
                        {{ $rekomendasi1['destinasi']->kode }}
                    </span>
                @endif
            </div>

            @if ($rekomendasi1)
                <p class="mt-2 line-clamp-2 text-sm font-bold leading-snug text-slate-900" title="{{ $rekomendasi1['destinasi']->nama }}">
                    {{ $rekomendasi1['destinasi']->nama }}
                </p>
                <div class="mt-2 flex items-center justify-between border-t border-slate-100 pt-2">
                    <span class="text-xs text-slate-400">Indeks VIKOR (Q)</span>
                    <span class="font-mono text-xs font-bold tabular-nums text-teal-700">
                        {{ number_format($rekomendasi1['Q'], 4) }}
                    </span>
                </div>
            @else
                <p class="mt-2 text-sm font-semibold text-slate-700">Belum tersedia</p>
                <p class="mt-2 border-t border-slate-100 pt-2 text-xs text-slate-400">
                    Lengkapi data &amp; matriks nilai.
                </p>
            @endif
        </div>
    </div>

    {{-- Konten Utama: Grafik Batang Vertikal (Kiri) & Top 5 Ringkas (Kanan) --}}
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-12">

        {{-- Classic Vertical Bar Chart (Nilai Q) --}}
        <div class="flex flex-col rounded-2xl border border-slate-200/80 bg-white p-5 lg:col-span-7">
            <div class="mb-4">
                <h2 class="text-base font-bold text-slate-900">Grafik Nilai VIKOR (Q)</h2>
                <p class="text-xs text-slate-500">Perbandingan indeks Q tiap destinasi (semakin rendah batang, semakin baik).</p>
            </div>

            @if ($chartLabels->isNotEmpty())
                <div class="relative min-h-[270px] flex-1">
                    <canvas id="vikorColumnChart"></canvas>
                </div>
            @else
                <div class="flex min-h-[240px] flex-1 items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50/70 px-4 text-center text-sm text-slate-400">
                    Grafik akan tampil setelah data destinasi, kriteria, dan matriks penilaian lengkap.
                </div>
            @endif
        </div>

        {{-- Daftar Top 5 Peringkat (Sederhana) --}}
        <div class="flex flex-col rounded-2xl border border-slate-200/80 bg-white p-5 lg:col-span-5">
            <div class="mb-4 flex items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Top 5 Destinasi</h2>
                    <p class="text-xs text-slate-500">Diurutkan berdasarkan nilai Q terkecil.</p>
                </div>
                <a href="{{ route('vikor.hasil') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-800 hover:underline">
                    Selengkapnya &rarr;
                </a>
            </div>

            @if (count($top5) > 0)
                <div class="divide-y divide-slate-100">
                    @foreach ($top5 as $row)
                        <div class="flex items-center justify-between gap-3 py-3 first:pt-1 last:pb-1">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full font-mono text-xs font-bold
                                    {{ $row['peringkat'] === 1 ? 'bg-teal-600 text-white' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $row['peringkat'] }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-slate-900" title="{{ $row['destinasi']->nama }}">
                                        {{ $row['destinasi']->nama }}
                                    </p>
                                    <p class="truncate text-xs text-slate-400">
                                        <span class="font-mono font-semibold text-slate-500">{{ $row['destinasi']->kode }}</span>
                                        &middot; {{ $row['destinasi']->kategori }}
                                    </p>
                                </div>
                            </div>

                            <div class="shrink-0 text-right">
                                <p class="font-mono text-sm font-bold tabular-nums {{ $row['peringkat'] === 1 ? 'text-teal-700' : 'text-slate-800' }}">
                                    {{ number_format($row['Q'], 4) }}
                                </p>
                                <p class="text-[10px] text-slate-400">Nilai Q</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="flex min-h-[240px] flex-1 items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50/70 px-4 text-center text-sm text-slate-400">
                    Belum ada hasil peringkat. Lengkapi data destinasi, kriteria, dan matriks penilaian terlebih dahulu.
                </div>
            @endif
        </div>

    </div>

    {{-- Script Chart.js (Classic Vertical Bar Chart) --}}
    @if ($chartLabels->isNotEmpty())
        @push('scripts')
            <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const canvas = document.getElementById('vikorColumnChart');
                    if (!canvas) return;

                    const rawLabels = @json($chartLabels);
                    const rawValues = @json($chartValues);

                    // Urutkan berdasarkan kode (A1, A2, A3, ...) agar batang tampil berurutan rapi
                    const items = rawLabels.map((label, i) => ({
                        full: label,
                        kode: label.split(' - ')[0],
                        val: Number(rawValues[i])
                    })).sort((a, b) => a.kode.localeCompare(b.kode, undefined, { numeric: true }));

                    new Chart(canvas.getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: items.map(item => item.kode),
                            datasets: [{
                                label: 'Nilai Q',
                                data: items.map(item => item.val),
                                // Ganti '#0d9488' menjadi '#4472c4' jika ingin warna biru persis seperti contoh
                                backgroundColor: '#0d9488',
                                hoverBackgroundColor: '#0f766e',
                                borderRadius: 0,
                                barPercentage: 0.45,
                                categoryPercentage: 0.8,
                                maxBarThickness: 28,
                                minBarLength: 4 // Agar nilai Q = 0.0000 tetap terlihat tipis di garis bawah
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    backgroundColor: '#0f172a',
                                    padding: 10,
                                    cornerRadius: 6,
                                    displayColors: false,
                                    callbacks: {
                                        title: (ctx) => items[ctx[0].dataIndex].full,
                                        label: (ctx) => 'Nilai Q: ' + Number(ctx.parsed.y).toFixed(4)
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    border: { color: '#cbd5e1' },
                                    grid: { display: false },
                                    ticks: {
                                        color: '#475569',
                                        font: { size: 11, weight: '600' }
                                    }
                                },
                                y: {
                                    beginAtZero: true,
                                    max: 1,
                                    border: { display: false },
                                    grid: {
                                        color: '#e2e8f0',
                                        lineWidth: 1
                                    },
                                    ticks: {
                                        stepSize: 0.2,
                                        padding: 8,
                                        color: '#64748b',
                                        font: { size: 11 },
                                        callback: (val) => val.toFixed(1)
                                    }
                                }
                            }
                        }
                    });
                });
            </script>
        @endpush
    @endif

</x-app-layout>

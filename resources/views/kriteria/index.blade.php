<x-app-layout title="Kriteria & Bobot">

    @php
        $search     = $search ?? request('search', '');
        $bobotPas   = abs($totalBobot - 1.0) <= 0.001;
        $bobotLebih = $totalBobot > 1.001;
        $persenW    = round($totalBobot * 100);
    @endphp

    {{-- Header Halaman --}}
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Kriteria &amp; Bobot Penilaian</h1>
            <p class="mt-0.5 text-sm text-slate-500">
                Atur kriteria penilaian beserta bobot.
            </p>
        </div>
        <a href="{{ route('kriteria.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Kriteria</span>
        </a>
    </div>

    {{-- Baris Toolbar: Kiri (Info W, Skala Bobot, Normalisasi) | Kanan (Pencarian) --}}
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

        {{-- Info Kompak W, Keterangan Skala & Tombol Normalisasi (Sejajar) --}}
        <div class="flex flex-wrap items-center gap-2.5">
            {{-- Status Total W --}}
            <div class="inline-flex h-10 items-center gap-2 rounded-xl border px-3.5 text-xs font-semibold shadow-sm {{ $bobotPas ? 'border-teal-200 bg-teal-50 text-teal-800' : ($bobotLebih ? 'border-rose-200 bg-rose-50 text-rose-800' : 'border-amber-200 bg-amber-50 text-amber-800') }}">
                <span class="h-2 w-2 rounded-full {{ $bobotPas ? 'bg-teal-600' : ($bobotLebih ? 'bg-rose-600' : 'bg-amber-500') }}"></span>
                <span>
                    W : <strong class="font-mono text-sm">{{ number_format($totalBobot, 2) }}</strong>
                    <span class="font-mono">({{ $persenW }}%)</span>
                </span>
            </div>

            {{-- Vektor Bobot Dinamis (Isi Bobot C1..Cn) --}}
            @php
                $vektorW = $daftarBobot
                    ?? $kriterias->map(fn ($k) => number_format((float) $k->bobot, 2, '.', ''))->implode(', ');
            @endphp
            <div class="inline-flex min-h-10 items-center rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs text-slate-700 shadow-sm sm:text-[13px]">
                <span class="font-mono font-semibold">
                    W = ({{ $vektorW !== '' ? $vektorW : '-' }})
                </span>
            </div>

            {{-- Tombol Normalisasi (muncul jika total != 1.00) --}}
            @if (! $bobotPas && $totalBobot > 0)
                <form method="POST" action="{{ route('kriteria.normalisasi') }}"
                    onsubmit="return confirm('Sesuaikan seluruh bobot kriteria secara proporsional agar totalnya tepat 1.00?');">
                    @csrf
                    <button type="submit"
                        class="inline-flex h-10 cursor-pointer items-center gap-1.5 rounded-xl bg-[#0d1526] px-3.5 text-xs font-semibold text-white shadow-sm transition hover:bg-slate-800">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>Normalisasi ke 1.00</span>
                    </button>
                </form>
            @endif
        </div>

        {{-- Pencarian Kompak di Kanan --}}
        <form method="GET" action="{{ route('kriteria.index') }}" class="relative w-full sm:w-72">
            <button type="submit" title="Cari"
                class="absolute inset-y-0 left-0 flex cursor-pointer items-center pl-3.5 text-slate-400 transition hover:text-teal-600">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </button>

            <input type="text" name="search" value="{{ $search }}"
                placeholder="Cari..."
                class="h-10 w-full rounded-xl border border-slate-300 bg-white pl-10 {{ filled($search) ? 'pr-9' : 'pr-3.5' }} text-sm text-slate-900 shadow-sm outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20">

            @if (filled($search))
                <a href="{{ route('kriteria.index') }}" title="Reset pencarian"
                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 transition hover:text-rose-600">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </a>
            @endif
        </form>
    </div>

    {{-- Tabel Data Kriteria --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Kode</th>
                        <th class="px-5 py-3.5 font-semibold">Nama Kriteria</th>
                        <th class="px-5 py-3.5 font-semibold">Tipe Atribut</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Bobot (W)</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($kriterias as $item)
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="px-5 py-3.5">
                                <span class="inline-flex rounded-lg bg-slate-100 px-2.5 py-1 font-mono text-xs font-bold text-slate-700">
                                    {{ $item->kode }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 font-semibold text-slate-900">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span>{{ $item->nama }}</span>
                                    @if ($item->sub_kriterias_count > 0)
                                        <span class="inline-flex items-center rounded-full border border-teal-200 bg-teal-50 px-2 py-0.5 text-[11px] font-semibold text-teal-700">
                                            Skala 1–5
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                @if ($item->tipe === 'benefit')
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                                        &uarr; Benefit
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-semibold text-rose-700">
                                        &darr; Cost
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right font-mono text-sm font-semibold text-slate-800">
                                {{ number_format((float) $item->bobot, 2) }}
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    {{-- Tombol Edit (Solid Amber) --}}
                                    <a href="{{ route('kriteria.edit', $item) }}" title="Edit Kriteria"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-amber-500 px-2.5 py-1.5 text-xs font-semibold text-white shadow-sm transition hover:bg-amber-600">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                        <span>Edit</span>
                                    </a>

                                    {{-- Tombol Hapus (Solid Merah/Rose) --}}
                                    <form method="POST" action="{{ route('kriteria.destroy', $item) }}"
                                        data-confirm-title="Hapus Data Kriteria"
                                        data-confirm="Apakah Anda yakin?"
                                        data-confirm-ok="Ya">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus Kriteria"
                                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-rose-600 px-2.5 py-1.5 text-xs font-semibold text-white shadow-sm transition hover:bg-rose-700">
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-slate-400">
                                {{ filled($search) ? 'Data kriteria tidak ditemukan untuk kata kunci tersebut.' : 'Belum ada data kriteria. Klik Tambah Kriteria untuk memulai.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($kriterias->isNotEmpty())
                    <tfoot class="border-t-2 border-slate-200 bg-slate-50 font-bold text-slate-800">
                        <tr>
                            <td colspan="3" class="px-5 py-3.5 text-right text-xs uppercase tracking-wider text-slate-500">
                                Total Bobot (W)
                            </td>
                            <td class="px-5 py-3.5 text-right font-mono text-sm {{ $bobotPas ? 'text-teal-700' : 'text-rose-700' }}">
                                {{ number_format($totalBobot, 2) }}
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

</x-app-layout>

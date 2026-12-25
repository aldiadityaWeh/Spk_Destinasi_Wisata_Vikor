<x-app-layout title="Edit Kriteria">

    @php
        $bobotLain       = round($totalBobot - (float) $kriteria->bobot, 2);
        $saranBobot      = round(1.0 - $bobotLain, 2);
        $adaOldInput     = old('_token') !== null;
        $pakaiSkalaAktif = $adaOldInput
            ? (bool) old('pakai_skala', false)
            : (bool) ($pakaiSkala ?? false);

        $skalaDefault = [
            1 => 'Sangat Kurang',
            2 => 'Kurang',
            3 => 'Cukup',
            4 => 'Baik',
            5 => 'Sangat Baik',
        ];
    @endphp

    <div class="mx-auto max-w-2xl">
        {{-- Header & Tombol Kembali --}}
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit Kriteria</h1>
                <p class="mt-0.5 text-sm text-slate-500">
                    Perbarui atribut, bobot, atau skala untuk
                    <span class="rounded bg-slate-200 px-1.5 py-0.5 font-mono text-xs font-bold text-slate-800">{{ $kriteria->kode }}</span>
                    &mdash; <strong>{{ $kriteria->nama }}</strong>.
                </p>
            </div>
            <a href="{{ route('kriteria.index') }}"
                class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                Kembali
            </a>
        </div>

        {{-- Info Bobot Saat Ini --}}
        <div class="mb-5 flex flex-col gap-1 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-xs text-slate-600 sm:flex-row sm:items-center sm:justify-between">
            <span>Total bobot kriteria lain: <strong class="font-mono text-slate-900">{{ number_format($bobotLain, 2) }}</strong></span>
            <span>
                Agar pas 1.00, kriteria ini perlu bobot:
                <strong class="font-mono text-teal-700">{{ number_format(max(0, $saranBobot), 2) }}</strong>
            </span>
        </div>

        {{-- Kartu Form --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-7">
            <form method="POST" action="{{ route('kriteria.update', $kriteria) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="nama" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Nama Kriteria <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $kriteria->nama) }}" required maxlength="100"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20">
                    @error('nama')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="tipe" class="mb-1.5 block text-xs font-semibold text-slate-700">
                            Tipe Atribut <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <select id="tipe" name="tipe" required
                                class="w-full cursor-pointer appearance-none rounded-xl border border-slate-300 bg-white py-2.5 pl-3.5 pr-9 text-sm text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20">
                                <option value="benefit" @selected(old('tipe', $kriteria->tipe) === 'benefit')>Benefit (Semakin besar semakin baik)</option>
                                <option value="cost" @selected(old('tipe', $kriteria->tipe) === 'cost')>Cost (Semakin kecil semakin baik)</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-slate-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                        @error('tipe')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="bobot" class="mb-1.5 block text-xs font-semibold text-slate-700">
                            Bobot (W) <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" inputmode="decimal" id="bobot" name="bobot"
                            value="{{ old('bobot', number_format((float) $kriteria->bobot, 2, '.', '')) }}" required
                            placeholder="Contoh: 0.20"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 font-mono text-sm text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20">
                        <p class="mt-1 text-[11px] text-slate-400">Rentang 0.01 sampai 1.00.</p>
                        @error('bobot')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Toggle Skala Penilaian Statis 1-5 + Keterangan Opsional --}}
                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-slate-800 sm:text-sm">Skala Penilaian (1–5)</span>
                            </div>
                            <p class="mt-0.5 text-xs text-slate-500">
                                Aktifkan untuk menggunakan kategori standar 1–5.
                            </p>
                        </div>

                        <label for="pakai_skala" class="relative inline-flex cursor-pointer items-center">
                            <input type="checkbox" id="pakai_skala" name="pakai_skala" value="1"
                                @checked($pakaiSkalaAktif)
                                class="peer sr-only">
                            <div class="h-6 w-11 rounded-full bg-slate-300 transition peer-checked:bg-teal-600 peer-focus:ring-2 peer-focus:ring-teal-500/30 after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow-sm after:transition-all after:content-[''] peer-checked:after:translate-x-5"></div>
                        </label>
                    </div>

                    {{-- Kategori Statis 1-5 (Terkunci) + Input Keterangan Opsional --}}
                    <div id="info-skala-default" class="{{ $pakaiSkalaAktif ? '' : 'hidden' }} mt-4 space-y-2 border-t border-slate-200 pt-4">
                        <p class="text-[11px] font-semibold text-slate-500">
                            Kategori 1–5 bersifat tetap; Anda dapat menambahkan atau mengubah keterangan indikator secara opsional:
                        </p>

                        @foreach ($skalaDefault as $skor => $label)
                            @php
                                $nilaiKet = old("keterangan.{$skor}", $keteranganLama[$skor] ?? '');
                            @endphp
                            <div class="grid grid-cols-1 items-center gap-2 sm:grid-cols-12">
                                <div class="flex h-10 items-center gap-2 rounded-xl border border-slate-200 bg-slate-100/80 px-3 sm:col-span-4">
                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-teal-600 font-mono text-xs font-bold text-white">
                                        {{ $skor }}
                                    </span>
                                    <span class="truncate text-xs font-semibold text-slate-800">{{ $label }}</span>
                                </div>

                                <div class="sm:col-span-8">
                                    <input type="text"
                                        name="keterangan[{{ $skor }}]"
                                        value="{{ $nilaiKet }}"
                                        maxlength="255"
                                        placeholder="Tambahkan keterangan untuk {{ $label }} (opsional)"
                                        data-skala-ket
                                        class="h-10 w-full rounded-xl border border-slate-300 bg-white px-3 text-xs text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20 sm:text-sm">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-4">
                    <a href="{{ route('kriteria.index') }}"
                        class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Batal
                    </a>
                    <button type="submit"
                        class="cursor-pointer rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggle = document.getElementById('pakai_skala');
            const infoDefault = document.getElementById('info-skala-default');
            const statusText = document.getElementById('status-skala-text');
            const ketInputs = infoDefault.querySelectorAll('input[data-skala-ket]');

            function syncSkala() {
                const aktif = toggle.checked;
                infoDefault.classList.toggle('hidden', !aktif);
                statusText.textContent = aktif ? 'Aktif (Skala 1–5)' : 'Nonaktif (Angka Bebas)';
                statusText.className = aktif
                    ? 'rounded-full bg-teal-100 px-2.5 py-0.5 text-[11px] font-semibold text-teal-800'
                    : 'rounded-full bg-slate-200 px-2.5 py-0.5 text-[11px] font-semibold text-slate-600';

                ketInputs.forEach((input) => {
                    input.disabled = !aktif;
                });
            }

            toggle.addEventListener('change', syncSkala);
            syncSkala();
        });
    </script>

</x-app-layout>

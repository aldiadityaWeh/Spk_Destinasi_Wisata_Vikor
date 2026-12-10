<x-app-layout title="Edit Kriteria">

    <div class="mx-auto max-w-2xl">
        {{-- Header & Tombol Kembali --}}
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit Kriteria</h1>
                <p class="mt-0.5 text-sm text-slate-500">
                    Perbarui atribut atau bobot untuk
                    <span class="rounded bg-slate-200 px-1.5 py-0.5 font-mono text-xs font-bold text-slate-800">{{ $kriteria->kode }}</span>
                    &mdash; <strong>{{ $kriteria->nama }}</strong>.
                </p>
            </div>
            <a href="{{ route('kriteria.index') }}"
                class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                &larr; Kembali
            </a>
        </div>

        {{-- Info Bobot Saat Ini --}}
        @php
            $bobotLain  = round($totalBobot - (float) $kriteria->bobot, 2);
            $saranBobot = round(1.0 - $bobotLain, 2);
        @endphp
        <div class="mb-5 flex flex-col gap-1 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-xs text-slate-600 sm:flex-row sm:items-center sm:justify-between">
            <span>Total bobot kriteria lain: <strong class="font-mono text-slate-900">{{ number_format($bobotLain, 2) }}</strong></span>
            <span>
                Agar pas 1.00, kriteria ini perlu bobot:
                <strong class="font-mono text-teal-700">{{ number_format(max(0, $saranBobot), 2) }}</strong>
            </span>
        </div>

        {{-- Kartu Form (Tanpa Input Kode) --}}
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
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="tipe" class="mb-1.5 block text-xs font-semibold text-slate-700">
                            Tipe Atribut <span class="text-rose-500">*</span>
                        </label>
                        <select id="tipe" name="tipe" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20">
                            <option value="benefit" @selected(old('tipe', $kriteria->tipe) === 'benefit')>Benefit (Semakin besar semakin baik)</option>
                            <option value="cost" @selected(old('tipe', $kriteria->tipe) === 'cost')>Cost (Semakin kecil semakin baik)</option>
                        </select>
                    </div>

                    <div>
                        <label for="bobot" class="mb-1.5 block text-xs font-semibold text-slate-700">
                            Bobot (W) <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" inputmode="decimal" id="bobot" name="bobot" value="{{ old('bobot', number_format((float) $kriteria->bobot, 2, '.', '')) }}" required
                            placeholder="Contoh: 0.20"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 font-mono text-sm text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20">
                        <p class="mt-1 text-[11px] text-slate-400">Rentang 0.01 (1%) sampai 1.00 (100%). Pastikan total seluruh kriteria = 1.00.</p>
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

</x-app-layout>

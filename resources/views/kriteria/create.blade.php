<x-app-layout title="Tambah Kriteria">

    <div class="mx-auto max-w-2xl">
        {{-- Header & Tombol Kembali --}}
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Tambah Kriteria</h1>
                <p class="mt-0.5 text-sm text-slate-500">
                    Kode kriteria
                    <span class="rounded bg-slate-200 px-1.5 py-0.5 font-mono text-xs font-bold text-slate-800">{{ $kodeBerikutnya }}</span>.
                </p>
            </div>
            <a href="{{ route('kriteria.index') }}"
                class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                &larr; Kembali
            </a>
        </div>

        {{-- Info Sisa Bobot --}}
        <div class="mb-5 flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-xs text-slate-600">
            <span>Total bobot saat ini: <strong class="font-mono text-slate-900">{{ number_format($totalBobot, 2) }}</strong></span>
            <span>
                Sisa kuota menuju 1.00:
                <strong class="font-mono {{ $sisaBobot >= 0 ? 'text-teal-700' : 'text-rose-600' }}">
                    {{ number_format($sisaBobot, 2) }}
                </strong>
            </span>
        </div>

        {{-- Kartu Form (Tanpa Input Kode) --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-7">
            <form method="POST" action="{{ route('kriteria.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="nama" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Nama Kriteria <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required autofocus maxlength="100"
                        placeholder="Masukan Kriteria"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20">
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="tipe" class="mb-1.5 block text-xs font-semibold text-slate-700">
                            Tipe Atribut <span class="text-rose-500">*</span>
                        </label>
                        <select id="tipe" name="tipe" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20">
                            <option value="">-- Pilih Tipe --</option>
                            <option value="benefit" @selected(old('tipe') === 'benefit')>Benefit (Semakin besar semakin baik)</option>
                            <option value="cost" @selected(old('tipe') === 'cost')>Cost (Semakin kecil semakin baik)</option>
                        </select>
                    </div>

                    <div>
                        <label for="bobot" class="mb-1.5 block text-xs font-semibold text-slate-700">
                            Bobot (W) <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" inputmode="decimal" id="bobot" name="bobot" value="{{ old('bobot') }}" required
                            placeholder="Masukan Bobot"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 font-mono text-sm text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20">
                        <p class="mt-1 text-[11px] text-slate-400">Rentang bobot 0.01 sampai 1.00 persen.</p>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-4">
                    <a href="{{ route('kriteria.index') }}"
                        class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Batal
                    </a>
                    <button type="submit"
                        class="cursor-pointer rounded-xl bg-teal-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700">
                        Simpan Kriteria
                    </button>
                </div>
            </form>
        </div>
    </div>

</x-app-layout>

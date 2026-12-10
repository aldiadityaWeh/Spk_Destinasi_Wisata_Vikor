<x-app-layout title="Edit Destinasi">

    <div class="mx-auto max-w-2xl">
        {{-- Header & Tombol Kembali --}}
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Edit Destinasi</h1>
                <p class="mt-0.5 text-sm text-slate-500">
                    Perbarui informasi untuk
                    <span class="rounded bg-slate-200 px-1.5 py-0.5 font-mono text-xs font-bold text-slate-800">{{ $destinasi->kode }}</span>
                    &mdash; <strong>{{ $destinasi->nama }}</strong>.
                </p>
            </div>
            <a href="{{ route('destinasi.index') }}"
                class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                &larr; Kembali
            </a>
        </div>

        {{-- Kartu Form (Tanpa Input Kode) --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-7">
            <form method="POST" action="{{ route('destinasi.update', $destinasi) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="nama" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Nama Destinasi <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $destinasi->nama) }}" required maxlength="150"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20">
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="kategori" class="mb-1.5 block text-xs font-semibold text-slate-700">
                            Kategori Wisata <span class="text-rose-500">*</span>
                        </label>
                        <select id="kategori" name="kategori" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20">
                            @foreach ($kategoriList as $kat)
                                <option value="{{ $kat }}" @selected(old('kategori', $destinasi->kategori) === $kat)>{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="lokasi" class="mb-1.5 block text-xs font-semibold text-slate-700">
                            Lokasi / Kecamatan
                        </label>
                        <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', $destinasi->lokasi) }}" maxlength="255"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20">
                    </div>
                </div>

                <div>
                    <label for="keterangan" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Keterangan Singkat
                    </label>
                    <textarea id="keterangan" name="keterangan" rows="3"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20">{{ old('keterangan', $destinasi->keterangan) }}</textarea>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-4">
                    <a href="{{ route('destinasi.index') }}"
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

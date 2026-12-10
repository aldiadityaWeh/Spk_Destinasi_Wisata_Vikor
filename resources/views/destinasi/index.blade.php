<x-app-layout title="Data Destinasi">

    {{-- Header Halaman --}}
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Data Destinasi Wisata</h1>
            <p class="mt-0.5 text-sm text-slate-500">
                Kelola daftar alternatif destinasi wisata Purwakarta.
            </p>
        </div>
        <a href="{{ route('destinasi.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Destinasi</span>
        </a>
    </div>

    {{-- Pencarian Kompak di Kanan --}}
    <div class="mb-4 flex justify-end">
        <form method="GET" action="{{ route('destinasi.index') }}" class="relative w-full sm:w-72">
            <button type="submit" title="Cari"
                class="absolute inset-y-0 left-0 flex cursor-pointer items-center pl-3.5 text-slate-400 transition hover:text-teal-600">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </button>

            <input type="text" name="search" value="{{ $search }}"
                placeholder="Cari..."
                class="w-full rounded-xl border border-slate-300 bg-white py-2 pl-10 {{ filled($search) ? 'pr-9' : 'pr-3.5' }} text-sm text-slate-900 shadow-sm outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20">

            @if (filled($search))
                <a href="{{ route('destinasi.index') }}" title="Reset pencarian"
                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 transition hover:text-rose-600">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </a>
            @endif
        </form>
    </div>

    {{-- Tabel Data Destinasi --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Kode</th>
                        <th class="px-5 py-3.5 font-semibold">Nama Destinasi</th>
                        <th class="px-5 py-3.5 font-semibold">Kategori</th>
                        <th class="px-5 py-3.5 font-semibold">Lokasi</th>
                        <th class="px-5 py-3.5 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($destinasis as $item)
                        <tr class="transition hover:bg-slate-50/80">
                            <td class="px-5 py-3.5">
                                <span class="inline-flex rounded-lg bg-slate-100 px-2.5 py-1 font-mono text-xs font-bold text-slate-700">
                                    {{ $item->kode }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-slate-900">{{ $item->nama }}</p>
                                @if ($item->keterangan)
                                    <p class="mt-0.5 line-clamp-1 text-xs text-slate-500">{{ $item->keterangan }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex rounded-full bg-teal-50 px-2.5 py-0.5 text-xs font-semibold text-teal-700">
                                    {{ $item->kategori }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-600">
                                {{ $item->lokasi ?: '-' }}
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    {{-- Tombol Edit (Solid Amber) --}}
                                    <a href="{{ route('destinasi.edit', $item) }}" title="Edit Destinasi"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-amber-500 px-2.5 py-1.5 text-xs font-semibold text-white shadow-sm transition hover:bg-amber-600">
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                        <span>Edit</span>
                                    </a>

                                    {{-- Tombol Hapus (Solid Merah/Rose) --}}
                                    <form method="POST" action="{{ route('destinasi.destroy', $item) }}"
                                        data-confirm-title="Hapus Data Destinasi"
                                        data-confirm="Apakah Anda yakin?"
                                        data-confirm-ok="Ya">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus Destinasi"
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
                                Belum ada data destinasi yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</x-app-layout>

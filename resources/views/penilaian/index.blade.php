<x-app-layout title="Matriks Penilaian">

    @php
        $totalSel  = $destinasis->count() * $kriterias->count();
        $selTerisi = 0;

        foreach ($destinasis as $d) {
            foreach ($kriterias as $k) {
                $val = $matriks[$d->id][$k->id] ?? null;
                if ($val !== null && $val !== '') {
                    $selTerisi++;
                }
            }
        }

        $matriksLengkap   = $totalSel > 0 && $selTerisi === $totalSel;
        $totalBobot       = round((float) $kriterias->sum('bobot'), 4);
        $bobotValid       = $kriterias->isEmpty() || abs($totalBobot - 1.0) <= 0.001;
        $selisihBobot     = abs(1.0 - $totalBobot);
        $kriteriaBerskala = $kriterias->filter(fn ($k) => $k->subKriterias->isNotEmpty());
    @endphp

    {{-- Header Halaman Ringkas --}}
    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
        <div>
            <h1 class="text-xl font-bold tracking-tight text-slate-900">Matriks Penilaian</h1>
            <p class="text-xs text-slate-500">
                Masukkan nilai kinerja setiap destinasi wisata pada masing-masing kriteria.
            </p>
        </div>
    </div>

    {{-- Peringatan Jika Total Bobot Kriteria Tidak Tepat 1.00 --}}
    @if (! $bobotValid)
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-amber-200 bg-amber-50/90 px-4 py-3 text-xs text-amber-900 shadow-sm sm:text-sm">
            <div>
                <p class="font-bold">
                    Total bobot kriteria saat ini {{ number_format($totalBobot, 2) }} (harus tepat 1.00)
                </p>
                <p class="mt-0.5 text-xs text-amber-800">
                    Bobot {{ $totalBobot > 1.0 ? 'kelebihan' : 'kurang' }}
                    <strong class="font-mono">{{ number_format($selisihBobot, 2) }}</strong>.
                    Anda tetap bisa mengisi dan menyimpan matriks, tetapi perhitungan VIKOR baru bisa dijalankan setelah total bobot tepat <strong>1.00</strong>.
                </p>
            </div>
            <a href="{{ route('kriteria.index') }}"
                class="inline-flex shrink-0 items-center rounded-xl border border-amber-300 bg-white px-3.5 py-2 text-xs font-semibold text-amber-900 shadow-sm transition hover:bg-amber-100">
                Perbaiki Bobot &rarr;
            </a>
        </div>
    @endif

    {{-- Kondisi Jika Destinasi atau Kriteria Masih Kosong --}}
    @if ($destinasis->isEmpty() || $kriterias->isEmpty())
        <div class="rounded-2xl border border-amber-200 bg-amber-50/90 p-6 text-center shadow-sm">
            <h2 class="text-base font-bold text-amber-900">Matriks Belum Dapat Dibentuk</h2>
            <p class="mt-1 text-sm text-amber-800">
                Anda memerlukan minimal data <strong>Destinasi</strong> dan <strong>Kriteria</strong> terlebih dahulu sebelum mengisi nilai matriks.
            </p>
            <div class="mt-4 flex flex-wrap items-center justify-center gap-3">
                @if ($destinasis->isEmpty())
                    <a href="{{ route('destinasi.create') }}"
                        class="rounded-xl bg-teal-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700">
                        + Tambah Destinasi
                    </a>
                @endif
                @if ($kriterias->isEmpty())
                    <a href="{{ route('kriteria.create') }}"
                        class="rounded-xl bg-teal-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700">
                        + Tambah Kriteria
                    </a>
                @endif
            </div>
        </div>
    @else
        {{-- Form Tabel Matriks Penilaian --}}
        <form method="POST" action="{{ route('penilaian.store') }}">
            @csrf

            <div class="w-full rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="p-3">
                    <table class="w-full table-fixed border-separate border-spacing-0 text-left text-xs sm:text-sm">
                        <thead>
                            {{-- Baris Luar Matriks: Label Cost / Benefit & Bobot di Atas Tiap Kolom --}}
                            <tr>
                                <th class="w-12 bg-white pb-1.5"></th>
                                <th class="w-44 bg-white pb-1.5 lg:w-52"></th>
                                @foreach ($kriterias as $kriteria)
                                    <th class="bg-white px-1 pb-1.5 text-center align-bottom">
                                        <div class="inline-flex flex-wrap items-center justify-center gap-1 rounded-full border px-2 py-0.5 text-[11px] font-semibold leading-tight {{ $kriteria->tipe === 'benefit' ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                                            <span>{{ ucfirst($kriteria->tipe) }}</span>
                                            <span class="opacity-40">&bull;</span>
                                            <span class="font-mono tabular-nums">{{ number_format((float) $kriteria->bobot, 2) }}</span>
                                        </div>
                                    </th>
                                @endforeach
                            </tr>

                            {{-- Baris Header Utama Matriks --}}
                            <tr>
                                <th class="w-12 rounded-tl-xl border-y border-l border-r border-teal-600 bg-teal-700 px-2 py-2.5 text-center align-middle text-xs font-bold uppercase tracking-wider text-white sm:text-sm">
                                    A
                                </th>
                                <th class="w-44 border-y border-r border-teal-600 bg-teal-700 px-3 py-2.5 text-left align-middle text-xs font-bold uppercase tracking-wider text-white sm:text-sm lg:w-52">
                                    Alternatif
                                </th>
                                @foreach ($kriterias as $kriteria)
                                    @php
                                        $namaBersih = trim(preg_replace('/\s*\([^)]*\)/', '', $kriteria->nama));
                                        $punyaSkala = $kriteria->subKriterias->isNotEmpty();
                                    @endphp
                                    <th class="border-y border-r border-teal-600 bg-teal-700 px-2 py-2.5 text-center align-middle {{ $loop->last ? 'rounded-tr-xl' : '' }}">
                                        <div class="flex flex-col items-center justify-center gap-0.5">
                                            <span class="rounded bg-white/15 px-2 py-0.5 font-mono text-xs font-extrabold tracking-wide text-white sm:text-sm">
                                                {{ $kriteria->kode }}
                                            </span>
                                            <span class="break-words text-xs font-bold leading-tight text-teal-50 sm:text-sm" title="{{ $kriteria->nama }}">
                                                {{ $namaBersih }}
                                            </span>
                                            @if ($punyaSkala)
                                                <span class="text-[10px] font-medium text-teal-100/90">
                                                    Skala 1–5
                                                </span>
                                            @endif
                                        </div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($destinasis as $destinasi)
                                @php
                                    $barisTerakhir = $loop->last;
                                @endphp
                                <tr class="group">
                                    {{-- Kolom 1: Kode Alternatif --}}
                                    <td class="border-b border-l border-r border-slate-300 bg-white px-2 py-1.5 text-center align-middle font-mono text-xs font-bold text-teal-800 group-even:bg-slate-50 group-hover:bg-teal-50/70 sm:text-sm {{ $barisTerakhir ? 'rounded-bl-xl' : '' }}">
                                        {{ $destinasi->kode }}
                                    </td>

                                    {{-- Kolom 2: Nama Alternatif & Kategori --}}
                                    <td class="border-b border-r border-slate-300 bg-white px-3 py-1.5 align-middle group-even:bg-slate-50 group-hover:bg-teal-50/70">
                                        <p class="truncate text-xs font-semibold leading-tight text-slate-900 sm:text-sm" title="{{ $destinasi->nama }}">
                                            {{ $destinasi->nama }}
                                        </p>
                                        <p class="truncate text-[10px] leading-tight text-slate-500">
                                            {{ $destinasi->kategori }}
                                        </p>
                                    </td>

                                    {{-- Kolom Input Nilai per Kriteria (Otomatis Custom Dropdown Jika Punya Sub-Kriteria) --}}
                                    @foreach ($kriterias as $kriteria)
                                        @php
                                            $fieldKey      = "nilai.{$destinasi->id}.{$kriteria->id}";
                                            $nilaiSel      = old($fieldKey, $matriks[$destinasi->id][$kriteria->id] ?? '');
                                            $kosong        = $nilaiSel === '' || $nilaiSel === null;
                                            $punyaSkala    = $kriteria->subKriterias->isNotEmpty();
                                            $subTerpilih   = ($punyaSkala && ! $kosong)
                                                ? $kriteria->subKriterias->first(
                                                    fn ($sub) => abs((float) $nilaiSel - (float) $sub->nilai) < 0.0001
                                                )
                                                : null;
                                            $adaCocok      = $subTerpilih !== null;
                                            $nilaiTerpilih = $subTerpilih
                                                ? rtrim(rtrim(number_format((float) $subTerpilih->nilai, 2, '.', ''), '0'), '.')
                                                : null;
                                            $labelTerpilih = $subTerpilih?->nama_kategori;
                                            $perluIsi      = $punyaSkala ? ! $adaCocok : $kosong;
                                            $inputStyle    = $errors->has($fieldKey)
                                                ? 'border-rose-400 bg-rose-50 text-rose-900'
                                                : ($perluIsi
                                                    ? 'border-amber-300 bg-amber-50/80 text-slate-900 hover:border-amber-400'
                                                    : 'border-slate-300 bg-white text-slate-900 hover:border-teal-400');
                                        @endphp
                                        <td class="border-b border-r border-slate-300 bg-white px-2 py-1.5 text-center align-middle group-even:bg-slate-50/70 group-hover:bg-teal-50/40 {{ $barisTerakhir && $loop->last ? 'rounded-br-xl' : '' }}">
                                            @if ($punyaSkala)
                                                <div class="relative text-left" data-skala-dropdown>
                                                    {{-- Select Asli Tersembunyi (untuk Submit & Validasi HTML5) --}}
                                                    <select
                                                        name="nilai[{{ $destinasi->id }}][{{ $kriteria->id }}]"
                                                        required
                                                        tabindex="-1"
                                                        aria-hidden="true"
                                                        data-skala-select
                                                        class="pointer-events-none absolute inset-0 h-full w-full opacity-0">
                                                        <option value="" @selected(! $adaCocok)></option>
                                                        @foreach ($kriteria->subKriterias as $sub)
                                                            @php
                                                                $nilaiOpsi = rtrim(rtrim(number_format((float) $sub->nilai, 2, '.', ''), '0'), '.');
                                                            @endphp
                                                            <option value="{{ $nilaiOpsi }}" @selected($adaCocok && $nilaiTerpilih === $nilaiOpsi)>
                                                                {{ $nilaiOpsi }} - {{ $sub->nama_kategori }}
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                    {{-- Tombol Trigger Dropdown --}}
                                                    <button
                                                        type="button"
                                                        data-skala-trigger
                                                        aria-haspopup="listbox"
                                                        aria-expanded="false"
                                                        aria-label="Kategori {{ $destinasi->nama }} untuk {{ $kriteria->nama }}"
                                                        class="relative z-10 flex h-9 w-full min-w-0 cursor-pointer items-center justify-between gap-1.5 rounded-lg border px-2 text-xs outline-none transition focus:border-teal-600 focus:bg-white focus:ring-2 focus:ring-teal-500/20 sm:text-[13px] {{ $inputStyle }}">
                                                        <span class="flex min-w-0 items-center gap-1.5 truncate">
                                                            <span data-skala-badge
                                                                class="{{ $adaCocok ? 'inline-flex' : 'hidden' }} h-5 min-w-5 shrink-0 items-center justify-center rounded-md bg-teal-50 px-1 font-mono text-[11px] font-bold text-teal-700 ring-1 ring-inset ring-teal-200/80">
                                                                {{ $nilaiTerpilih }}
                                                            </span>
                                                            <span data-skala-label
                                                                class="truncate {{ $adaCocok ? 'font-medium text-slate-800' : 'text-slate-400' }}">
                                                                {{ $adaCocok ? $labelTerpilih : 'Pilih skala...' }}
                                                            </span>
                                                        </span>
                                                        <svg data-skala-chevron class="h-3.5 w-3.5 shrink-0 text-slate-400 transition-transform duration-150"
                                                            fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                                        </svg>
                                                    </button>

                                                    {{-- Menu Pilihan Opsi (Custom Tailwind) --}}
                                                    <div data-skala-menu
                                                        role="listbox"
                                                        class="absolute {{ $loop->last ? 'right-0' : 'left-0' }} top-full z-40 mt-1.5 hidden w-52 min-w-full rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg ring-1 ring-slate-900/5">
                                                        @foreach ($kriteria->subKriterias as $sub)
                                                            @php
                                                                $nilaiOpsi = rtrim(rtrim(number_format((float) $sub->nilai, 2, '.', ''), '0'), '.');
                                                                $terpilih  = $adaCocok && $nilaiTerpilih === $nilaiOpsi;
                                                            @endphp
                                                            <button
                                                                type="button"
                                                                role="option"
                                                                aria-selected="{{ $terpilih ? 'true' : 'false' }}"
                                                                title="{{ $sub->keterangan ?: $sub->nama_kategori }}"
                                                                data-skala-option
                                                                data-value="{{ $nilaiOpsi }}"
                                                                data-label="{{ $sub->nama_kategori }}"
                                                                class="flex w-full cursor-pointer items-center justify-between gap-2 rounded-lg px-2 py-1.5 text-left text-xs transition {{ $terpilih ? 'bg-teal-50 text-teal-900 font-semibold' : 'text-slate-700 hover:bg-slate-100' }}">
                                                                <span class="flex min-w-0 items-center gap-2">
                                                                    <span data-option-badge
                                                                        class="inline-flex h-5 min-w-5 shrink-0 items-center justify-center rounded-md px-1 font-mono text-[11px] font-bold {{ $terpilih ? 'bg-teal-600 text-white' : 'bg-slate-100 text-slate-700' }}">
                                                                        {{ $nilaiOpsi }}
                                                                    </span>
                                                                    <span class="truncate">{{ $sub->nama_kategori }}</span>
                                                                </span>
                                                                <svg data-option-check class="h-3.5 w-3.5 shrink-0 text-teal-600 {{ $terpilih ? '' : 'opacity-0' }}"
                                                                    fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                                </svg>
                                                            </button>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @else
                                                <input type="text"
                                                    inputmode="decimal"
                                                    name="nilai[{{ $destinasi->id }}][{{ $kriteria->id }}]"
                                                    value="{{ $nilaiSel }}"
                                                    placeholder="0"
                                                    required
                                                    aria-label="Nilai {{ $destinasi->nama }} untuk {{ $kriteria->nama }}"
                                                    class="h-9 w-full min-w-0 rounded-lg border px-2 text-center font-mono text-xs tabular-nums outline-none transition focus:border-teal-600 focus:bg-white focus:ring-2 focus:ring-teal-500/20 sm:text-sm {{ $inputStyle }}">
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Footer Form & Tombol Simpan --}}
                <div class="flex flex-wrap items-center justify-between gap-2 rounded-b-2xl border-t border-slate-200 bg-slate-50 px-4 py-2.5">
                    <span class="text-xs font-semibold text-slate-600">
                        Matriks {{ $destinasis->count() }} Alternatif &times; {{ $kriterias->count() }} Kriteria
                    </span>
                    <button type="submit"
                        class="inline-flex shrink-0 cursor-pointer items-center justify-center rounded-xl bg-teal-600 px-5 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-teal-700 sm:text-sm">
                        Simpan Matriks
                    </button>
                </div>
            </div>
        </form>

        {{-- Tabel Acuan Kategori Dinamis untuk Setiap Kriteria yang Memiliki Sub-Kriteria --}}
        @foreach ($kriteriaBerskala as $kriteria)
            <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 bg-slate-50 px-4 py-2.5">
                    <h2 class="text-xs font-bold uppercase tracking-wide text-slate-700 sm:text-sm">
                        Acuan Kategori {{ $kriteria->nama }} ({{ $kriteria->kode }})
                    </h2>
                    <a href="{{ route('kriteria.edit', $kriteria) }}"
                        class="text-xs font-semibold text-teal-700 hover:underline">
                        Edit Skala
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead class="border-b border-slate-200 bg-white text-slate-500">
                            <tr>
                                <th class="w-12 px-4 py-2 text-center font-semibold">No</th>
                                <th class="px-4 py-2 font-semibold">Kategori</th>
                                <th class="w-20 px-4 py-2 text-center font-semibold">Nilai</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($kriteria->subKriterias as $sub)
                                @php
                                    $nilaiTampil = rtrim(rtrim(number_format((float) $sub->nilai, 2, '.', ''), '0'), '.');
                                @endphp
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-4 py-2 text-center font-mono font-semibold text-slate-600">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td class="px-4 py-2 text-slate-700">
                                        <strong class="text-slate-900">{{ $sub->nama_kategori }}</strong>
                                        @if ($sub->keterangan)
                                            &mdash; {{ $sub->keterangan }}
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 text-center">
                                        <span class="inline-flex min-w-6 items-center justify-center rounded-lg bg-teal-50 px-2 py-0.5 font-mono text-xs font-bold text-teal-800">
                                            {{ $nilaiTampil }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const dropdowns = Array.from(document.querySelectorAll('[data-skala-dropdown]'));

            function closeDropdown(wrapper) {
                const trigger = wrapper.querySelector('[data-skala-trigger]');
                const menu = wrapper.querySelector('[data-skala-menu]');
                const chevron = wrapper.querySelector('[data-skala-chevron]');

                wrapper.classList.remove('z-30');
                menu.classList.add('hidden');
                trigger.setAttribute('aria-expanded', 'false');
                chevron.classList.remove('rotate-180');
            }

            function closeAll(except = null) {
                dropdowns.forEach((wrapper) => {
                    if (wrapper !== except) {
                        closeDropdown(wrapper);
                    }
                });
            }

            dropdowns.forEach((wrapper) => {
                const select = wrapper.querySelector('[data-skala-select]');
                const trigger = wrapper.querySelector('[data-skala-trigger]');
                const menu = wrapper.querySelector('[data-skala-menu]');
                const chevron = wrapper.querySelector('[data-skala-chevron]');
                const badgeEl = wrapper.querySelector('[data-skala-badge]');
                const labelEl = wrapper.querySelector('[data-skala-label]');
                const options = Array.from(wrapper.querySelectorAll('[data-skala-option]'));

                trigger.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const sedangBuka = !menu.classList.contains('hidden');
                    closeAll(wrapper);

                    if (sedangBuka) {
                        closeDropdown(wrapper);
                        return;
                    }

                    wrapper.classList.add('z-30');
                    menu.classList.remove('hidden', 'bottom-full', 'mb-1.5');
                    menu.classList.add('top-full', 'mt-1.5');

                    // Jika ruang di bawah layar tidak cukup, buka menu ke atas
                    const rectBtn = trigger.getBoundingClientRect();
                    const tinggiMenu = menu.offsetHeight;
                    if (rectBtn.bottom + tinggiMenu + 12 > window.innerHeight && rectBtn.top > tinggiMenu + 12) {
                        menu.classList.remove('top-full', 'mt-1.5');
                        menu.classList.add('bottom-full', 'mb-1.5');
                    }

                    trigger.setAttribute('aria-expanded', 'true');
                    chevron.classList.add('rotate-180');
                });

                options.forEach((opt) => {
                    opt.addEventListener('click', () => {
                        const val = opt.dataset.value;
                        const label = opt.dataset.label;

                        select.value = val;

                        // Perbarui teks & badge pada tombol trigger
                        badgeEl.textContent = val;
                        badgeEl.classList.remove('hidden');
                        badgeEl.classList.add('inline-flex');

                        labelEl.textContent = label;
                        labelEl.classList.remove('text-slate-400');
                        labelEl.classList.add('font-medium', 'text-slate-800');

                        // Hilangkan warna peringatan kosong/error pada tombol
                        trigger.classList.remove(
                            'border-amber-300', 'bg-amber-50/80', 'hover:border-amber-400',
                            'border-rose-400', 'bg-rose-50', 'text-rose-900'
                        );
                        trigger.classList.add('border-slate-300', 'bg-white', 'text-slate-900', 'hover:border-teal-400');

                        // Perbarui status aktif & centang pada daftar opsi
                        options.forEach((item) => {
                            const aktif = item === opt;
                            const itemBadge = item.querySelector('[data-option-badge]');
                            const itemCheck = item.querySelector('[data-option-check]');

                            item.setAttribute('aria-selected', aktif ? 'true' : 'false');
                            item.classList.toggle('bg-teal-50', aktif);
                            item.classList.toggle('text-teal-900', aktif);
                            item.classList.toggle('font-semibold', aktif);
                            item.classList.toggle('text-slate-700', !aktif);
                            item.classList.toggle('hover:bg-slate-100', !aktif);

                            itemBadge.classList.toggle('bg-teal-600', aktif);
                            itemBadge.classList.toggle('text-white', aktif);
                            itemBadge.classList.toggle('bg-slate-100', !aktif);
                            itemBadge.classList.toggle('text-slate-700', !aktif);

                            itemCheck.classList.toggle('opacity-0', !aktif);
                        });

                        closeDropdown(wrapper);
                    });
                });
            });

            document.addEventListener('click', (e) => {
                if (!e.target.closest('[data-skala-dropdown]')) {
                    closeAll();
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeAll();
                }
            });
        });
    </script>

</x-app-layout>

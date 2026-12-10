<aside id="sidebar"
    class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-[#0d1526] text-slate-200 border-r border-slate-800/80 transition-transform duration-200 lg:translate-x-0">

    {{-- Header Brand --}}
    <div class="flex items-center gap-3.5 px-5 py-5 border-b border-slate-800/80">
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-500 text-lg font-extrabold text-white shadow-[0_0_20px_rgba(20,184,166,0.45)]">
            V
        </div>
        <div class="leading-tight">
            <h1 class="text-base font-bold tracking-tight text-white">SPK VIKOR</h1>
            <p class="text-xs text-slate-400">Wisata Purwakarta</p>
        </div>

        {{-- Tombol tutup khusus layar kecil --}}
        <button type="button" onclick="toggleSidebar()"
            class="ml-auto rounded-lg p-1.5 text-slate-400 hover:bg-slate-800 hover:text-white lg:hidden"
            aria-label="Tutup Menu">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Daftar Menu --}}
    <nav class="flex-1 overflow-y-auto px-3 py-5 space-y-6">

        {{-- MENU UTAMA --}}
        <div>
            <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                Menu Utama
            </p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('dashboard') }}"
                        class="block rounded-lg px-3.5 py-2.5 text-sm transition {{ request()->routeIs('dashboard') ? 'bg-teal-700 font-semibold text-white shadow-sm' : 'font-medium text-slate-200 hover:bg-slate-800/70 hover:text-white' }}">
                        Dashboard
                    </a>
                </li>
            </ul>
        </div>

        {{-- DATA MASTER SPK --}}
        <div>
            <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                Data Master SPK
            </p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('destinasi.index') }}"
                        class="block rounded-lg px-3.5 py-2.5 text-sm transition {{ request()->routeIs('destinasi.*') ? 'bg-teal-700 font-semibold text-white shadow-sm' : 'font-medium text-slate-200 hover:bg-slate-800/70 hover:text-white' }}">
                        Data Destinasi
                    </a>
                </li>
                <li>
                    <a href="{{ route('kriteria.index') }}"
                        class="block rounded-lg px-3.5 py-2.5 text-sm transition {{ request()->routeIs('kriteria.*') ? 'bg-teal-700 font-semibold text-white shadow-sm' : 'font-medium text-slate-200 hover:bg-slate-800/70 hover:text-white' }}">
                        Kriteria &amp; Bobot
                    </a>
                </li>
                <li>
                    <a href="{{ route('penilaian.index') }}"
                        class="block rounded-lg px-3.5 py-2.5 text-sm transition {{ request()->routeIs('penilaian.*') ? 'bg-teal-700 font-semibold text-white shadow-sm' : 'font-medium text-slate-200 hover:bg-slate-800/70 hover:text-white' }}">
                        Matriks Penilaian
                    </a>
                </li>
            </ul>
        </div>

        {{-- KOMPUTASI --}}
        <div>
            <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                Komputasi
            </p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('vikor.index') }}"
                        class="block rounded-lg px-3.5 py-2.5 text-sm transition {{ request()->routeIs('vikor.*') ? 'bg-teal-700 font-semibold text-white shadow-sm' : 'font-medium text-slate-200 hover:bg-slate-800/70 hover:text-white' }}">
                        Perhitungan VIKOR
                    </a>
                </li>
            </ul>
        </div>

        {{-- AKSES PUBLIK (Opsional: otomatis tampil jika rute publik sudah dibuat) --}}
        @if (Route::has('publik.beranda') || Route::has('publik.rekomendasi'))
            <div>
                <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                    Akses Publik
                </p>
                <ul class="space-y-1">
                    @if (Route::has('publik.beranda'))
                        <li>
                            <a href="{{ route('publik.beranda') }}"
                                class="block rounded-lg px-3.5 py-2.5 text-sm transition {{ request()->routeIs('publik.beranda') ? 'bg-teal-700 font-semibold text-white shadow-sm' : 'font-medium text-slate-200 hover:bg-slate-800/70 hover:text-white' }}">
                                Beranda Wisatawan
                            </a>
                        </li>
                    @endif
                    @if (Route::has('publik.rekomendasi'))
                        <li>
                            <a href="{{ route('publik.rekomendasi') }}"
                                class="block rounded-lg px-3.5 py-2.5 text-sm transition {{ request()->routeIs('publik.rekomendasi') ? 'bg-teal-700 font-semibold text-white shadow-sm' : 'font-medium text-slate-200 hover:bg-slate-800/70 hover:text-white' }}">
                                Hasil Rekomendasi
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        @endif
    </nav>

    {{-- Footer Akun & Logout --}}
    <div class="border-t border-slate-800/80 px-4 py-4">
        <div class="mb-3 px-1">
            <p class="truncate text-sm font-semibold text-white">
                {{ auth()->user()->name ?? 'Administrator' }}
            </p>
            <p class="truncate text-xs text-slate-400">
                {{ auth()->user()->email ?? 'admin@vikor.test' }}
            </p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full cursor-pointer rounded-lg border border-slate-600/80 bg-slate-800/40 px-4 py-2 text-sm font-semibold text-white transition hover:border-slate-500 hover:bg-slate-800">
                Keluar (Logout)
            </button>
        </form>
    </div>
</aside>

{{-- Overlay gelap saat sidebar dibuka di layar HP --}}
<div id="sidebar-backdrop" onclick="toggleSidebar()"
    class="fixed inset-0 z-30 hidden bg-slate-950/60 backdrop-blur-sm lg:hidden"></div>

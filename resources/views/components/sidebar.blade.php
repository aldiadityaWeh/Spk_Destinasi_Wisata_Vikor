<aside id="sidebar"
    class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-slate-800/80 bg-[#0d1526] text-slate-200 transition-all duration-300 ease-in-out lg:translate-x-0">

    {{-- Header Brand (Logo Purwakarta + Tombol Tutup) --}}
    <div class="sidebar-header flex h-16 items-center gap-3 border-b border-slate-800/80 px-4">
        <img src="{{ asset('images/logo-purwakarta.png') }}"
             alt="Logo Kabupaten Purwakarta"
             class="h-9 w-auto shrink-0 drop-shadow-[0_2px_10px_rgba(20,184,166,0.35)]">
        <div class="sidebar-label min-w-0 leading-tight">
            <h1 class="truncate text-base font-bold tracking-tight text-white">SPK DESTINASI</h1>
            <p class="truncate text-xs text-slate-400">Wisata Purwakarta</p>
        </div>

        {{-- Tombol Tutup Sidebar --}}
        <button type="button" onclick="toggleSidebar()" title="Tutup Sidebar"
            class="sidebar-label ml-auto shrink-0 cursor-pointer rounded-lg p-1.5 text-slate-400 transition hover:bg-slate-800 hover:text-white"
            aria-label="Tutup Menu">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
            </svg>
        </button>
    </div>

    {{-- Daftar Menu --}}
    <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-5">

        {{-- MENU UTAMA --}}
        <div>
            <p class="sidebar-section-title mb-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                Menu Utama
            </p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('dashboard') }}" title="Dashboard"
                        class="sidebar-nav-link flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-sm transition {{ request()->routeIs('dashboard') ? 'bg-teal-700 font-semibold text-white shadow-sm' : 'font-medium text-slate-200 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span class="sidebar-label truncate">Dashboard</span>
                    </a>
                </li>
            </ul>
        </div>

        {{-- DATA MASTER SPK --}}
        <div>
            <p class="sidebar-section-title mb-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                Data Master SPK
            </p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('destinasi.index') }}" title="Data Destinasi"
                        class="sidebar-nav-link flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-sm transition {{ request()->routeIs('destinasi.*') ? 'bg-teal-700 font-semibold text-white shadow-sm' : 'font-medium text-slate-200 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span class="sidebar-label truncate">Data Alternatif</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('kriteria.index') }}" title="Kriteria & Bobot"
                        class="sidebar-nav-link flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-sm transition {{ request()->routeIs('kriteria.*') ? 'bg-teal-700 font-semibold text-white shadow-sm' : 'font-medium text-slate-200 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                        </svg>
                        <span class="sidebar-label truncate">Kriteria &amp; Bobot</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('penilaian.index') }}" title="Matriks Penilaian"
                        class="sidebar-nav-link flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-sm transition {{ request()->routeIs('penilaian.*') ? 'bg-teal-700 font-semibold text-white shadow-sm' : 'font-medium text-slate-200 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                        <span class="sidebar-label truncate">Matriks Penilaian</span>
                    </a>
                </li>
            </ul>
        </div>

        {{-- KOMPUTASI --}}
        <div>
            <p class="sidebar-section-title mb-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                Komputasi
            </p>
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('vikor.index') }}" title="Perhitungan VIKOR"
                        class="sidebar-nav-link flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-sm transition {{ request()->routeIs('vikor.index') ? 'bg-teal-700 font-semibold text-white shadow-sm' : 'font-medium text-slate-200 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        <span class="sidebar-label truncate">Perhitungan VIKOR</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('vikor.hasil') }}" title="Hasil Perhitungan"
                        class="sidebar-nav-link flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-sm transition {{ request()->routeIs('vikor.hasil') ? 'bg-teal-700 font-semibold text-white shadow-sm' : 'font-medium text-slate-200 hover:bg-slate-800/70 hover:text-white' }}">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="sidebar-label truncate">Hasil Perhitungan</span>
                    </a>
                </li>
            </ul>
        </div>

        {{-- AKSES PUBLIK (Otomatis muncul jika rute publik tersedia) --}}
        @if (Route::has('publik.beranda') || Route::has('publik.rekomendasi'))
            <div>
                <p class="sidebar-section-title mb-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                    Akses Publik
                </p>
                <ul class="space-y-1">
                    @if (Route::has('publik.beranda'))
                        <li>
                            <a href="{{ route('publik.beranda') }}" title="Beranda Wisatawan"
                                class="sidebar-nav-link flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-sm transition {{ request()->routeIs('publik.beranda') ? 'bg-teal-700 font-semibold text-white shadow-sm' : 'font-medium text-slate-200 hover:bg-slate-800/70 hover:text-white' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span class="sidebar-label truncate">Beranda Wisatawan</span>
                            </a>
                        </li>
                    @endif
                    @if (Route::has('publik.rekomendasi'))
                        <li>
                            <a href="{{ route('publik.rekomendasi') }}" title="Hasil Rekomendasi"
                                class="sidebar-nav-link flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-sm transition {{ request()->routeIs('publik.rekomendasi') ? 'bg-teal-700 font-semibold text-white shadow-sm' : 'font-medium text-slate-200 hover:bg-slate-800/70 hover:text-white' }}">
                                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                </svg>
                                <span class="sidebar-label truncate">Hasil Rekomendasi</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        @endif
    </nav>

    {{-- Footer: Tombol Logout --}}
   <div class="border-t border-slate-800/80 p-3">
        <form method="POST" action="{{ route('logout') }}"
            data-confirm-title="Keluar"
            data-confirm="Apakah Anda yakin ingin keluar?"
            data-confirm-ok="Ya, Keluar">
            @csrf
            <button type="submit" title="Keluar"
                class="sidebar-nav-link flex w-full cursor-pointer items-center justify-center gap-2.5 rounded-lg border border-slate-700/80 bg-slate-800/40 px-3.5 py-2 text-sm font-semibold text-rose-300 transition hover:border-rose-500/70 hover:bg-rose-600/20 hover:text-rose-200">
                <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span class="sidebar-label truncate">Keluar</span>
            </button>
        </form>
    </div>
</aside>

{{-- Overlay gelap saat sidebar dibuka di layar HP --}}
<div id="sidebar-backdrop" onclick="toggleSidebar()"
    class="fixed inset-0 z-30 hidden bg-slate-950/60 backdrop-blur-sm lg:hidden"></div>



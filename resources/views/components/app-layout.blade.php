@props(['title' => 'SPK VIKOR Wisata Purwakarta'])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - SPK VIKOR Purwakarta</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-purwakarta.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Pengaturan Mini Sidebar (Ikon Tetap Tampil) khusus layar Laptop/Desktop --}}
    <style>
        @media (min-width: 1024px) {
            body.sidebar-collapsed #sidebar {
                width: 5rem;
            }
            body.sidebar-collapsed #main-wrapper {
                padding-left: 5rem;
            }
            body.sidebar-collapsed .sidebar-label,
            body.sidebar-collapsed .sidebar-section-title {
                display: none;
            }
            body.sidebar-collapsed .sidebar-header {
                justify-content: center;
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }
            body.sidebar-collapsed .sidebar-nav-link {
                justify-content: center;
                padding-left: 0;
                padding-right: 0;
            }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

    {{-- Terapkan posisi terakhir sidebar sebelum render agar tidak berkedip --}}
    <script>
        if (window.innerWidth >= 1024 && localStorage.getItem('sidebarClosed') === 'true') {
            document.body.classList.add('sidebar-collapsed');
        }
    </script>

    {{-- Sidebar --}}
    <x-sidebar />

    {{-- Area Konten Utama --}}
    <div id="main-wrapper" class="flex min-h-screen flex-col transition-all duration-300 ease-in-out lg:pl-64">

       {{-- Topbar (Kiri: Toggle Sidebar & Judul | Kanan: Profil) --}}
        <header class="sticky top-0 z-20 flex h-14 items-center justify-between border-b border-slate-200 bg-white/95 px-4 backdrop-blur-sm sm:px-6">
            {{-- Bagian Kiri --}}
            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleSidebar()" title="Buka / Tutup Sidebar"
                    class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-slate-200 bg-slate-50 p-2 text-slate-600 transition hover:border-teal-300 hover:bg-teal-50 hover:text-teal-700"
                    aria-label="Buka atau Tutup Menu">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <span class="text-sm font-bold text-slate-800">{{ $title }}</span>
            </div>

            {{-- Bagian Kanan: Tombol Profil --}}
            <a href="{{ Route::has('profile.index') ? route('profile.index') : '#' }}"
                title="Profil ({{ auth()->user()->name ?? 'Administrator' }})"
                class="flex items-center gap-2.5 rounded-xl border border-slate-200 bg-slate-50 px-2.5 py-1.5 transition hover:border-teal-300 hover:bg-teal-50">
                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-teal-600 text-white">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </span>
                <div class="hidden text-left leading-tight sm:block">
                    <p class="text-xs font-bold text-slate-800">{{ auth()->user()->name ?? 'Administrator' }}</p>
                    <p class="text-[10px] text-slate-500">Profil</p>
                </div>
            </a>
        </header>

        <main class="flex-1 p-5 sm:p-8">
            {{-- Notifikasi Flash Message --}}
            @if (session('success'))
                <div class="mb-5 flex items-center justify-between rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-medium text-teal-800">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 flex items-center justify-between rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <p class="mb-1 font-semibold">Periksa kembali input Anda:</p>
                    <ul class="list-disc space-y-0.5 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');

            if (window.innerWidth >= 1024) {
                const isCollapsed = document.body.classList.toggle('sidebar-collapsed');
                localStorage.setItem('sidebarClosed', isCollapsed ? 'true' : 'false');
            } else {
                sidebar.classList.toggle('-translate-x-full');
                backdrop.classList.toggle('hidden');
            }
        }
    </script>

    @stack('scripts')
</body>
</html>

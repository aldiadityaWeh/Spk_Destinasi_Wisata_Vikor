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

    {{-- Modal Konfirmasi Global (Hapus & Logout) --}}
    <div id="confirm-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-xs">
        <div class="w-full max-w-sm rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
            <div class="flex items-start gap-3.5">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-rose-100 text-rose-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div>
                    <h3 id="confirm-title" class="text-base font-bold text-slate-900">Konfirmasi</h3>
                    <p id="confirm-message" class="mt-1 text-sm text-slate-600">Apakah Anda yakin ingin melanjutkan?</p>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-2.5">
                <button type="button" id="confirm-cancel"
                    class="cursor-pointer rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50">
                    Batal
                </button>
                <button type="button" id="confirm-ok"
                    class="cursor-pointer rounded-xl bg-rose-600 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-rose-700">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('confirm-modal');
            const titleEl = document.getElementById('confirm-title');
            const messageEl = document.getElementById('confirm-message');
            const okBtn = document.getElementById('confirm-ok');
            const cancelBtn = document.getElementById('confirm-cancel');
            let targetForm = null;

            // Tangkap semua form yang memiliki atribut data-confirm
            document.addEventListener('submit', function (e) {
                const form = e.target;
                if (!form.hasAttribute('data-confirm')) return;

                e.preventDefault();
                targetForm = form;

                titleEl.textContent = form.getAttribute('data-confirm-title') || 'Konfirmasi';
                messageEl.textContent = form.getAttribute('data-confirm') || 'Apakah Anda yakin?';
                okBtn.textContent = form.getAttribute('data-confirm-ok') || 'Ya, Lanjutkan';

                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });

            function closeModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                targetForm = null;
            }

            okBtn.addEventListener('click', function () {
                if (targetForm) {
                    const formToSubmit = targetForm;
                    closeModal();
                    formToSubmit.submit();
                }
            });

            cancelBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeModal();
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
            });
        })();
    </script>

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

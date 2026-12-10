<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SPK VIKOR Wisata Purwakarta</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-purwakarta.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="relative flex min-h-screen items-center justify-center bg-[#0d1526] bg-cover bg-center bg-no-repeat px-4 py-6 text-slate-800 antialiased"
      style="background-image: url('{{ asset('images/bg-purwakarta.jpg') }}');">

    {{-- Overlay Gelap Transparan (atur /60 jadi /40 kalau mau foto lebih terang) --}}
    <div class="absolute inset-0 bg-[#0d1526]/60"></div>

    {{-- Konten Utama (wajib pakai relative z-10 agar tampil di atas overlay) --}}
    <div class="relative z-10 mx-auto my-auto w-full max-w-sm">
        {{-- Logo & Judul --}}
        <div class="mb-5 flex flex-col items-center text-center">
            <img src="{{ asset('images/logo-purwakarta.png') }}"
                 alt="Logo Kabupaten Purwakarta"
                 class="mb-2.5 h-12 w-auto drop-shadow-[0_4px_14px_rgba(0,0,0,0.5)]">
            <h1 class="text-xl font-bold tracking-tight text-white drop-shadow">SPK VIKOR</h1>
            <p class="mt-1 text-xs text-slate-200 drop-shadow">Sistem Pendukung Keputusan Destinasi Wisata Purwakarta</p>
        </div>

        {{-- Kartu Form Login --}}
        <div class="rounded-2xl border border-white/20 bg-white/95 p-6 shadow-2xl backdrop-blur-sm sm:p-7">
            <div class="text-center">
                <h2 class="text-base font-bold text-slate-900">Login ke Sistem</h2>
                <p class="mt-1 text-xs leading-relaxed text-slate-500">Masukan Akun anda untuk melihat spk destinasi Wisata Purwakarta.</p>
            </div>

            @if (session('success'))
                <div class="mt-4 rounded-lg border border-teal-200 bg-teal-50 px-3 py-2 text-xs font-medium text-teal-800">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="mt-4 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.process') }}" class="mt-5 space-y-4">
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-xs font-semibold text-slate-700">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                        placeholder="Masukan Email"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20">
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-xs font-semibold text-slate-700">Password</label>
                    <input type="password" id="password" name="password" required
                        placeholder="Masukan Password"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20">
                </div>

                <div class="pt-1">
                    <button type="submit"
                        class="w-full cursor-pointer rounded-lg bg-teal-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2">
                        Masuk
                    </button>
                </div>
            </form>
        </div>

        <p class="mt-5 text-center text-[11px] text-slate-200 drop-shadow">
            &copy; {{ date('Y') }} SPK VIKOR Wisata Purwakarta
        </p>
    </div>

</body>
</html>

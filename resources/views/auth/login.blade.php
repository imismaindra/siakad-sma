<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — SIAKAD SMA</title>
    <meta name="description" content="Portal masuk Sistem Informasi Akademik SMA untuk Admin TU, Guru, Siswa, dan Orang Tua.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F7F6F2] text-[#141B29] font-sans antialiased min-h-[100dvh] flex flex-col">
<a href="#email" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[90] focus:bg-[#14233C] focus:text-white focus:px-4 focus:py-2.5 focus:rounded-md focus:text-sm focus:font-semibold">
    Lewati ke formulir masuk
</a>

<main class="flex-1 grid lg:grid-cols-12 min-h-[100dvh]">
    {{-- LEFT: REAL SCHOOL PHOTOGRAPHY & INSTITUTIONAL CONTEXT (Desktop) --}}
    <aside class="hidden lg:flex lg:col-span-6 xl:col-span-7 relative bg-[#14233C] text-white overflow-hidden">
        <img
            src="{{ asset('images/sma_hero.webp') }}"
            alt="Lingkungan Sekolah Menengah Atas"
            width="1200"
            height="900"
            fetchpriority="high"
            decoding="async"
            class="absolute inset-0 w-full h-full object-cover opacity-35"
        >
        <div class="relative z-10 w-full flex flex-col justify-between p-10 xl:p-14 bg-gradient-to-t from-[#0B1423]/90 via-[#14233C]/55 to-[#14233C]/70">
            <a href="{{ route('home') }}" class="inline-flex items-baseline gap-2.5 w-fit">
                <span class="font-display font-semibold text-2xl tracking-tight text-white">SIAKAD SMA</span>
                <span class="text-xs text-[#C6D1E3]">Portal Akademik</span>
            </a>

            <div class="max-w-lg">
                <h1 class="font-display font-semibold text-3xl xl:text-4xl leading-[1.15] tracking-[-0.02em] text-white">
                    Akses terpadu bagi tata usaha, guru, siswa, dan orang tua murid.
                </h1>
                <p class="mt-4 text-sm xl:text-base text-[#E3E9F2] leading-relaxed">
                    Setelah masuk, sistem akan langsung mengarahkan Anda ke halaman kerja sesuai peran dan hak akses yang terdaftar.
                </p>
            </div>

            <div class="flex items-center justify-between text-xs text-[#C6D1E3] border-t border-white/15 pt-5">
                <span>Tahun Ajaran Aktif</span>
                <span>&copy; {{ date('Y') }} SIAKAD SMA</span>
            </div>
        </div>
    </aside>

    {{-- RIGHT: CLEAN LOGIN FORM --}}
    <section class="lg:col-span-6 xl:col-span-5 flex flex-col justify-between p-6 sm:p-10 lg:p-12 bg-[#F7F6F2]">
        <div class="flex items-center justify-between">
            <a href="{{ route('home') }}" class="lg:hidden font-display font-semibold text-xl tracking-tight text-[#14233C]">
                SIAKAD SMA
            </a>
            <a href="{{ route('home') }}" class="text-sm font-medium text-[#525B6B] hover:text-[#14233C] transition-colors">
                Kembali ke beranda
            </a>
        </div>

        <div class="w-full max-w-md mx-auto py-8">
            <div class="bg-white border border-[#E2E0D8] rounded-lg p-6 sm:p-8">
                <h2 class="font-display font-semibold text-3xl tracking-[-0.02em] text-[#14233C]">
                    Masuk ke Portal
                </h2>
                <p class="mt-1.5 text-sm text-[#525B6B]">
                    Gunakan alamat email resmi dan kata sandi akun sekolah Anda.
                </p>

                {{-- Flash Messages --}}
                @if(session('success'))
                    <div class="mt-5 rounded-md border border-[#A7F3D0] bg-[#ECFDF5] px-4 py-3 text-sm font-medium text-[#065F46]" role="status">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error') || (isset($errors) && $errors->has('error')))
                    <div class="mt-5 rounded-md border border-[#FECACA] bg-[#FEF2F2] px-4 py-3 text-sm font-medium text-[#991B1B]" role="alert">
                        {{ session('error') ?? ($errors->first('error') ?? '') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}" class="mt-6 space-y-4" novalidate>
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-medium text-[#141B29] mb-1.5">
                            Email
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="nama@sekolah.sch.id"
                            class="w-full min-h-[46px] rounded-md border @error('email') border-[#B91C1C] bg-[#FEF2F2]/50 @else border-[#C9C5B9] bg-white @enderror px-3.5 py-2.5 text-base sm:text-sm text-[#141B29] placeholder:text-[#8A909B] focus:border-[#14233C] focus:ring-2 focus:ring-[#14233C]/15 focus:outline-none transition-colors"
                        >
                        @error('email')
                            <p class="mt-1.5 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-[#141B29] mb-1.5">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan kata sandi"
                                class="w-full min-h-[46px] rounded-md border @error('password') border-[#B91C1C] bg-[#FEF2F2]/50 @else border-[#C9C5B9] bg-white @enderror pl-3.5 pr-20 py-2.5 text-base sm:text-sm text-[#141B29] placeholder:text-[#8A909B] focus:border-[#14233C] focus:ring-2 focus:ring-[#14233C]/15 focus:outline-none transition-colors"
                            >
                            <button
                                type="button"
                                id="togglePassword"
                                class="absolute inset-y-0 right-0 px-3.5 text-xs font-semibold text-[#525B6B] hover:text-[#14233C] min-h-[46px] flex items-center cursor-pointer"
                                aria-label="Tampilkan kata sandi"
                            >
                                Lihat
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs font-medium text-[#991B1B]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-0.5">
                        <label class="inline-flex items-center gap-2 text-sm text-[#525B6B] cursor-pointer select-none">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded-sm border border-[#C9C5B9] accent-[#14233C]">
                            <span>Ingat sesi masuk di perangkat ini</span>
                        </label>
                    </div>

                    <div class="pt-2">
                        <button
                            type="submit"
                            class="w-full min-h-[46px] rounded-md bg-[#14233C] text-white text-sm font-semibold hover:bg-[#1D3557] active:translate-y-px transition-colors cursor-pointer"
                        >
                            Masuk
                        </button>
                    </div>
                </form>

                {{-- Demo Quick-Fill (clearly labeled for evaluation) --}}
                <div class="mt-6 pt-5 border-t border-[#ECEAE3]">
                    <p class="text-xs font-medium text-[#525B6B] mb-2.5">Isi cepat akun simulasi:</p>
                    <div class="grid grid-cols-4 gap-2">
                        <button type="button" class="demo-fill-btn min-h-[40px] rounded-md border border-[#E2E0D8] bg-[#F7F6F2] text-xs font-medium text-[#141B29] hover:border-[#14233C] hover:bg-white transition-colors cursor-pointer"
                            data-email="admin@siakad.sch.id" data-pass="password">Admin</button>
                        <button type="button" class="demo-fill-btn min-h-[40px] rounded-md border border-[#E2E0D8] bg-[#F7F6F2] text-xs font-medium text-[#141B29] hover:border-[#14233C] hover:bg-white transition-colors cursor-pointer"
                            data-email="guru@siakad.sch.id" data-pass="password">Guru</button>
                        <button type="button" class="demo-fill-btn min-h-[40px] rounded-md border border-[#E2E0D8] bg-[#F7F6F2] text-xs font-medium text-[#141B29] hover:border-[#14233C] hover:bg-white transition-colors cursor-pointer"
                            data-email="siswa@siakad.sch.id" data-pass="password">Siswa</button>
                        <button type="button" class="demo-fill-btn min-h-[40px] rounded-md border border-[#E2E0D8] bg-[#F7F6F2] text-xs font-medium text-[#141B29] hover:border-[#14233C] hover:bg-white transition-colors cursor-pointer"
                            data-email="ortu@siakad.sch.id" data-pass="password">Wali</button>
                    </div>
                </div>
            </div>
        </div>

        <p class="text-xs text-[#525B6B] text-center lg:text-left">
            &copy; {{ date('Y') }} SIAKAD SMA · Sistem Informasi Akademik
        </p>
    </section>
</main>

<script>
(function () {
    var toggle = document.getElementById('togglePassword');
    var passwordInput = document.getElementById('password');
    if (toggle && passwordInput) {
        toggle.addEventListener('click', function () {
            var show = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', show ? 'text' : 'password');
            toggle.textContent = show ? 'Tutup' : 'Lihat';
            toggle.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    }

    var emailInput = document.getElementById('email');
    document.querySelectorAll('.demo-fill-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (emailInput && passwordInput) {
                emailInput.value = btn.getAttribute('data-email');
                passwordInput.value = btn.getAttribute('data-pass');
                emailInput.focus();
            }
        });
    });
})();
</script>
</body>
</html>

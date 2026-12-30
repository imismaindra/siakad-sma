<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | SIAKAD SMA</title>
    <meta name="description" content="Portal masuk Sistem Informasi Akademik SMA untuk Admin TU, Guru, Siswa, dan Orang Tua.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F4F6F9] text-[#0B1220] font-sans antialiased min-h-[100dvh] flex flex-col">
<a href="#email" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:bg-[#0B1220] focus:text-white focus:px-4 focus:py-2.5 focus:rounded-lg focus:text-sm focus:font-semibold">
    Lewati ke formulir masuk
</a>

<main class="flex-1 grid lg:grid-cols-12 min-h-[100dvh]">
    {{-- LEFT: ARCHITECTURAL SCHOOL PHOTOGRAPHY SHOWCASE --}}
    <aside class="hidden lg:flex lg:col-span-6 xl:col-span-7 relative bg-[#0B1220] text-white overflow-hidden">
        <img
            src="{{ asset('images/sma_hero.webp') }}"
            alt="Gedung utama Sekolah Menengah Atas"
            width="1024"
            height="1024"
            fetchpriority="high"
            decoding="async"
            class="absolute inset-0 w-full h-full object-cover opacity-50"
        >
        <div class="relative z-10 w-full flex flex-col justify-between p-10 xl:p-14 bg-gradient-to-t from-[#0B1220] via-[#0B1220]/65 to-[#0B1220]/50">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 w-fit">
                <span class="w-9 h-9 rounded-lg bg-[#1D4ED8] text-white font-display font-extrabold text-sm flex items-center justify-center">
                    SM
                </span>
                <span class="leading-tight">
                    <span class="block font-display font-bold text-lg tracking-tight text-white">SIAKAD SMA</span>
                    <span class="block text-xs text-[#CBD5E1]">Sistem Informasi Akademik</span>
                </span>
            </a>

            <div class="max-w-lg">
                <h1 class="font-display font-extrabold text-3xl xl:text-[2.6rem] leading-[1.08] tracking-[-0.03em] text-white">
                    Akses terpadu untuk seluruh warga sekolah.
                </h1>
                <p class="mt-4 text-sm xl:text-base text-[#D7E0EE] leading-relaxed">
                    Satu gerbang autentikasi berbasis peran. Setelah masuk, Anda langsung diarahkan ke ruang kerja Admin TU, Dewan Guru, Siswa, atau Orang Tua.
                </p>

                <div class="mt-8 grid grid-cols-3 gap-3 text-xs">
                    <div class="rounded-xl bg-white/10 border border-white/15 px-3.5 py-3">
                        <p class="text-[#93C5FD] font-semibold">Presensi</p>
                        <p class="mt-0.5 text-white font-medium">QR 30 dtk + GPS</p>
                    </div>
                    <div class="rounded-xl bg-white/10 border border-white/15 px-3.5 py-3">
                        <p class="text-[#93C5FD] font-semibold">Penilaian</p>
                        <p class="mt-0.5 text-white font-medium">e-Rapor A4</p>
                    </div>
                    <div class="rounded-xl bg-white/10 border border-white/15 px-3.5 py-3">
                        <p class="text-[#93C5FD] font-semibold">Keamanan</p>
                        <p class="mt-0.5 text-white font-medium">RBAC &amp; Audit</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs text-[#B4C0D3] border-t border-white/15 pt-5">
                <span>Portal Akademik SMA</span>
                <span>&copy; {{ date('Y') }} SIAKAD SMA</span>
            </div>
        </div>
    </aside>

    {{-- RIGHT: CRISP DOUBLE-BEZEL LOGIN CARD --}}
    <section class="lg:col-span-6 xl:col-span-5 flex flex-col justify-between p-5 sm:p-10 lg:p-12 bg-[#F4F6F9]">
        <div class="flex items-center justify-between">
            <a href="{{ route('home') }}" class="lg:hidden inline-flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-lg bg-[#0B1220] text-white font-display font-extrabold text-xs flex items-center justify-center">SM</span>
                <span class="font-display font-bold text-lg tracking-tight text-[#0B1220]">SIAKAD SMA</span>
            </a>
            <a href="{{ route('home') }}" class="text-sm font-semibold text-[#4B5565] hover:text-[#0B1220] transition-colors">
                Kembali ke beranda
            </a>
        </div>

        <div class="w-full max-w-md mx-auto py-8">
            <div class="rounded-[20px] bg-[#E8EDF4] p-2">
                <div class="rounded-[12px] bg-white border border-[#E2E8F0] p-6 sm:p-8">
                    <h2 class="font-display font-extrabold text-3xl tracking-[-0.025em] text-[#0B1220]">
                        Masuk ke Portal
                    </h2>
                    <p class="mt-1.5 text-sm text-[#4B5565]">
                        Masukkan alamat email dan kata sandi akun sekolah Anda.
                    </p>

                    @if(session('success'))
                        <div class="mt-5 rounded-lg border border-[#A7F3D0] bg-[#ECFDF5] px-4 py-3 text-sm font-medium text-[#065F46]" role="status">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error') || (isset($errors) && $errors->has('error')))
                        <div class="mt-5 rounded-lg border border-[#FECACA] bg-[#FEF2F2] px-4 py-3 text-sm font-medium text-[#991B1B]" role="alert">
                            {{ session('error') ?? ($errors->first('error') ?? '') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.post') }}" class="mt-6 space-y-4" novalidate>
                        @csrf

                        <div>
                            <label for="email" class="block text-sm font-semibold text-[#0B1220] mb-1.5">
                                Alamat Email
                            </label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="nama@siakad.sch.id"
                                class="w-full min-h-[46px] rounded-lg border @error('email') border-[#DC2626] bg-[#FEF2F2]/50 @else border-[#CBD5E1] bg-white @enderror px-3.5 py-2.5 text-base sm:text-sm text-[#0B1220] placeholder:text-[#94A3B8] focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 focus:outline-none transition-colors"
                            >
                            @error('email')
                                <p class="mt-1.5 text-xs font-semibold text-[#B91C1C]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-semibold text-[#0B1220] mb-1.5">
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
                                    class="w-full min-h-[46px] rounded-lg border @error('password') border-[#DC2626] bg-[#FEF2F2]/50 @else border-[#CBD5E1] bg-white @enderror pl-3.5 pr-20 py-2.5 text-base sm:text-sm text-[#0B1220] placeholder:text-[#94A3B8] focus:border-[#1D4ED8] focus:ring-2 focus:ring-[#1D4ED8]/15 focus:outline-none transition-colors"
                                >
                                <button
                                    type="button"
                                    id="togglePassword"
                                    class="absolute inset-y-0 right-0 px-3.5 text-xs font-semibold text-[#4B5565] hover:text-[#0B1220] min-h-[46px] flex items-center cursor-pointer"
                                    aria-label="Tampilkan kata sandi"
                                >
                                    Lihat
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1.5 text-xs font-semibold text-[#B91C1C]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-0.5">
                            <label class="inline-flex items-center gap-2 text-sm text-[#4B5565] cursor-pointer select-none">
                                <input type="checkbox" name="remember" class="w-4 h-4 rounded border border-[#CBD5E1] accent-[#1D4ED8]">
                                <span>Ingat sesi masuk di perangkat ini</span>
                            </label>
                        </div>

                        <div class="pt-2">
                            <button
                                type="submit"
                                class="w-full min-h-[48px] rounded-lg bg-[#1D4ED8] text-white text-sm font-semibold hover:bg-[#1E40AF] active:scale-[0.98] transition-all cursor-pointer"
                            >
                                Masuk ke Portal
                            </button>
                        </div>
                    </form>

                    {{-- Demo Quick-Fill --}}
                    <div class="mt-6 pt-5 border-t border-[#E2E8F0]">
                        <p class="text-xs font-semibold text-[#4B5565] mb-2.5">Isi cepat akun simulasi:</p>
                        <div class="grid grid-cols-4 gap-2">
                            <button type="button" class="demo-fill-btn min-h-[40px] rounded-lg border border-[#E2E8F0] bg-[#F4F6F9] text-xs font-semibold text-[#0B1220] hover:border-[#1D4ED8] hover:bg-[#EFF6FF] hover:text-[#1D4ED8] transition-colors cursor-pointer"
                                data-email="admin@siakad.sch.id" data-pass="password">Admin</button>
                            <button type="button" class="demo-fill-btn min-h-[40px] rounded-lg border border-[#E2E8F0] bg-[#F4F6F9] text-xs font-semibold text-[#0B1220] hover:border-[#1D4ED8] hover:bg-[#EFF6FF] hover:text-[#1D4ED8] transition-colors cursor-pointer"
                                data-email="guru@siakad.sch.id" data-pass="password">Guru</button>
                            <button type="button" class="demo-fill-btn min-h-[40px] rounded-lg border border-[#E2E8F0] bg-[#F4F6F9] text-xs font-semibold text-[#0B1220] hover:border-[#1D4ED8] hover:bg-[#EFF6FF] hover:text-[#1D4ED8] transition-colors cursor-pointer"
                                data-email="siswa@siakad.sch.id" data-pass="password">Siswa</button>
                            <button type="button" class="demo-fill-btn min-h-[40px] rounded-lg border border-[#E2E8F0] bg-[#F4F6F9] text-xs font-semibold text-[#0B1220] hover:border-[#1D4ED8] hover:bg-[#EFF6FF] hover:text-[#1D4ED8] transition-colors cursor-pointer"
                                data-email="ortu@siakad.sch.id" data-pass="password">Wali</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <p class="text-xs text-[#4B5565] text-center lg:text-left">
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

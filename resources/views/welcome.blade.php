<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD SMA | Sistem Informasi Akademik Terpadu</title>
    <meta name="description" content="Sistem Informasi Akademik SMA untuk presensi QR dinamis berpagar GPS, penjadwalan anti-bentrok, e-Rapor Kurikulum Merdeka, dan portal orang tua.">
    <meta property="og:title" content="SIAKAD SMA | Sistem Informasi Akademik Terpadu">
    <meta property="og:description" content="Kendali operasional akademik SMA dalam satu portal untuk Tata Usaha, Guru, Siswa, dan Orang Tua.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .tab-panel { display: none; }
        .tab-panel.active { display: block; }
        .role-panel { display: none; }
        .role-panel.active { display: block; }
    </style>
</head>
<body class="bg-white text-[#0B1220] font-sans antialiased overflow-x-hidden selection:bg-[#1D4ED8] selection:text-white">
<a href="#konten-utama" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:bg-[#0B1220] focus:text-white focus:px-4 focus:py-2.5 focus:rounded-lg focus:text-sm focus:font-semibold">
    Lewati ke konten utama
</a>

@auth
    @php
        $roleEnum = \App\Enums\UserRole::tryFrom(auth()->user()->role);
        $dashboardRoute = $roleEnum ? route($roleEnum->dashboardRoute()) : route('home');
        $roleLabel = $roleEnum ? $roleEnum->label() : auth()->user()->role;
    @endphp
@endauth

{{-- STICKY ARCHITECTURAL HEADER --}}
<header class="sticky top-0 z-40 bg-white/95 border-b border-[#E2E8F0]">
    <nav class="max-w-7xl mx-auto px-5 sm:px-8 h-[68px] flex items-center justify-between gap-6" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 group">
            <span class="w-9 h-9 rounded-lg bg-[#0B1220] text-white font-display font-extrabold text-sm flex items-center justify-center tracking-tight group-hover:bg-[#1D4ED8] transition-colors">
                SM
            </span>
            <span class="leading-tight">
                <span class="block font-display font-bold text-[17px] tracking-tight text-[#0B1220]">SIAKAD SMA</span>
                <span class="block text-[11px] font-medium text-[#4B5565]">Sistem Informasi Akademik</span>
            </span>
        </a>

        <ul class="hidden lg:flex items-center gap-8 text-sm font-medium text-[#4B5565]">
            <li><a href="#fitur" class="hover:text-[#0B1220] transition-colors">Kemampuan Utama</a></li>
            <li><a href="#modul" class="hover:text-[#0B1220] transition-colors">Pratinjau Sistem</a></li>
            <li><a href="#peran" class="hover:text-[#0B1220] transition-colors">Akses Peran</a></li>
            <li><a href="#keamanan" class="hover:text-[#0B1220] transition-colors">Integritas Data</a></li>
        </ul>

        <div class="flex items-center gap-2.5">
            @auth
                <a href="{{ $dashboardRoute }}" class="inline-flex items-center justify-center min-h-[42px] px-5 rounded-lg bg-[#1D4ED8] text-white text-sm font-semibold hover:bg-[#1E40AF] active:scale-[0.98] transition-all whitespace-nowrap">
                    Buka Dashboard ({{ $roleLabel }})
                </a>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center min-h-[42px] px-5 rounded-lg bg-[#1D4ED8] text-white text-sm font-semibold hover:bg-[#1E40AF] active:scale-[0.98] transition-all whitespace-nowrap">
                    Masuk ke Portal
                </a>
            @endauth

            <button id="menu-toggle" type="button" class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-lg border border-[#CBD5E1] bg-white text-[#0B1220] hover:bg-[#F4F6F9] transition-colors cursor-pointer" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
            </button>
        </div>
    </nav>

    <div id="mobile-menu" class="hidden lg:hidden border-t border-[#E2E8F0] bg-white px-5 py-4">
        <ul class="space-y-1 text-sm font-medium text-[#0B1220]">
            <li><a href="#fitur" class="block py-2.5 hover:text-[#1D4ED8]">Kemampuan Utama</a></li>
            <li><a href="#modul" class="block py-2.5 hover:text-[#1D4ED8]">Pratinjau Sistem</a></li>
            <li><a href="#peran" class="block py-2.5 hover:text-[#1D4ED8]">Akses Peran</a></li>
            <li><a href="#keamanan" class="block py-2.5 hover:text-[#1D4ED8]">Integritas Data</a></li>
        </ul>
    </div>
</header>

<main id="konten-utama">
    {{-- HERO: HIGH-IMPACT ARCHITECTURAL SPLIT --}}
    <section class="max-w-7xl mx-auto px-5 sm:px-8 pt-10 pb-14 lg:pt-14 lg:pb-20">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            {{-- Left Column: Crisp Editorial Pitch --}}
            <div class="lg:col-span-5">
                <h1 class="font-display font-extrabold text-[2.5rem] sm:text-5xl lg:text-[3.5rem] leading-[1.04] tracking-[-0.03em] text-[#0B1220]">
                    Kendali penuh akademik SMA dalam satu portal.
                </h1>
                <p class="mt-5 text-base sm:text-lg leading-relaxed text-[#4B5565] max-w-[46ch]">
                    Satukan presensi QR berpagar GPS, penjadwalan anti-bentrok, e-Rapor Kurikulum Merdeka, dan pemantauan harian orang tua tanpa rekap manual.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    @auth
                        <a href="{{ $dashboardRoute }}" class="inline-flex items-center justify-center min-h-[48px] px-6 rounded-lg bg-[#1D4ED8] text-white text-sm font-semibold hover:bg-[#1E40AF] active:scale-[0.98] transition-all whitespace-nowrap">
                            Lanjutkan ke Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center min-h-[48px] px-6 rounded-lg bg-[#1D4ED8] text-white text-sm font-semibold hover:bg-[#1E40AF] active:scale-[0.98] transition-all whitespace-nowrap">
                            Masuk ke Portal
                        </a>
                    @endauth
                    <a href="#modul" class="inline-flex items-center justify-center min-h-[48px] px-6 rounded-lg border border-[#CBD5E1] bg-white text-[#0B1220] text-sm font-semibold hover:bg-[#F4F6F9] hover:border-[#94A3B8] active:scale-[0.98] transition-all whitespace-nowrap">
                        Lihat Pratinjau
                    </a>
                </div>
            </div>

            {{-- Right Column: Double-Bezel Architectural Visual Stage --}}
            <div class="lg:col-span-7">
                <div class="rounded-[22px] bg-[#F4F6F9] p-2 ring-1 ring-[#E2E8F0]">
                    <div class="relative rounded-[14px] overflow-hidden aspect-[16/11] bg-[#0B1220]">
                        <img
                            src="{{ asset('images/sma_hero.webp') }}"
                            alt="Gedung utama dan lingkungan belajar Sekolah Menengah Atas"
                            width="1024"
                            height="704"
                            fetchpriority="high"
                            decoding="async"
                            class="w-full h-full object-cover object-center"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0B1220]/80 via-[#0B1220]/15 to-transparent"></div>

                        {{-- Single Focused Overlay Caption Bar --}}
                        <div class="absolute bottom-4 inset-x-4 sm:bottom-5 sm:inset-x-5 rounded-xl bg-[#0B1220]/88 border border-white/15 px-4 py-3.5 sm:px-5 sm:py-4 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-semibold text-[#93C5FD]">Operasional Harian Sekolah</p>
                                <p class="text-sm sm:text-base font-display font-bold tracking-tight mt-0.5">
                                    Presensi QR GPS, Jadwal Tervalidasi, dan e-Rapor A4
                                </p>
                            </div>
                            <span class="inline-flex items-center self-start sm:self-center px-3 py-1 rounded-md bg-[#1D4ED8] text-white text-xs font-semibold whitespace-nowrap">
                                Kurikulum Merdeka
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ARCHITECTURAL PARAMETER STRIP (REAL VERIFIABLE SYSTEM SPECS) --}}
    <section class="bg-[#0B1220] text-white border-y border-white/10">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 py-10">
            <dl class="grid grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-6 lg:divide-x lg:divide-white/12">
                <div class="lg:pr-6">
                    <dd class="font-display font-extrabold text-3xl sm:text-4xl tracking-tight tabular-nums text-white">30 detik</dd>
                    <dt class="mt-1.5 text-sm font-medium text-[#B4C0D3]">Rotasi otomatis token presensi QR HMAC</dt>
                </div>
                <div class="lg:px-6">
                    <dd class="font-display font-extrabold text-3xl sm:text-4xl tracking-tight tabular-nums text-white">100 meter</dd>
                    <dt class="mt-1.5 text-sm font-medium text-[#B4C0D3]">Radius validasi lokasi GPS sekolah</dt>
                </div>
                <div class="lg:px-6">
                    <dd class="font-display font-extrabold text-3xl sm:text-4xl tracking-tight tabular-nums text-white">0 bentrok</dd>
                    <dt class="mt-1.5 text-sm font-medium text-[#B4C0D3]">Validasi jadwal guru, ruang, dan kelas</dt>
                </div>
                <div class="lg:pl-6">
                    <dd class="font-display font-extrabold text-3xl sm:text-4xl tracking-tight tabular-nums text-white">4 peran</dd>
                    <dt class="mt-1.5 text-sm font-medium text-[#B4C0D3]">Admin TU, Guru, Siswa, dan Orang Tua</dt>
                </div>
            </dl>
        </div>
    </section>

    {{-- SECTION 1: ASYMMETRIC ARCHITECTURAL BENTO (DIVERSE VISUAL SURFACES) --}}
    <section id="fitur" class="scroll-mt-20 max-w-7xl mx-auto px-5 sm:px-8 py-20 lg:py-28">
        <div class="max-w-2xl mb-12 reveal-item">
            <h2 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-[2.65rem] leading-[1.08] tracking-[-0.03em] text-[#0B1220]">
                Dibangun untuk rutinitas nyata di sekolah, bukan sekadar papan laporan.
            </h2>
            <p class="mt-3.5 text-base text-[#4B5565] leading-relaxed">
                Setiap modul memangkas pekerjaan administratif berulang dari ruang kelas hingga tata usaha.
            </p>
        </div>

        {{-- Row 1: 7 + 5 Split --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            {{-- Large Photography Showcase Tile (7 cols) --}}
            <article class="lg:col-span-7 relative rounded-2xl overflow-hidden min-h-[380px] lg:min-h-[450px] bg-[#0B1220] group reveal-item">
                <img
                    src="{{ asset('images/sma_kelas.webp') }}"
                    alt="Kegiatan pembelajaran dan presensi siswa di kelas SMA"
                    width="800"
                    height="600"
                    loading="lazy"
                    decoding="async"
                    class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.03]"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-[#0B1220] via-[#0B1220]/55 to-[#0B1220]/10"></div>
                <div class="relative z-10 h-full flex flex-col justify-end p-6 sm:p-8 text-white">
                    <span class="text-xs font-semibold uppercase tracking-[0.14em] text-[#93C5FD]">Presensi Cerdas</span>
                    <h3 class="mt-2 font-display font-bold text-2xl sm:text-3xl leading-tight tracking-tight max-w-[24ch]">
                        Hentikan titip absen dengan QR dinamis dan pagar GPS.
                    </h3>
                    <p class="mt-3 text-sm sm:text-base text-[#D7E0EE] leading-relaxed max-w-[52ch]">
                        Token QR bertanda tangan HMAC SHA-256 berganti tiap 30 detik. Sistem memverifikasi jarak siswa terhadap koordinat kampus dengan rumus Haversine, plus kode OTP cadangan 6 digit saat kamera bermasalah.
                    </p>
                </div>
            </article>

            {{-- Right Stacked Pair (5 cols) --}}
            <div class="lg:col-span-5 grid grid-cols-1 gap-5">
                {{-- Cobalt Focal Card --}}
                <article class="rounded-2xl bg-[#1D4ED8] text-white p-6 sm:p-8 flex flex-col justify-between reveal-item">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-[0.14em] text-[#BFDBFE]">Jadwal Pelajaran</span>
                        <h3 class="mt-2.5 font-display font-bold text-2xl leading-tight tracking-tight">
                            Deteksi bentrok sebelum jadwal diterbitkan.
                        </h3>
                        <p class="mt-3 text-sm text-[#DBEAFE] leading-relaxed">
                            Setiap penambahan jam mengajar langsung memeriksa ketersediaan guru, rombongan belajar, dan ruang kelas secara serentak, lengkap dengan tampilan grid mingguan dan ekspor PDF.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-white/15 flex items-center justify-between text-xs font-semibold text-[#DBEAFE]">
                        <span>Validasi guru, kelas &amp; ruang</span>
                        <span>Siap cetak PDF</span>
                    </div>
                </article>

                {{-- Clean Structural White Card --}}
                <article class="rounded-2xl bg-[#F4F6F9] border border-[#E2E8F0] p-6 sm:p-8 flex flex-col justify-between reveal-item">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-[0.14em] text-[#1D4ED8]">e-Rapor Kurikulum Merdeka</span>
                        <h3 class="mt-2.5 font-display font-bold text-2xl leading-tight tracking-tight text-[#0B1220]">
                            Olah nilai formatif hingga rapor PDF dalam satu klik.
                        </h3>
                        <p class="mt-3 text-sm text-[#4B5565] leading-relaxed">
                            Bobot harian per Tujuan Pembelajaran (TP), UTS, dan UAS terhitung otomatis lengkap dengan predikat huruf, peringkat kelas, dan penguncian finalisasi oleh admin.
                        </p>
                    </div>
                </article>
            </div>
        </div>

        {{-- Row 2: 5 + 7 Reversed Split --}}
        <div class="mt-5 grid grid-cols-1 lg:grid-cols-12 gap-5">
            {{-- Structured Grade Summary Tile (5 cols) --}}
            <article class="lg:col-span-5 rounded-2xl bg-white border border-[#E2E8F0] p-6 sm:p-8 flex flex-col justify-between reveal-item">
                <div>
                    <h3 class="font-display font-bold text-2xl leading-tight tracking-tight text-[#0B1220]">
                        Portal khusus bagi orang tua dan wali murid.
                    </h3>
                    <p class="mt-3 text-sm text-[#4B5565] leading-relaxed">
                        Wali murid memantau kehadiran harian, jadwal pelajaran, capaian nilai, pengumuman sekolah, hingga mengunduh rapor PDF anak secara mandiri.
                    </p>
                </div>

                <ul class="mt-6 space-y-2.5 text-sm">
                    <li class="flex items-center justify-between py-2.5 px-3.5 rounded-lg bg-[#F4F6F9]">
                        <span class="font-medium text-[#0B1220]">Satu akun multi-anak</span>
                        <span class="text-xs font-semibold text-[#1D4ED8]">Pindah profil instan</span>
                    </li>
                    <li class="flex items-center justify-between py-2.5 px-3.5 rounded-lg bg-[#F4F6F9]">
                        <span class="font-medium text-[#0B1220]">Otorisasi AnakPolicy</span>
                        <span class="text-xs font-semibold text-[#047857]">Data anak terisolasi</span>
                    </li>
                    <li class="flex items-center justify-between py-2.5 px-3.5 rounded-lg bg-[#F4F6F9]">
                        <span class="font-medium text-[#0B1220]">Pengumuman &amp; kalender</span>
                        <span class="text-xs font-semibold text-[#4B5565]">Notifikasi langsung</span>
                    </li>
                </ul>
            </article>

            {{-- Lab Photography Tile (7 cols) --}}
            <article class="lg:col-span-7 relative rounded-2xl overflow-hidden min-h-[340px] bg-[#0B1220] group reveal-item">
                <img
                    src="{{ asset('images/sma_lab.webp') }}"
                    alt="Siswa SMA melakukan praktikum di laboratorium sains"
                    width="800"
                    height="600"
                    loading="lazy"
                    decoding="async"
                    class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.03]"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-[#0B1220]/92 via-[#0B1220]/35 to-transparent"></div>
                <div class="relative z-10 h-full flex flex-col justify-end p-6 sm:p-8 text-white">
                    <h3 class="font-display font-bold text-2xl sm:text-3xl leading-tight tracking-tight max-w-[26ch]">
                        Rekam jejak belajar dari kelas hingga laboratorium.
                    </h3>
                    <p class="mt-2.5 text-sm sm:text-base text-[#D7E0EE] max-w-[52ch]">
                        Pengumuman multi-target, kalender akademik bersama, dan pusat notifikasi menjaga seluruh warga sekolah tetap selaras sepanjang semester.
                    </p>
                </div>
            </article>
        </div>
    </section>

    {{-- SECTION 2: INTERACTIVE PRODUCT WORKBENCH --}}
    <section id="modul" class="scroll-mt-20 bg-[#F4F6F9] border-y border-[#E2E8F0]">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 py-20 lg:py-28">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10 reveal-item">
                <div class="max-w-xl">
                    <h2 class="font-display font-extrabold text-3xl sm:text-4xl tracking-[-0.03em] text-[#0B1220]">
                        Lihat langsung cara kerjanya.
                    </h2>
                    <p class="mt-2.5 text-base text-[#4B5565]">
                        Simulasi interaktif menggunakan data ilustrasi untuk menggambarkan alur kerja harian di dalam SIAKAD SMA.
                    </p>
                </div>

                <div class="inline-flex flex-wrap gap-1.5 bg-white border border-[#E2E8F0] p-1.5 rounded-xl" role="tablist" aria-label="Pilih simulasi modul">
                    <button type="button" role="tab" aria-selected="true" aria-controls="panel-presensi" data-tab="panel-presensi"
                        class="preview-tab min-h-[40px] px-4 rounded-lg text-sm font-semibold bg-[#1D4ED8] text-white transition-colors cursor-pointer">
                        Presensi QR
                    </button>
                    <button type="button" role="tab" aria-selected="false" aria-controls="panel-rapor" data-tab="panel-rapor"
                        class="preview-tab min-h-[40px] px-4 rounded-lg text-sm font-semibold text-[#4B5565] hover:text-[#0B1220] transition-colors cursor-pointer">
                        e-Rapor
                    </button>
                    <button type="button" role="tab" aria-selected="false" aria-controls="panel-ortu" data-tab="panel-ortu"
                        class="preview-tab min-h-[40px] px-4 rounded-lg text-sm font-semibold text-[#4B5565] hover:text-[#0B1220] transition-colors cursor-pointer">
                        Portal Wali
                    </button>
                </div>
            </div>

            {{-- Double-Bezel Interactive Stage --}}
            <div class="rounded-[22px] bg-[#E8EDF4] p-2 reveal-item">
                <div class="rounded-[14px] bg-white border border-[#E2E8F0] overflow-hidden">

                    {{-- Panel 1: Presensi QR Interactive Simulation --}}
                    <div id="panel-presensi" role="tabpanel" class="tab-panel active p-6 sm:p-8 lg:p-10">
                        <div class="grid lg:grid-cols-12 gap-8 items-center">
                            <div class="lg:col-span-5 bg-[#0B1220] text-white rounded-xl p-6 flex flex-col items-center text-center">
                                <div class="w-full flex items-center justify-between text-xs text-[#B4C0D3] mb-4">
                                    <span class="font-semibold text-white">Fisika · XI MIPA 1</span>
                                    <span class="px-2 py-0.5 rounded bg-[#047857]/25 text-[#6EE7B7] font-semibold">Simulasi Sesi</span>
                                </div>
                                <div class="w-40 h-40 bg-white p-3 rounded-xl flex items-center justify-center">
                                    <svg class="w-full h-full text-[#0B1220]" viewBox="0 0 100 100" fill="currentColor" aria-hidden="true">
                                        <rect x="6" y="6" width="26" height="26" rx="3" fill="none" stroke="currentColor" stroke-width="6"/>
                                        <rect x="13" y="13" width="12" height="12" rx="1"/>
                                        <rect x="68" y="6" width="26" height="26" rx="3" fill="none" stroke="currentColor" stroke-width="6"/>
                                        <rect x="75" y="13" width="12" height="12" rx="1"/>
                                        <rect x="6" y="68" width="26" height="26" rx="3" fill="none" stroke="currentColor" stroke-width="6"/>
                                        <rect x="13" y="75" width="12" height="12" rx="1"/>
                                        <rect x="42" y="12" width="16" height="6"/>
                                        <rect x="42" y="24" width="8" height="12"/>
                                        <rect x="14" y="42" width="12" height="8"/>
                                        <rect x="32" y="42" width="6" height="16"/>
                                        <rect x="44" y="42" width="14" height="14"/>
                                        <rect x="64" y="42" width="10" height="8"/>
                                        <rect x="80" y="42" width="8" height="16"/>
                                        <rect x="42" y="64" width="8" height="10"/>
                                        <rect x="56" y="64" width="14" height="6"/>
                                        <rect x="76" y="64" width="12" height="16"/>
                                        <rect x="42" y="80" width="18" height="6"/>
                                    </svg>
                                </div>
                                <div class="w-full mt-5">
                                    <div class="flex items-center justify-between text-xs text-[#B4C0D3] mb-1.5">
                                        <span>Rotasi token otomatis</span>
                                        <span id="qr-countdown" class="font-semibold text-white tabular-nums">30 detik</span>
                                    </div>
                                    <div class="h-1.5 rounded-full bg-white/15 overflow-hidden">
                                        <div id="qr-progress" class="h-full bg-[#3B82F6] transition-all duration-1000 ease-linear" style="width: 100%"></div>
                                    </div>
                                    <div class="mt-3.5 pt-3 border-t border-white/10 flex items-center justify-between text-xs">
                                        <span class="text-[#B4C0D3]">OTP Cadangan</span>
                                        <span id="qr-otp" class="font-bold tracking-widest text-white tabular-nums">482 910</span>
                                    </div>
                                </div>
                            </div>

                            <div class="lg:col-span-7 space-y-6">
                                <div>
                                    <h3 class="font-display font-bold text-2xl text-[#0B1220]">Verifikasi berlapis dalam hitungan detik</h3>
                                    <p class="mt-2 text-sm text-[#4B5565] leading-relaxed">
                                        Guru membuka sesi dari jadwal aktif, lalu layar menampilkan QR yang terus berotasi. Siswa memindai dari ponsel dan sistem langsung mencocokkan token serta koordinat GPS sekolah.
                                    </p>
                                </div>

                                <div class="grid sm:grid-cols-2 gap-3.5 text-sm">
                                    <div class="p-4 rounded-xl bg-[#F4F6F9] border border-[#E2E8F0]">
                                        <p class="text-xs font-semibold text-[#4B5565]">Enkripsi Token</p>
                                        <p class="mt-1 font-bold text-[#0B1220]">HMAC SHA-256</p>
                                        <p class="mt-1 text-xs text-[#4B5565]">Tangkapan layar QR kedaluwarsa otomatis setelah 30 detik.</p>
                                    </div>
                                    <div class="p-4 rounded-xl bg-[#F4F6F9] border border-[#E2E8F0]">
                                        <p class="text-xs font-semibold text-[#4B5565]">Pagar Lokasi</p>
                                        <p class="mt-1 font-bold text-[#047857]">Haversine GPS 100 m</p>
                                        <p class="mt-1 text-xs text-[#4B5565]">Permintaan di luar radius atau akurasi tidak valid ditolak.</p>
                                    </div>
                                    <div class="p-4 rounded-xl bg-[#F4F6F9] border border-[#E2E8F0]">
                                        <p class="text-xs font-semibold text-[#4B5565]">Kontrol Guru</p>
                                        <p class="mt-1 font-bold text-[#0B1220]">Override &amp; Tolak</p>
                                        <p class="mt-1 text-xs text-[#4B5565]">Guru dapat mencatat sakit, izin, atau mengoreksi status siswa.</p>
                                    </div>
                                    <div class="p-4 rounded-xl bg-[#F4F6F9] border border-[#E2E8F0]">
                                        <p class="text-xs font-semibold text-[#4B5565]">Pembaruan Langsung</p>
                                        <p class="mt-1 font-bold text-[#0B1220]">Pantauan Kelas Live</p>
                                        <p class="mt-1 text-xs text-[#4B5565]">Daftar kehadiran masuk diperbarui otomatis di layar guru.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Panel 2: e-Rapor Preview --}}
                    <div id="panel-rapor" role="tabpanel" class="tab-panel p-6 sm:p-8 lg:p-10">
                        <div class="flex flex-wrap items-center justify-between gap-4 pb-5 border-b border-[#E2E8F0]">
                            <div>
                                <h3 class="font-display font-bold text-2xl text-[#0B1220]">Ringkasan Capaian Semester (Contoh Ilustrasi)</h3>
                                <p class="text-sm text-[#4B5565] mt-1">Komputasi otomatis dari nilai formatif, UTS, dan UAS sesuai bobot mata pelajaran.</p>
                            </div>
                            <span class="px-3 py-1.5 rounded-lg bg-[#EFF6FF] text-[#1D4ED8] text-xs font-semibold border border-[#BFDBFE]">
                                Ekspor PDF Standar A4
                            </span>
                        </div>

                        <div class="mt-6 overflow-x-auto">
                            <table class="w-full text-left text-sm tabular-nums min-w-[560px]">
                                <thead>
                                    <tr class="border-b border-[#E2E8F0] text-xs font-semibold uppercase tracking-wider text-[#4B5565]">
                                        <th class="py-3 pr-4">Mata Pelajaran</th>
                                        <th class="py-3 px-4">Rata-rata TP</th>
                                        <th class="py-3 px-4">UTS</th>
                                        <th class="py-3 px-4">UAS</th>
                                        <th class="py-3 px-4">Nilai Akhir</th>
                                        <th class="py-3 pl-4 text-right">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#F1F5F9]">
                                    <tr class="hover:bg-[#F8FAFC]">
                                        <td class="py-3.5 pr-4 font-semibold text-[#0B1220]">Matematika Tingkat Lanjut</td>
                                        <td class="py-3.5 px-4 text-[#4B5565]">88</td>
                                        <td class="py-3.5 px-4 text-[#4B5565]">86</td>
                                        <td class="py-3.5 px-4 text-[#4B5565]">92</td>
                                        <td class="py-3.5 px-4 font-bold text-[#0B1220]">89 (A)</td>
                                        <td class="py-3.5 pl-4 text-right"><span class="px-2.5 py-1 rounded-md bg-[#ECFDF5] text-[#047857] text-xs font-semibold">Tuntas</span></td>
                                    </tr>
                                    <tr class="hover:bg-[#F8FAFC]">
                                        <td class="py-3.5 pr-4 font-semibold text-[#0B1220]">Fisika</td>
                                        <td class="py-3.5 px-4 text-[#4B5565]">87</td>
                                        <td class="py-3.5 px-4 text-[#4B5565]">85</td>
                                        <td class="py-3.5 px-4 text-[#4B5565]">90</td>
                                        <td class="py-3.5 px-4 font-bold text-[#0B1220]">88 (A)</td>
                                        <td class="py-3.5 pl-4 text-right"><span class="px-2.5 py-1 rounded-md bg-[#ECFDF5] text-[#047857] text-xs font-semibold">Tuntas</span></td>
                                    </tr>
                                    <tr class="hover:bg-[#F8FAFC]">
                                        <td class="py-3.5 pr-4 font-semibold text-[#0B1220]">Bahasa Inggris</td>
                                        <td class="py-3.5 px-4 text-[#4B5565]">92</td>
                                        <td class="py-3.5 px-4 text-[#4B5565]">91</td>
                                        <td class="py-3.5 px-4 text-[#4B5565]">94</td>
                                        <td class="py-3.5 px-4 font-bold text-[#0B1220]">92 (A)</td>
                                        <td class="py-3.5 pl-4 text-right"><span class="px-2.5 py-1 rounded-md bg-[#ECFDF5] text-[#047857] text-xs font-semibold">Tuntas</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Panel 3: Interactive Multi-Child Parent Switcher --}}
                    <div id="panel-ortu" role="tabpanel" class="tab-panel p-6 sm:p-8 lg:p-10">
                        <div class="grid lg:grid-cols-12 gap-8 items-start">
                            <div class="lg:col-span-5 space-y-4">
                                <h3 class="font-display font-bold text-2xl text-[#0B1220]">Pengalih profil multi-anak</h3>
                                <p class="text-sm text-[#4B5565] leading-relaxed">
                                    Orang tua yang memiliki lebih dari satu anak di sekolah cukup masuk dengan satu akun. Klik profil ilustrasi di bawah untuk melihat perpindahan konteks data.
                                </p>
                                <div class="flex gap-2 pt-1">
                                    <button type="button" data-child="anak-1" class="child-switch min-h-[42px] px-4 rounded-lg bg-[#0B1220] text-white text-xs font-semibold transition-colors cursor-pointer">
                                        Siswa A (XI MIPA 1)
                                    </button>
                                    <button type="button" data-child="anak-2" class="child-switch min-h-[42px] px-4 rounded-lg bg-[#F4F6F9] text-[#4B5565] border border-[#E2E8F0] hover:text-[#0B1220] text-xs font-semibold transition-colors cursor-pointer">
                                        Siswa B (X-3)
                                    </button>
                                </div>
                            </div>

                            <div class="lg:col-span-7 rounded-xl bg-[#F4F6F9] border border-[#E2E8F0] p-5 sm:p-6">
                                <div id="child-view-1" class="space-y-4">
                                    <div class="flex items-center justify-between pb-3.5 border-b border-[#E2E8F0]">
                                        <div>
                                            <p class="font-display font-bold text-lg text-[#0B1220]">Siswa A (Ilustrasi)</p>
                                            <p class="text-xs text-[#4B5565]">Kelas XI MIPA 1 · Semester Genap</p>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-md bg-[#ECFDF5] text-[#047857] text-xs font-semibold">Hadir Hari Ini</span>
                                    </div>
                                    <div class="grid sm:grid-cols-3 gap-3 text-sm">
                                        <div class="bg-white p-3.5 rounded-lg border border-[#E2E8F0]">
                                            <p class="text-xs text-[#4B5565]">Presensi Masuk</p>
                                            <p class="mt-1 font-bold text-[#0B1220] tabular-nums">06:48 WIB</p>
                                        </div>
                                        <div class="bg-white p-3.5 rounded-lg border border-[#E2E8F0]">
                                            <p class="text-xs text-[#4B5565]">Jadwal Hari Ini</p>
                                            <p class="mt-1 font-bold text-[#0B1220]">4 Mata Pelajaran</p>
                                        </div>
                                        <div class="bg-white p-3.5 rounded-lg border border-[#E2E8F0]">
                                            <p class="text-xs text-[#4B5565]">Status Rapor</p>
                                            <p class="mt-1 font-bold text-[#1D4ED8]">Siap Diunduh</p>
                                        </div>
                                    </div>
                                </div>

                                <div id="child-view-2" class="hidden space-y-4">
                                    <div class="flex items-center justify-between pb-3.5 border-b border-[#E2E8F0]">
                                        <div>
                                            <p class="font-display font-bold text-lg text-[#0B1220]">Siswa B (Ilustrasi)</p>
                                            <p class="text-xs text-[#4B5565]">Kelas X-3 · Semester Genap</p>
                                        </div>
                                        <span class="px-2.5 py-1 rounded-md bg-[#ECFDF5] text-[#047857] text-xs font-semibold">Hadir Hari Ini</span>
                                    </div>
                                    <div class="grid sm:grid-cols-3 gap-3 text-sm">
                                        <div class="bg-white p-3.5 rounded-lg border border-[#E2E8F0]">
                                            <p class="text-xs text-[#4B5565]">Presensi Masuk</p>
                                            <p class="mt-1 font-bold text-[#0B1220] tabular-nums">06:52 WIB</p>
                                        </div>
                                        <div class="bg-white p-3.5 rounded-lg border border-[#E2E8F0]">
                                            <p class="text-xs text-[#4B5565]">Jadwal Hari Ini</p>
                                            <p class="mt-1 font-bold text-[#0B1220]">5 Mata Pelajaran</p>
                                        </div>
                                        <div class="bg-white p-3.5 rounded-lg border border-[#E2E8F0]">
                                            <p class="text-xs text-[#4B5565]">Pengumuman Baru</p>
                                            <p class="mt-1 font-bold text-[#1D4ED8]">Jadwal PTS</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 3: INTERACTIVE ROLE EXPLORER + PHOTOGRAPHY --}}
    <section id="peran" class="scroll-mt-20 max-w-7xl mx-auto px-5 sm:px-8 py-20 lg:py-28">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            {{-- Left Photo --}}
            <div class="lg:col-span-5 reveal-item">
                <div class="rounded-[22px] bg-[#F4F6F9] p-2 ring-1 ring-[#E2E8F0]">
                    <div class="aspect-[4/4] sm:aspect-[5/4] lg:aspect-[4/4] rounded-[14px] overflow-hidden bg-[#0B1220]">
                        <img
                            src="{{ asset('images/sma_ekskul.webp') }}"
                            alt="Aktivitas siswa dan kegiatan ekstrakurikuler di lingkungan SMA"
                            width="768"
                            height="768"
                            loading="lazy"
                            decoding="async"
                            class="w-full h-full object-cover"
                        >
                    </div>
                </div>
            </div>

            {{-- Right Interactive Role Selector --}}
            <div class="lg:col-span-7 reveal-item">
                <h2 class="font-display font-extrabold text-3xl sm:text-4xl tracking-[-0.03em] text-[#0B1220]">
                    Satu platform, antarmuka berbeda untuk setiap peran.
                </h2>
                <p class="mt-3 text-base text-[#4B5565] leading-relaxed">
                    Dikelola dengan Dynamic RBAC sehingga setiap akun hanya mengakses menu dan data yang sesuai wewenangnya.
                </p>

                <div class="mt-7 flex flex-wrap gap-2" role="tablist" aria-label="Pilih peran pengguna">
                    <button type="button" role="tab" aria-selected="true" data-role="role-admin"
                        class="role-tab min-h-[42px] px-4 rounded-lg bg-[#0B1220] text-white text-sm font-semibold transition-colors cursor-pointer">
                        Admin TU
                    </button>
                    <button type="button" role="tab" aria-selected="false" data-role="role-guru"
                        class="role-tab min-h-[42px] px-4 rounded-lg bg-[#F4F6F9] text-[#4B5565] border border-[#E2E8F0] hover:text-[#0B1220] text-sm font-semibold transition-colors cursor-pointer">
                        Dewan Guru
                    </button>
                    <button type="button" role="tab" aria-selected="false" data-role="role-siswa"
                        class="role-tab min-h-[42px] px-4 rounded-lg bg-[#F4F6F9] text-[#4B5565] border border-[#E2E8F0] hover:text-[#0B1220] text-sm font-semibold transition-colors cursor-pointer">
                        Siswa
                    </button>
                    <button type="button" role="tab" aria-selected="false" data-role="role-ortu"
                        class="role-tab min-h-[42px] px-4 rounded-lg bg-[#F4F6F9] text-[#4B5565] border border-[#E2E8F0] hover:text-[#0B1220] text-sm font-semibold transition-colors cursor-pointer">
                        Orang Tua
                    </button>
                </div>

                <div class="mt-6 rounded-2xl border border-[#E2E8F0] bg-[#F4F6F9] p-6">
                    <div id="role-admin" class="role-panel active">
                        <h3 class="font-display font-bold text-xl text-[#0B1220]">Administrator &amp; Tata Usaha</h3>
                        <ul class="mt-4 grid sm:grid-cols-2 gap-3 text-sm text-[#0B1220]">
                            <li class="bg-white p-3.5 rounded-lg border border-[#E2E8F0]">Kelola data master siswa, guru, orang tua, kelas, dan mapel</li>
                            <li class="bg-white p-3.5 rounded-lg border border-[#E2E8F0]">Susun jadwal pelajaran dengan deteksi bentrok otomatis</li>
                            <li class="bg-white p-3.5 rounded-lg border border-[#E2E8F0]">Finalisasi nilai, ekspor peringkat kelas, dan cetak e-Rapor</li>
                            <li class="bg-white p-3.5 rounded-lg border border-[#E2E8F0]">Atur titik koordinat GPS, peran/izin RBAC, dan periksa audit log</li>
                        </ul>
                    </div>

                    <div id="role-guru" class="role-panel">
                        <h3 class="font-display font-bold text-xl text-[#0B1220]">Dewan Guru &amp; Wali Kelas</h3>
                        <ul class="mt-4 grid sm:grid-cols-2 gap-3 text-sm text-[#0B1220]">
                            <li class="bg-white p-3.5 rounded-lg border border-[#E2E8F0]">Buka sesi presensi QR dinamis dan pantau siswa hadir langsung</li>
                            <li class="bg-white p-3.5 rounded-lg border border-[#E2E8F0]">Koreksi manual status sakit/izin atau tolak presensi tidak sah</li>
                            <li class="bg-white p-3.5 rounded-lg border border-[#E2E8F0]">Input nilai harian (TP), UTS, dan UAS per kelas ampu</li>
                            <li class="bg-white p-3.5 rounded-lg border border-[#E2E8F0]">Lihat jadwal mengajar, kalender akademik, dan ekspor rapor kelas</li>
                        </ul>
                    </div>

                    <div id="role-siswa" class="role-panel">
                        <h3 class="font-display font-bold text-xl text-[#0B1220]">Peserta Didik</h3>
                        <ul class="mt-4 grid sm:grid-cols-2 gap-3 text-sm text-[#0B1220]">
                            <li class="bg-white p-3.5 rounded-lg border border-[#E2E8F0]">Pindai presensi QR lewat kamera ponsel dengan verifikasi GPS</li>
                            <li class="bg-white p-3.5 rounded-lg border border-[#E2E8F0]">Pantau jadwal pelajaran mingguan dan rekap kehadiran pribadi</li>
                            <li class="bg-white p-3.5 rounded-lg border border-[#E2E8F0]">Periksa nilai formatif/sumatif dan unduh e-Rapor PDF pribadi</li>
                            <li class="bg-white p-3.5 rounded-lg border border-[#E2E8F0]">Terima pengumuman sekolah dan agenda kalender akademik</li>
                        </ul>
                    </div>

                    <div id="role-ortu" class="role-panel">
                        <h3 class="font-display font-bold text-xl text-[#0B1220]">Orang Tua &amp; Wali Murid</h3>
                        <ul class="mt-4 grid sm:grid-cols-2 gap-3 text-sm text-[#0B1220]">
                            <li class="bg-white p-3.5 rounded-lg border border-[#E2E8F0]">Beralih antar-profil anak dari satu akun terhubung</li>
                            <li class="bg-white p-3.5 rounded-lg border border-[#E2E8F0]">Pantau kehadiran harian dan rekap ketidakhadiran anak</li>
                            <li class="bg-white p-3.5 rounded-lg border border-[#E2E8F0]">Lihat perkembangan nilai serta unduh salinan e-Rapor PDF</li>
                            <li class="bg-white p-3.5 rounded-lg border border-[#E2E8F0]">Akses jadwal pelajaran, pengumuman, dan kalender sekolah</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 4: INTEGRITAS DATA + HIGH-IMPACT CLOSING BANNER --}}
    <section id="keamanan" class="scroll-mt-20 max-w-7xl mx-auto px-5 sm:px-8 pb-20 lg:pb-28">
        <div class="grid md:grid-cols-2 gap-6 mb-14 pt-12 border-t border-[#E2E8F0] reveal-item">
            <div>
                <h2 class="font-display font-bold text-2xl sm:text-3xl tracking-tight text-[#0B1220]">
                    Jejak audit permanen untuk setiap mutasi data akademik.
                </h2>
                <p class="mt-3 text-sm sm:text-base text-[#4B5565] leading-relaxed">
                    Perubahan nilai, koreksi presensi, dan pengaturan jadwal dicatat secara <em>append-only</em> lengkap dengan identitas pelaku, waktu kejadian, serta perbandingan data lama dan baru.
                </p>
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                <div class="rounded-xl bg-[#F4F6F9] border border-[#E2E8F0] p-5">
                    <p class="font-display font-bold text-base text-[#0B1220]">Isolasi Data Wali</p>
                    <p class="mt-1.5 text-sm text-[#4B5565] leading-relaxed">
                        Kebijakan otorisasi ketat memastikan wali murid hanya membuka catatan anak yang sah tertaut di akunnya.
                    </p>
                </div>
                <div class="rounded-xl bg-[#F4F6F9] border border-[#E2E8F0] p-5">
                    <p class="font-display font-bold text-base text-[#0B1220]">Akses Terkendali</p>
                    <p class="mt-1.5 text-sm text-[#4B5565] leading-relaxed">
                        Role dan izin operasional dapat disesuaikan oleh administrator tanpa mengubah kode sistem.
                    </p>
                </div>
            </div>
        </div>

        {{-- Photo-Backed Architectural Closing Banner --}}
        <div class="relative rounded-2xl overflow-hidden bg-[#0B1220] text-white reveal-item">
            <img
                src="{{ asset('images/sma_upacara.webp') }}"
                alt="Upacara bendera dan warga Sekolah Menengah Atas"
                width="1024"
                height="640"
                loading="lazy"
                decoding="async"
                class="absolute inset-0 w-full h-full object-cover object-center opacity-35"
            >
            <div class="relative z-10 px-6 py-12 sm:px-12 sm:py-16 lg:px-16 lg:py-20 bg-gradient-to-r from-[#0B1220]/95 via-[#0B1220]/80 to-[#1D4ED8]/45 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
                <div class="max-w-xl">
                    <h2 class="font-display font-extrabold text-3xl sm:text-4xl leading-[1.08] tracking-[-0.03em] text-white">
                        Mulai operasional akademik yang lebih tertata hari ini.
                    </h2>
                    <p class="mt-3.5 text-sm sm:text-base text-[#D7E0EE] leading-relaxed">
                        Masuk menggunakan akun resmi sekolah Anda atau uji seluruh peran langsung melalui halaman portal masuk.
                    </p>
                </div>
                <div class="shrink-0">
                    @auth
                        <a href="{{ $dashboardRoute }}" class="inline-flex items-center justify-center min-h-[50px] px-7 rounded-lg bg-white text-[#0B1220] text-sm font-bold hover:bg-[#EFF6FF] active:scale-[0.98] transition-all whitespace-nowrap">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center min-h-[50px] px-7 rounded-lg bg-white text-[#0B1220] text-sm font-bold hover:bg-[#EFF6FF] active:scale-[0.98] transition-all whitespace-nowrap">
                            Masuk ke Portal
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>
</main>

{{-- CLEAN ARCHITECTURAL FOOTER --}}
<footer class="border-t border-[#E2E8F0] bg-white">
    <div class="max-w-7xl mx-auto px-5 sm:px-8 py-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-sm text-[#4B5565]">
        <div class="flex items-center gap-2.5">
            <span class="font-display font-bold text-[#0B1220]">SIAKAD SMA</span>
            <span class="text-[#CBD5E1]">/</span>
            <span>Sistem Informasi Akademik Sekolah Menengah Atas</span>
        </div>
        <div class="flex flex-wrap items-center gap-6">
            <a href="#fitur" class="hover:text-[#0B1220] transition-colors">Kemampuan</a>
            <a href="#modul" class="hover:text-[#0B1220] transition-colors">Pratinjau</a>
            <a href="#peran" class="hover:text-[#0B1220] transition-colors">Akses Peran</a>
            <a href="{{ route('login') }}" class="font-semibold text-[#1D4ED8] hover:text-[#1E40AF] transition-colors">Masuk</a>
            <span>&copy; {{ date('Y') }}</span>
        </div>
    </div>
</footer>

<script>
(function () {
    // 1. Mobile Navigation Toggle
    var toggle = document.getElementById('menu-toggle');
    var menu = document.getElementById('mobile-menu');
    if (toggle && menu) {
        var setOpen = function (open) {
            menu.classList.toggle('hidden', !open);
            toggle.setAttribute('aria-expanded', String(open));
        };
        toggle.addEventListener('click', function () { setOpen(menu.classList.contains('hidden')); });
        menu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () { setOpen(false); });
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') setOpen(false);
        });
    }

    // 2. Product Workbench Tabs (clean active/inactive states, zero hover bug)
    var tabs = document.querySelectorAll('.preview-tab');
    var panels = document.querySelectorAll('.tab-panel');
    tabs.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var targetId = btn.getAttribute('data-tab');
            tabs.forEach(function (t) {
                var active = t === btn;
                t.setAttribute('aria-selected', String(active));
                t.classList.toggle('bg-[#1D4ED8]', active);
                t.classList.toggle('text-white', active);
                t.classList.toggle('text-[#4B5565]', !active);
                t.classList.toggle('hover:text-[#0B1220]', !active);
            });
            panels.forEach(function (p) {
                p.classList.toggle('active', p.id === targetId);
            });
        });
    });

    // 3. Interactive Multi-Child Parent Switcher Demo
    var childBtns = document.querySelectorAll('.child-switch');
    var child1 = document.getElementById('child-view-1');
    var child2 = document.getElementById('child-view-2');
    childBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var selected = btn.getAttribute('data-child');
            childBtns.forEach(function (b) {
                var active = b === btn;
                b.classList.toggle('bg-[#0B1220]', active);
                b.classList.toggle('text-white', active);
                b.classList.toggle('bg-[#F4F6F9]', !active);
                b.classList.toggle('text-[#4B5565]', !active);
                b.classList.toggle('border', !active);
                b.classList.toggle('border-[#E2E8F0]', !active);
            });
            if (child1 && child2) {
                child1.classList.toggle('hidden', selected !== 'anak-1');
                child2.classList.toggle('hidden', selected !== 'anak-2');
            }
        });
    });

    // 4. Interactive Role Explorer Tabs
    var roleTabs = document.querySelectorAll('.role-tab');
    var rolePanels = document.querySelectorAll('.role-panel');
    roleTabs.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var targetId = btn.getAttribute('data-role');
            roleTabs.forEach(function (t) {
                var active = t === btn;
                t.setAttribute('aria-selected', String(active));
                t.classList.toggle('bg-[#0B1220]', active);
                t.classList.toggle('text-white', active);
                t.classList.toggle('bg-[#F4F6F9]', !active);
                t.classList.toggle('text-[#4B5565]', !active);
                t.classList.toggle('border', !active);
                t.classList.toggle('border-[#E2E8F0]', !active);
            });
            rolePanels.forEach(function (p) {
                p.classList.toggle('active', p.id === targetId);
            });
        });
    });

    // 5. Visual QR 30-second rotation simulation (runs only when visible & reduced motion is off)
    var countdownEl = document.getElementById('qr-countdown');
    var progressEl = document.getElementById('qr-progress');
    var otpEl = document.getElementById('qr-otp');
    var prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (countdownEl && progressEl && otpEl && !prefersReduced) {
        var seconds = 30;
        var otps = ['482 910', '731 504', '296 815', '614 329'];
        var otpIdx = 0;
        setInterval(function () {
            seconds -= 1;
            if (seconds <= 0) {
                seconds = 30;
                otpIdx = (otpIdx + 1) % otps.length;
                otpEl.textContent = otps[otpIdx];
            }
            countdownEl.textContent = seconds + ' detik';
            progressEl.style.width = ((seconds / 30) * 100) + '%';
        }, 1000);
    }

    // 6. Lightweight Scroll Reveal (below-the-fold only, unobserve immediately)
    if (!prefersReduced && 'IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08 });
        document.querySelectorAll('.reveal-item').forEach(function (el) { io.observe(el); });
    } else {
        document.querySelectorAll('.reveal-item').forEach(function (el) { el.classList.add('is-visible'); });
    }
})();
</script>
</body>
</html>

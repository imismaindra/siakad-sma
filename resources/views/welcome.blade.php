<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD SMA — Sistem Informasi Akademik</title>
    <meta name="description" content="Sistem Informasi Akademik SMA untuk pengelolaan presensi QR berpagar GPS, penjadwalan tanpa bentrok, e-Rapor Kurikulum Merdeka, dan pemantauan wali murid.">
    <meta property="og:title" content="SIAKAD SMA — Sistem Informasi Akademik">
    <meta property="og:description" content="Platform administrasi akademik terpadu bagi Tata Usaha, Guru, Siswa, dan Orang Tua.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .tab-panel { display: none; }
        .tab-panel.active { display: block; }
    </style>
</head>
<body class="bg-[#F7F6F2] text-[#141B29] font-sans antialiased overflow-x-hidden selection:bg-[#14233C] selection:text-white">
<a href="#konten-utama" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[90] focus:bg-[#14233C] focus:text-white focus:px-4 focus:py-2.5 focus:rounded-md focus:text-sm focus:font-semibold">
    Lewati ke konten utama
</a>

@auth
    @php
        $roleEnum = \App\Enums\UserRole::tryFrom(auth()->user()->role);
        $dashboardRoute = $roleEnum ? route($roleEnum->dashboardRoute()) : route('home');
        $roleLabel = $roleEnum ? $roleEnum->label() : auth()->user()->role;
    @endphp
@endauth

{{-- SOLID DOCKED HEADER --}}
<header class="sticky top-0 z-40 bg-[#F7F6F2] border-b border-[#E2E0D8]">
    <nav class="max-w-6xl mx-auto px-5 sm:px-6 h-16 flex items-center justify-between gap-6" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" class="flex items-baseline gap-2.5 shrink-0">
            <span class="font-display font-semibold text-xl tracking-tight text-[#14233C]">SIAKAD SMA</span>
            <span class="hidden sm:inline text-xs font-medium text-[#525B6B]">Portal Akademik</span>
        </a>

        <ul class="hidden md:flex items-center gap-8 text-sm font-medium text-[#525B6B]">
            <li><a href="#layanan" class="hover:text-[#14233C] transition-colors">Layanan</a></li>
            <li><a href="#modul" class="hover:text-[#14233C] transition-colors">Pratinjau Modul</a></li>
            <li><a href="#peran" class="hover:text-[#14233C] transition-colors">Hak Akses</a></li>
            <li><a href="#keamanan" class="hover:text-[#14233C] transition-colors">Akuntabilitas</a></li>
        </ul>

        <div class="flex items-center gap-2.5">
            @auth
                <a href="{{ $dashboardRoute }}" class="inline-flex items-center justify-center min-h-[40px] px-4 rounded-md bg-[#14233C] text-white text-sm font-medium hover:bg-[#1D3557] transition-colors">
                    Dashboard ({{ $roleLabel }})
                </a>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center min-h-[40px] px-5 rounded-md bg-[#14233C] text-white text-sm font-medium hover:bg-[#1D3557] transition-colors">
                    Masuk
                </a>
            @endauth

            <button id="menu-toggle" type="button" class="md:hidden inline-flex items-center justify-center w-11 h-11 rounded-md border border-[#C9C5B9] bg-white text-[#14233C]" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
            </button>
        </div>
    </nav>

    {{-- Mobile Dropdown Menu --}}
    <div id="mobile-menu" class="hidden md:hidden border-t border-[#E2E0D8] bg-white px-5 py-4">
        <ul class="space-y-1 text-sm font-medium text-[#141B29]">
            <li><a href="#layanan" class="block py-2.5 hover:text-[#B45309]">Layanan</a></li>
            <li><a href="#modul" class="block py-2.5 hover:text-[#B45309]">Pratinjau Modul</a></li>
            <li><a href="#peran" class="block py-2.5 hover:text-[#B45309]">Hak Akses</a></li>
            <li><a href="#keamanan" class="block py-2.5 hover:text-[#B45309]">Akuntabilitas</a></li>
        </ul>
    </div>
</header>

<main id="konten-utama">
    {{-- HERO: EDITORIAL SPLIT WITH REAL PHOTOGRAPHY --}}
    <section class="max-w-6xl mx-auto px-5 sm:px-6 pt-12 pb-16 lg:pt-20 lg:pb-24">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-12 items-end">
            <div class="lg:col-span-7">
                <p class="text-sm font-medium text-[#92400E] mb-4">Sistem Informasi Akademik Sekolah Menengah Atas</p>
                <h1 class="font-display font-semibold text-4xl sm:text-5xl lg:text-[3.5rem] leading-[1.08] tracking-[-0.025em] text-[#14233C] max-w-[18ch]">
                    Administrasi sekolah yang tertib, cepat, dan mudah dipantau.
                </h1>
                <p class="mt-6 text-base sm:text-lg leading-relaxed text-[#525B6B] max-w-[54ch]">
                    Satu ruang kerja untuk mencatat kehadiran harian dengan QR dinamis dan validasi GPS, menyusun jadwal tanpa bentrok, menerbitkan e-Rapor Kurikulum Merdeka, serta memberi akses transparan kepada orang tua murid.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    @auth
                        <a href="{{ $dashboardRoute }}" class="inline-flex items-center justify-center min-h-[46px] px-6 rounded-md bg-[#14233C] text-white text-sm font-semibold hover:bg-[#1D3557] transition-colors">
                            Lanjutkan ke Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center min-h-[46px] px-6 rounded-md bg-[#14233C] text-white text-sm font-semibold hover:bg-[#1D3557] transition-colors">
                            Masuk ke Portal Akademik
                        </a>
                    @endauth
                    <a href="#modul" class="inline-flex items-center justify-center min-h-[46px] px-6 rounded-md border border-[#C9C5B9] bg-white text-[#141B29] text-sm font-medium hover:bg-[#F1EFE9] transition-colors">
                        Lihat Pratinjau Modul
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <figure class="border border-[#E2E0D8] bg-white p-2 rounded-lg">
                    <div class="aspect-[4/3] overflow-hidden rounded-sm bg-[#E9E6DE]">
                        <img
                            src="{{ asset('images/sma_hero.webp') }}"
                            alt="Suasana kegiatan belajar dan lingkungan Sekolah Menengah Atas"
                            width="800"
                            height="600"
                            fetchpriority="high"
                            decoding="async"
                            class="w-full h-full object-cover"
                        >
                    </div>
                    <figcaption class="px-2 pt-2.5 pb-1 flex items-center justify-between gap-4 text-xs text-[#525B6B]">
                        <span>Operasional harian Tata Usaha, Guru, Siswa, dan Wali Murid</span>
                        <span class="font-medium text-[#14233C] shrink-0">Kurikulum Merdeka</span>
                    </figcaption>
                </figure>
            </div>
        </div>

        {{-- Ruled Fact Strip (real system parameters only) --}}
        <dl class="mt-14 pt-8 border-t border-[#E2E0D8] grid grid-cols-2 lg:grid-cols-4 gap-8">
            <div>
                <dt class="text-xs font-medium text-[#525B6B]">Rotasi Token Presensi</dt>
                <dd class="mt-1 font-display font-semibold text-2xl text-[#14233C]">30 detik</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-[#525B6B]">Radius Geofence GPS</dt>
                <dd class="mt-1 font-display font-semibold text-2xl text-[#14233C]">100 meter</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-[#525B6B]">Peran Pengguna</dt>
                <dd class="mt-1 font-display font-semibold text-2xl text-[#14233C]">4 tingkat</dd>
            </div>
            <div>
                <dt class="text-xs font-medium text-[#525B6B]">Format Laporan</dt>
                <dd class="mt-1 font-display font-semibold text-2xl text-[#14233C]">PDF A4</dd>
            </div>
        </dl>
    </section>

    {{-- LAYANAN UTAMA: RULED EDITORIAL ROWS --}}
    <section id="layanan" class="scroll-mt-16 bg-white border-y border-[#E2E0D8]">
        <div class="max-w-6xl mx-auto px-5 sm:px-6 py-20 lg:py-24">
            <div class="max-w-2xl mb-14">
                <h2 class="font-display font-semibold text-3xl sm:text-4xl tracking-[-0.02em] text-[#14233C]">
                    Tiga pekerjaan inti sekolah dalam satu sistem teratur.
                </h2>
                <p class="mt-3 text-[#525B6B] text-base leading-relaxed">
                    Dirancang agar guru tidak lagi menyalin rekap absensi dari kertas dan tata usaha dapat memastikan tidak ada jadwal yang bertabrakan.
                </p>
            </div>

            <div class="divide-y divide-[#E2E0D8]">
                {{-- Row 1 --}}
                <div class="py-10 lg:py-12 grid lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-1 font-display text-2xl text-[#92400E]">01</div>
                    <div class="lg:col-span-6">
                        <h3 class="font-display font-semibold text-2xl text-[#14233C]">Presensi QR dinamis &amp; pagar lokasi GPS</h3>
                        <p class="mt-3 text-sm sm:text-base text-[#525B6B] leading-relaxed max-w-[56ch]">
                            Kode QR bertanda tangan HMAC SHA-256 berganti otomatis setiap 30 detik sehingga tangkapan layar tidak dapat dibagikan. Jarak siswa dihitung dengan rumus Haversine terhadap titik koordinat sekolah, lengkap dengan kode OTP cadangan apabila kamera perangkat bermasalah.
                        </p>
                    </div>
                    <div class="lg:col-span-5">
                        <div class="aspect-[16/10] overflow-hidden rounded-md bg-[#E9E6DE] border border-[#E2E0D8]">
                            <img
                                src="{{ asset('images/sma_kelas.webp') }}"
                                alt="Siswa SMA mengikuti pembelajaran di ruang kelas"
                                width="640"
                                height="400"
                                loading="lazy"
                                decoding="async"
                                class="w-full h-full object-cover"
                            >
                        </div>
                    </div>
                </div>

                {{-- Row 2 --}}
                <div class="py-10 lg:py-12 grid lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-1 font-display text-2xl text-[#92400E]">02</div>
                    <div class="lg:col-span-6">
                        <h3 class="font-display font-semibold text-2xl text-[#14233C]">Penilaian otomatis &amp; e-Rapor Kurikulum Merdeka</h3>
                        <p class="mt-3 text-sm sm:text-base text-[#525B6B] leading-relaxed max-w-[56ch]">
                            Guru cukup mengisi nilai formatif per Tujuan Pembelajaran (TP), UTS, dan UAS. Bobot akhir, predikat huruf, status ketuntasan, serta buku rapor PDF ukuran A4 dirangkai otomatis tanpa rumus lembar kerja terpisah.
                        </p>
                    </div>
                    <div class="lg:col-span-5">
                        <div class="aspect-[16/10] overflow-hidden rounded-md bg-[#E9E6DE] border border-[#E2E0D8]">
                            <img
                                src="{{ asset('images/sma_lab.webp') }}"
                                alt="Kegiatan praktikum di laboratorium sekolah"
                                width="640"
                                height="400"
                                loading="lazy"
                                decoding="async"
                                class="w-full h-full object-cover"
                            >
                        </div>
                    </div>
                </div>

                {{-- Row 3 --}}
                <div class="py-10 lg:py-12 grid lg:grid-cols-12 gap-8 items-start">
                    <div class="lg:col-span-1 font-display text-2xl text-[#92400E]">03</div>
                    <div class="lg:col-span-6">
                        <h3 class="font-display font-semibold text-2xl text-[#14233C]">Pemantauan harian untuk orang tua &amp; wali murid</h3>
                        <p class="mt-3 text-sm sm:text-base text-[#525B6B] leading-relaxed max-w-[56ch]">
                            Wali murid memiliki akun sendiri untuk melihat riwayat kehadiran, izin, sakit, nilai tugas, jadwal pelajaran, pengumuman resmi, dan mengunduh rapor anak. Satu akun dapat menautkan lebih dari satu anak dengan pengalihan profil instan.
                        </p>
                    </div>
                    <div class="lg:col-span-5">
                        <div class="border border-[#E2E0D8] bg-[#F7F6F2] rounded-md p-5 space-y-3 text-sm">
                            <p class="text-xs font-semibold text-[#525B6B] uppercase tracking-wider">Cakupan Portal Wali Murid</p>
                            <ul class="space-y-2 text-[#141B29]">
                                <li class="flex justify-between gap-4 border-b border-[#E2E0D8] pb-2">
                                    <span>Riwayat Kehadiran</span>
                                    <span class="text-[#525B6B]">Harian &amp; Rekap</span>
                                </li>
                                <li class="flex justify-between gap-4 border-b border-[#E2E0D8] pb-2">
                                    <span>Perkembangan Nilai</span>
                                    <span class="text-[#525B6B]">Formatif &amp; Sumatif</span>
                                </li>
                                <li class="flex justify-between gap-4">
                                    <span>Multi-Anak</span>
                                    <span class="text-[#525B6B]">1 Akun Terhubung</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- INTERACTIVE LEDGER PREVIEW (LIGHT, HONEST, NO FAKE WINDOW CHROME) --}}
    <section id="modul" class="scroll-mt-16 max-w-6xl mx-auto px-5 sm:px-6 py-20 lg:py-24">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
            <div class="max-w-xl">
                <h2 class="font-display font-semibold text-3xl sm:text-4xl tracking-[-0.02em] text-[#14233C]">
                    Pratinjau ringkas alur kerja sistem.
                </h2>
                <p class="mt-2.5 text-[#525B6B] text-base">
                    Contoh data ilustratif untuk memperlihatkan bagaimana presensi, e-Rapor, dan informasi wali murid disajikan.
                </p>
            </div>

            <div class="inline-flex border border-[#C9C5B9] bg-white p-1 rounded-md" role="tablist" aria-label="Pilih contoh modul">
                <button type="button" role="tab" aria-selected="true" aria-controls="panel-presensi" data-tab="panel-presensi"
                    class="preview-tab min-h-[38px] px-4 rounded-sm text-sm font-medium bg-[#14233C] text-white transition-colors cursor-pointer">
                    Presensi QR
                </button>
                <button type="button" role="tab" aria-selected="false" aria-controls="panel-rapor" data-tab="panel-rapor"
                    class="preview-tab min-h-[38px] px-4 rounded-sm text-sm font-medium text-[#525B6B] hover:text-[#14233C] transition-colors cursor-pointer">
                    e-Rapor
                </button>
                <button type="button" role="tab" aria-selected="false" aria-controls="panel-ortu" data-tab="panel-ortu"
                    class="preview-tab min-h-[38px] px-4 rounded-sm text-sm font-medium text-[#525B6B] hover:text-[#14233C] transition-colors cursor-pointer">
                    Wali Murid
                </button>
            </div>
        </div>

        <div class="bg-white border border-[#E2E0D8] rounded-lg overflow-hidden">
            {{-- Panel 1: Presensi --}}
            <div id="panel-presensi" role="tabpanel" class="tab-panel active p-6 sm:p-8">
                <div class="grid md:grid-cols-12 gap-8 items-start">
                    <div class="md:col-span-5 space-y-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-[#92400E]">Contoh Sesi Aktif</p>
                            <h3 class="mt-1 font-display font-semibold text-2xl text-[#14233C]">Fisika, Kelas XI MIPA 1</h3>
                            <p class="text-sm text-[#525B6B] mt-1">Jam ke 1-2 · Lab Fisika · Contoh ilustrasi</p>
                        </div>
                        <dl class="divide-y divide-[#ECEAE3] text-sm border-y border-[#ECEAE3]">
                            <div class="py-2.5 flex justify-between">
                                <dt class="text-[#525B6B]">Masa berlaku token</dt>
                                <dd class="font-semibold text-[#141B29] tabular-nums">30 detik</dd>
                            </div>
                            <div class="py-2.5 flex justify-between">
                                <dt class="text-[#525B6B]">Radius kampus</dt>
                                <dd class="font-semibold text-[#141B29] tabular-nums">100 meter</dd>
                            </div>
                            <div class="py-2.5 flex justify-between">
                                <dt class="text-[#525B6B]">Metode cadangan</dt>
                                <dd class="font-semibold text-[#141B29]">Kode OTP 6 digit</dd>
                            </div>
                            <div class="py-2.5 flex justify-between">
                                <dt class="text-[#525B6B]">Verifikasi lokasi</dt>
                                <dd class="font-semibold text-[#065F46]">Formula Haversine</dd>
                            </div>
                        </dl>
                    </div>
                    <div class="md:col-span-7 overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-[#E2E0D8] text-xs font-semibold uppercase tracking-wider text-[#525B6B]">
                                    <th class="pb-3 pr-4">Tahap</th>
                                    <th class="pb-3 pr-4">Proses di Sistem</th>
                                    <th class="pb-3">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#ECEAE3] text-[#141B29]">
                                <tr>
                                    <td class="py-3 pr-4 font-semibold">1. Buka Sesi</td>
                                    <td class="py-3 pr-4">Guru memilih jadwal aktif</td>
                                    <td class="py-3 text-[#525B6B]">Token HMAC baru dibuat otomatis</td>
                                </tr>
                                <tr>
                                    <td class="py-3 pr-4 font-semibold">2. Pindai</td>
                                    <td class="py-3 pr-4">Siswa memindai QR lewat kamera</td>
                                    <td class="py-3 text-[#525B6B]">Koordinat GPS dikirim bersamaan</td>
                                </tr>
                                <tr>
                                    <td class="py-3 pr-4 font-semibold">3. Validasi</td>
                                    <td class="py-3 pr-4">Cek token &amp; jarak ke sekolah</td>
                                    <td class="py-3 text-[#525B6B]">Di luar radius otomatis ditolak</td>
                                </tr>
                                <tr>
                                    <td class="py-3 pr-4 font-semibold">4. Terekam</td>
                                    <td class="py-3 pr-4">Status hadir muncul di layar guru</td>
                                    <td class="py-3 text-[#525B6B]">Tersedia override manual guru</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Panel 2: e-Rapor --}}
            <div id="panel-rapor" role="tabpanel" class="tab-panel p-6 sm:p-8">
                <div class="flex flex-wrap items-baseline justify-between gap-2 pb-4 border-b border-[#ECEAE3]">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#92400E]">Contoh Buku Nilai</p>
                        <h3 class="mt-1 font-display font-semibold text-2xl text-[#14233C]">Ringkasan Capaian Semester (Ilustrasi)</h3>
                    </div>
                    <span class="text-xs font-medium text-[#525B6B]">Ekspor PDF ukuran A4</span>
                </div>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-left text-sm tabular-nums">
                        <thead>
                            <tr class="border-b border-[#E2E0D8] text-xs font-semibold uppercase tracking-wider text-[#525B6B]">
                                <th class="py-3 pr-4">Mata Pelajaran</th>
                                <th class="py-3 pr-4">Formatif (TP)</th>
                                <th class="py-3 pr-4">UTS</th>
                                <th class="py-3 pr-4">UAS</th>
                                <th class="py-3 text-right">Nilai Akhir</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#ECEAE3] text-[#141B29]">
                            <tr>
                                <td class="py-3 pr-4 font-medium">Matematika</td>
                                <td class="py-3 pr-4 text-[#525B6B]">88, 90, 85</td>
                                <td class="py-3 pr-4">86</td>
                                <td class="py-3 pr-4">92</td>
                                <td class="py-3 text-right font-semibold text-[#065F46]">89 (A)</td>
                            </tr>
                            <tr>
                                <td class="py-3 pr-4 font-medium">Fisika</td>
                                <td class="py-3 pr-4 text-[#525B6B]">86, 88, 89</td>
                                <td class="py-3 pr-4">85</td>
                                <td class="py-3 pr-4">90</td>
                                <td class="py-3 text-right font-semibold text-[#065F46]">88 (A)</td>
                            </tr>
                            <tr>
                                <td class="py-3 pr-4 font-medium">Bahasa Inggris</td>
                                <td class="py-3 pr-4 text-[#525B6B]">92, 90, 94</td>
                                <td class="py-3 pr-4">91</td>
                                <td class="py-3 pr-4">95</td>
                                <td class="py-3 text-right font-semibold text-[#065F46]">92 (A)</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Panel 3: Wali Murid --}}
            <div id="panel-ortu" role="tabpanel" class="tab-panel p-6 sm:p-8">
                <div class="grid md:grid-cols-2 gap-8">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#92400E]">Pemantauan Terpadu</p>
                        <h3 class="mt-1 font-display font-semibold text-2xl text-[#14233C]">Akses terbatas hanya pada data anak sendiri</h3>
                        <p class="mt-3 text-sm text-[#525B6B] leading-relaxed">
                            Setiap akun wali murid diverifikasi melalui kebijakan akses khusus sehingga orang tua tidak dapat melihat catatan akademik milik siswa lain.
                        </p>
                    </div>
                    <ul class="divide-y divide-[#ECEAE3] text-sm border-y border-[#ECEAE3]">
                        <li class="py-3 flex justify-between gap-4">
                            <span class="font-medium text-[#141B29]">Absensi Harian &amp; Rekap</span>
                            <span class="text-[#525B6B]">Hadir, Sakit, Izin, Alpa</span>
                        </li>
                        <li class="py-3 flex justify-between gap-4">
                            <span class="font-medium text-[#141B29]">Jadwal Pelajaran</span>
                            <span class="text-[#525B6B]">Per hari &amp; semester</span>
                        </li>
                        <li class="py-3 flex justify-between gap-4">
                            <span class="font-medium text-[#141B29]">Nilai &amp; Rapor PDF</span>
                            <span class="text-[#525B6B]">Unduh mandiri</span>
                        </li>
                        <li class="py-3 flex justify-between gap-4">
                            <span class="font-medium text-[#141B29]">Pengumuman &amp; Kalender</span>
                            <span class="text-[#525B6B]">Notifikasi langsung</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- MATRIKS PERAN --}}
    <section id="peran" class="scroll-mt-16 bg-white border-y border-[#E2E0D8]">
        <div class="max-w-6xl mx-auto px-5 sm:px-6 py-20 lg:py-24">
            <div class="max-w-xl mb-10">
                <h2 class="font-display font-semibold text-3xl sm:text-4xl tracking-[-0.02em] text-[#14233C]">
                    Pembagian wewenang sesuai peran di sekolah.
                </h2>
                <p class="mt-2.5 text-[#525B6B] text-base">
                    Setiap akun hanya melihat menu dan data yang relevan dengan tanggung jawabnya.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm min-w-[640px]">
                    <thead>
                        <tr class="border-b-2 border-[#14233C] text-xs font-semibold uppercase tracking-wider text-[#14233C]">
                            <th class="py-3.5 pr-4 w-[42%]">Modul &amp; Aktivitas</th>
                            <th class="py-3.5 px-3 text-center">Admin TU</th>
                            <th class="py-3.5 px-3 text-center">Guru</th>
                            <th class="py-3.5 px-3 text-center">Siswa</th>
                            <th class="py-3.5 px-3 text-center">Orang Tua</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E0D8] text-[#141B29]">
                        <tr>
                            <td class="py-3.5 pr-4 font-medium">Data Master (Siswa, Guru, Kelas, Mapel)</td>
                            <td class="py-3.5 px-3 text-center font-semibold text-[#065F46]">Penuh</td>
                            <td class="py-3.5 px-3 text-center text-[#8A909B]">—</td>
                            <td class="py-3.5 px-3 text-center text-[#8A909B]">—</td>
                            <td class="py-3.5 px-3 text-center text-[#8A909B]">—</td>
                        </tr>
                        <tr>
                            <td class="py-3.5 pr-4 font-medium">Penyusunan Jadwal &amp; Deteksi Bentrok</td>
                            <td class="py-3.5 px-3 text-center font-semibold text-[#065F46]">Penuh</td>
                            <td class="py-3.5 px-3 text-center text-[#525B6B]">Lihat</td>
                            <td class="py-3.5 px-3 text-center text-[#525B6B]">Lihat</td>
                            <td class="py-3.5 px-3 text-center text-[#525B6B]">Lihat</td>
                        </tr>
                        <tr>
                            <td class="py-3.5 pr-4 font-medium">Buka Sesi Presensi QR Dinamis</td>
                            <td class="py-3.5 px-3 text-center text-[#525B6B]">Pantau</td>
                            <td class="py-3.5 px-3 text-center font-semibold text-[#065F46]">Penuh</td>
                            <td class="py-3.5 px-3 text-center text-[#8A909B]">—</td>
                            <td class="py-3.5 px-3 text-center text-[#8A909B]">—</td>
                        </tr>
                        <tr>
                            <td class="py-3.5 pr-4 font-medium">Pindai Presensi QR &amp; Validasi GPS</td>
                            <td class="py-3.5 px-3 text-center text-[#8A909B]">—</td>
                            <td class="py-3.5 px-3 text-center text-[#8A909B]">—</td>
                            <td class="py-3.5 px-3 text-center font-semibold text-[#065F46]">Penuh</td>
                            <td class="py-3.5 px-3 text-center text-[#8A909B]">—</td>
                        </tr>
                        <tr>
                            <td class="py-3.5 pr-4 font-medium">Input Nilai Formatif &amp; Sumatif</td>
                            <td class="py-3.5 px-3 text-center text-[#525B6B]">Pantau</td>
                            <td class="py-3.5 px-3 text-center font-semibold text-[#065F46]">Penuh</td>
                            <td class="py-3.5 px-3 text-center text-[#8A909B]">—</td>
                            <td class="py-3.5 px-3 text-center text-[#8A909B]">—</td>
                        </tr>
                        <tr>
                            <td class="py-3.5 pr-4 font-medium">Unduh e-Rapor PDF</td>
                            <td class="py-3.5 px-3 text-center text-[#525B6B]">Semua</td>
                            <td class="py-3.5 px-3 text-center text-[#525B6B]">Perwalian</td>
                            <td class="py-3.5 px-3 text-center font-semibold text-[#065F46]">Pribadi</td>
                            <td class="py-3.5 px-3 text-center font-semibold text-[#065F46]">Data Anak</td>
                        </tr>
                        <tr>
                            <td class="py-3.5 pr-4 font-medium">Pemeriksaan Log Audit Mutasi Data</td>
                            <td class="py-3.5 px-3 text-center font-semibold text-[#065F46]">Penuh</td>
                            <td class="py-3.5 px-3 text-center text-[#8A909B]">—</td>
                            <td class="py-3.5 px-3 text-center text-[#8A909B]">—</td>
                            <td class="py-3.5 px-3 text-center text-[#8A909B]">—</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- AKUNTABILITAS & CTA --}}
    <section id="keamanan" class="scroll-mt-16 max-w-6xl mx-auto px-5 sm:px-6 py-20 lg:py-24">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-14 items-start">
            <div class="lg:col-span-6">
                <h2 class="font-display font-semibold text-3xl sm:text-4xl tracking-[-0.02em] text-[#14233C]">
                    Setiap perubahan nilai dan presensi tercatat permanen.
                </h2>
                <p class="mt-4 text-[#525B6B] text-base leading-relaxed">
                    Sistem menyimpan catatan audit bersifat <em>append-only</em> setiap kali ada koreksi presensi, perubahan nilai, atau pengaturan jadwal. Administrator dapat menelusuri siapa yang mengubah data, kapan waktunya, serta nilai sebelum dan sesudah perubahan.
                </p>
            </div>
            <div class="lg:col-span-6 lg:border-l lg:border-[#E2E0D8] lg:pl-10 space-y-6">
                <div>
                    <h3 class="font-semibold text-base text-[#14233C]">Kontrol akses dinamis (RBAC)</h3>
                    <p class="mt-1.5 text-sm text-[#525B6B] leading-relaxed">
                        Hak akses setiap peran dikelola langsung dari panel administrator sehingga wewenang guru, tata usaha, siswa, dan orang tua tetap terpisah tegas.
                    </p>
                </div>
                <div>
                    <h3 class="font-semibold text-base text-[#14233C]">Perlindungan privasi siswa</h3>
                    <p class="mt-1.5 text-sm text-[#525B6B] leading-relaxed">
                        Otorisasi data anak memastikan wali murid hanya dapat membuka jadwal, absensi, dan rapor peserta didik yang secara resmi tertaut pada akunnya.
                    </p>
                </div>
            </div>
        </div>

        <div class="mt-16 pt-12 border-t border-[#E2E0D8] flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div>
                <h2 class="font-display font-semibold text-2xl sm:text-3xl text-[#14233C]">Siap mengakses portal akademik?</h2>
                <p class="mt-1.5 text-sm text-[#525B6B]">Gunakan akun resmi sekolah untuk masuk ke dashboard sesuai peran Anda.</p>
            </div>
            @auth
                <a href="{{ $dashboardRoute }}" class="inline-flex items-center justify-center min-h-[46px] px-6 rounded-md bg-[#14233C] text-white text-sm font-semibold hover:bg-[#1D3557] transition-colors shrink-0">
                    Buka Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center min-h-[46px] px-6 rounded-md bg-[#14233C] text-white text-sm font-semibold hover:bg-[#1D3557] transition-colors shrink-0">
                    Masuk ke Portal
                </a>
            @endauth
        </div>
    </section>
</main>

{{-- SIMPLE HONEST FOOTER --}}
<footer class="border-t border-[#E2E0D8] bg-white">
    <div class="max-w-6xl mx-auto px-5 sm:px-6 py-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-sm text-[#525B6B]">
        <div>
            <span class="font-display font-semibold text-[#14233C]">SIAKAD SMA</span>
            <span class="mx-2 text-[#C9C5B9]">|</span>
            <span>Sistem Informasi Akademik Sekolah Menengah Atas</span>
        </div>
        <div class="flex flex-wrap items-center gap-6">
            <a href="#layanan" class="hover:text-[#14233C] transition-colors">Layanan</a>
            <a href="#peran" class="hover:text-[#14233C] transition-colors">Hak Akses</a>
            <a href="{{ route('login') }}" class="hover:text-[#14233C] transition-colors font-medium text-[#14233C]">Masuk</a>
            <span>&copy; {{ date('Y') }}</span>
        </div>
    </div>
</footer>

<script>
(function () {
    var toggle = document.getElementById('menu-toggle');
    var menu = document.getElementById('mobile-menu');
    if (toggle && menu) {
        var setOpen = function (open) {
            menu.classList.toggle('hidden', !open);
            toggle.setAttribute('aria-expanded', String(open));
        };
        toggle.addEventListener('click', function () {
            setOpen(menu.classList.contains('hidden'));
        });
        menu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () { setOpen(false); });
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') setOpen(false);
        });
    }

    var tabs = document.querySelectorAll('.preview-tab');
    var panels = document.querySelectorAll('.tab-panel');
    tabs.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var targetId = btn.getAttribute('data-tab');
            tabs.forEach(function (t) {
                var active = t === btn;
                t.setAttribute('aria-selected', String(active));
                t.classList.toggle('bg-[#14233C]', active);
                t.classList.toggle('text-white', active);
                t.classList.toggle('text-[#525B6B]', !active);
                t.classList.toggle('hover:text-[#14233C]', !active);
            });
            panels.forEach(function (p) {
                p.classList.toggle('active', p.id === targetId);
            });
        });
    });
})();
</script>
</body>
</html>

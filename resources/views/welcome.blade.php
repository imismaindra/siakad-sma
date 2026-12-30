<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD SMA | Portal akademik sekolah</title>
    <meta name="description" content="Kelola jadwal, presensi QR, dan rapor dalam satu portal untuk tata usaha, guru, siswa, dan orang tua.">
    <meta property="og:title" content="SIAKAD SMA | Portal akademik sekolah">
    <meta property="og:description" content="Jadwal, presensi QR, dan rapor dalam satu portal untuk sekolah.">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="siakad-public">
@php
    $role = auth()->check() ? AppEnumsUserRole::tryFrom(auth()->user()->role) : null;
    $portalUrl = $role ? route($role->dashboardRoute()) : route('login');
    $portalLabel = $role ? 'Buka dashboard' : 'Masuk ke portal';
    $navigation = ['fitur' => 'Fitur', 'modul' => 'Pratinjau', 'peran' => 'Untuk siapa'];
    $features = [
        ['calendar', 'Jadwal dengan cek bentrok', 'Sistem mengecek jadwal mengajar guru yang bertumpang tindih saat menyusun jadwal. Jadwal yang sama bisa dilihat guru, siswa, dan orang tua.'],
        ['scan', 'Presensi QR per kelas', 'Guru membuka sesi presensi, siswa memindai QR, dan sistem memeriksa lokasi sesuai radius sekolah.'],
        ['report', 'Nilai sampai rapor', 'Catat nilai per komponen, finalisasi hasil semester, lalu unduh rapor PDF dari portal.'],
    ];
    $roles = [
        ['Tata usaha', 'Kelola data guru, siswa, kelas, dan tahun ajaran dari satu ruang kerja.'],
        ['Guru', 'Lihat jadwal mengajar, buka sesi presensi, dan isi nilai kelas.'],
        ['Siswa', 'Cek jadwal hari ini, pindai QR presensi, dan lihat nilai.'],
        ['Orang tua', 'Pantau jadwal, kehadiran, dan nilai anak melalui akun wali.'],
    ];
@endphp

<a class="siakad-skip" href="#konten-utama">Lewati ke konten utama</a>
<header class="public-header">
    <div class="public-wrap public-header-inner">
        <x-siakad-brand :href="route('home')" />
        <nav class="public-nav" id="public-nav" aria-label="Navigasi utama">
            @foreach($navigation as $anchor => $label)
                <a href="#{{ $anchor }}">{{ $label }}</a>
            @endforeach
        </nav>
        <div class="public-header-actions">
            <a class="public-button public-button-outline" href="{{ $portalUrl }}">{{ $role ? 'Dashboard' : 'Masuk' }} <x-siakad-icon name="diagonal" /></a>
            <button class="public-menu" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="public-nav" data-public-menu>
                <x-siakad-icon name="menu" />
            </button>
        </div>
    </div>
</header>

<main id="konten-utama" tabindex="-1">
    <section class="public-wrap public-hero" aria-labelledby="hero-heading">
        <div class="hero-copy">
            <p class="public-kicker"><span></span> Sistem informasi akademik SMA</p>
            <h1 id="hero-heading">Satu portal,<em>satu sekolah.</em></h1>
            <p class="hero-description">Dari jadwal pelajaran dan presensi QR hingga rapor semester. Kelola kegiatan akademik dan bagikan informasinya ke guru, siswa, dan orang tua.</p>
            <div class="hero-actions">
                <a class="public-button public-button-primary" href="{{ $role ? $portalUrl : route('login').'#demo' }}">{{ $role ? $portalLabel : 'Coba akun demo' }} <x-siakad-icon name="arrow" /></a>
                <a class="public-text-link" href="#fitur">Jelajahi fitur <x-siakad-icon name="down" /></a>
            </div>
        </div>

        <figure class="product-stage" id="modul" aria-labelledby="preview-caption">
            <figcaption id="preview-caption"><span></span> Pratinjau portal guru <small>Data contoh</small></figcaption>
            <div class="product-window">
                <div class="product-bar"><x-siakad-brand /><span>Portal guru</span></div>
                <div class="product-contents">
                    <div class="product-rail" aria-hidden="true">
                        @foreach(['grid', 'calendar', 'scan', 'report'] as $icon)
                            <span @class(['current' => $loop->first])><x-siakad-icon :name="$icon" /></span>
                        @endforeach
                    </div>
                    <div class="product-main">
                        <div class="product-main-heading">
                            <div><p>Senin, 20 Juli</p><strong>Jadwal mengajar</strong></div>
                            <span class="product-date"><x-siakad-icon name="calendar" /> Hari ini</span>
                        </div>
                        <ul class="product-rows">
                            <li><time>07.15</time><span><strong>Matematika</strong><small>XII IPA 1</small></span><span class="product-status">Presensi dibuka</span></li>
                            <li><time>09.30</time><span><strong>Matematika</strong><small>XI IPA 2</small></span><span class="product-status product-status-muted">Terjadwal</span></li>
                            <li><time>11.00</time><span><strong>Matematika</strong><small>X IPA 1</small></span><span class="product-status product-status-muted">Terjadwal</span></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="product-note"><span><x-siakad-icon name="scan" /></span><div><strong>Presensi QR</strong><small>XII IPA 1 · 28 dari 32 siswa hadir</small></div><x-siakad-icon name="check" /></div>
        </figure>
    </section>

    <div class="public-wrap benefit-strip" aria-label="Ringkasan kemampuan">
        <p>Untuk keseharian sekolah</p>
        <ul>
            <li><x-siakad-icon name="calendar" /> Jadwal &amp; kalender</li>
            <li><x-siakad-icon name="scan" /> Presensi QR &amp; lokasi</li>
            <li><x-siakad-icon name="report" /> Nilai &amp; e-Rapor</li>
            <li><x-siakad-icon name="users" /> Portal orang tua</li>
        </ul>
    </div>

    <section class="public-wrap public-features" id="fitur" aria-labelledby="feature-heading">
        <div class="feature-intro">
            <p class="public-kicker"><span></span> Fitur utama</p>
            <h2 id="feature-heading">Satu alur, dari jadwal hingga rapor.</h2>
            <img src="{{ asset('images/school_activity.webp') }}" alt="Ilustrasi siswa SMA belajar bersama di perpustakaan" width="1024" height="1024" loading="lazy" decoding="async">
        </div>
        <div class="feature-list">
            @foreach($features as [$icon, $title, $description])
                <article>
                    <span class="feature-icon"><x-siakad-icon :name="$icon" /></span>
                    <div><h3>{{ $title }}</h3><p>{{ $description }}</p></div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="public-roles" id="peran" aria-labelledby="role-heading">
        <div class="public-wrap role-grid">
            <div>
                <p class="public-kicker"><span></span> Akses sesuai peran</p>
                <h2 id="role-heading">Ruang kerja untuk setiap peran.</h2>
                <p>Gunakan akun sekolah. SIAKAD akan membuka dashboard sesuai peran Anda.</p>
            </div>
            <div>
                <div class="role-list">
                    @foreach($roles as [$title, $description])
                        <details @if($loop->first) open @endif>
                            <summary>{{ $title }} <x-siakad-icon name="down" /></summary>
                            <p>{{ $description }}</p>
                        </details>
                    @endforeach
                </div>
                <p class="role-access" id="keamanan"><x-siakad-icon name="lock" /> Admin mengatur izin akses dan dapat meninjau riwayat aktivitas.</p>
            </div>
        </div>
    </section>

    <section class="public-wrap public-close" aria-labelledby="close-heading">
        <div><h2 id="close-heading">Lihat bagaimana SIAKAD bekerja.</h2><p>{{ $role ? 'Lanjutkan ke ruang kerja Anda.' : 'Pilih akun simulasi untuk mencoba portal sesuai peran.' }}</p></div>
        <a class="public-button public-button-primary" href="{{ $role ? $portalUrl : route('login').'#demo' }}">{{ $role ? $portalLabel : 'Coba akun demo' }} <x-siakad-icon name="arrow" /></a>
    </section>
</main>

<footer class="public-footer">
    <div class="public-wrap public-footer-inner">
        <x-siakad-brand :href="route('home')" />
        <small>&copy; {{ date('Y') }} SIAKAD SMA</small>
        <a class="public-text-link" href="{{ $portalUrl }}">{{ $portalLabel }} <x-siakad-icon name="diagonal" /></a>
    </div>
</footer>
</body>
</html>

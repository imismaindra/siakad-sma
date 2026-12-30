<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | SIAKAD SMA</title>
    <meta name="description" content="Masuk ke portal akademik SIAKAD SMA.">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="siakad-public">
<a href="#email" class="siakad-skip">Lewati ke formulir masuk</a>

<main class="public-login">
    <aside class="login-photo">
        <img src="{{ asset('images/school_activity.webp') }}" alt="" width="1024" height="1024" decoding="async">
        <x-siakad-brand :href="route('home')" />
        <div>
            <strong>Satu portal, satu sekolah.</strong>
            <p>Jadwal, presensi, dan rapor di ruang kerja sesuai peran Anda.</p>
        </div>
    </aside>

    <section class="login-panel" aria-labelledby="login-heading">
        <div class="login-top">
            <x-siakad-brand :href="route('home')" />
            <a href="{{ route('home') }}" class="public-text-link"><x-siakad-icon name="arrow" /> Beranda</a>
        </div>

        <div class="login-form-wrap">
            <p class="public-kicker"><span></span> Portal akademik</p>
            <h1 id="login-heading">Masuk ke portal</h1>
            <p>Gunakan email dan kata sandi akun sekolah Anda.</p>

            @if(session('success'))
                <p class="login-feedback" role="status">{{ session('success') }}</p>
            @endif
            @if(session('error') || $errors->has('error'))
                <p class="login-error" role="alert">{{ session('error') ?? $errors->first('error') }}</p>
            @endif

            <form method="POST" action="{{ route('login.post') }}" class="login-form" data-login-form>
                @csrf
                <div>
                    <label for="email">Alamat email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        autocomplete="username" required placeholder="nama@sekolah.sch.id"
                        @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email')
                        <p class="login-error" id="email-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password">Kata sandi</label>
                    <div class="login-password">
                        <input type="password" id="password" name="password" autocomplete="current-password"
                            required placeholder="Masukkan kata sandi"
                            @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                        <button type="button" data-password-toggle aria-controls="password" hidden>Lihat</button>
                    </div>
                    @error('password')
                        <p class="login-error" id="password-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <label class="login-remember">
                    <input type="checkbox" name="remember" @checked(old('remember'))>
                    Ingat saya di perangkat ini
                </label>
                <button class="public-button public-button-primary" type="submit">Masuk <x-siakad-icon name="arrow" /></button>
            </form>

            <section class="login-demo" id="demo" aria-labelledby="demo-heading">
                <h2 id="demo-heading">Coba akun demo</h2>
                <p id="demo-help" aria-live="polite">Pilih peran untuk mengisi formulir, lalu klik Masuk.</p>
                <ul>
                    @foreach(['admin' => 'Tata usaha', 'budi' => 'Guru', 'andi' => 'Siswa', 'ortu' => 'Orang tua'] as $account => $label)
                        <li><button type="button" data-demo-email="{{ $account }}@siakad.sch.id" data-demo-password="password">{{ $label }}</button></li>
                    @endforeach
                </ul>
            </section>
        </div>

        <small>&copy; {{ date('Y') }} SIAKAD SMA</small>
    </section>
</main>
</body>
</html>

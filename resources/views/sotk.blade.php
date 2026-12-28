<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struktur Organisasi Desa Pesing</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style-sotk.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/sotk-fixes.css') }}">
</head>
<body>
    <header class="topbar">
        <div class="brand">
            <button class="menu-toggle" aria-label="Toggle menu">&#9776;</button>
            <img src="{{ asset('assets/Images/logo Kediri.png') }}" alt="Logo Desa Pesing" class="brand-logo">
            <div>
                <p class="eyebrow">Website Resmi</p>
                <h1 class="brand-title">Desa Pesing</h1>
                <p class="brand-subtitle">Kabupaten Kediri</p>
            </div>
        </div>
        <nav class="nav-menu">
            <ul>
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li><a href="#kontak">Kontak</a></li>
            </ul>
        </nav>
        <a class="topbar-cta" href="{{ route('home') }}#sotk">Kembali</a>
    </header>

    <main class="sotk-page">
        <section class="section hero-sotk">
            <div>
                <p class="eyebrow">Struktur Organisasi</p>
                <h2>Perangkat Desa Pesing</h2>
                <p class="lead">Susunan lengkap aparatur Desa Pesing untuk layanan publik yang cepat, transparan, dan akuntabel.</p>
            </div>
            <div class="hero-card">
                <div>
                    <p class="eyebrow">Kontak</p>
                    <p class="lead">Hubungi perangkat desa untuk kebutuhan administrasi dan koordinasi kegiatan warga.</p>
                </div>
                <a class="btn btn-primary" href="{{ route('home') }}#kontak">Hubungi Desa</a>
            </div>
        </section>

        <section class="section sotk-section">
            <div class="sotk-grid">
                @foreach ($sotkFull['items'] as $item)
                    <div class="sotk-card">
                        <div class="sotk-photo-placeholder">
                            @if (! empty($item['image']))
                                <img src="{{ str_starts_with($item['image'], 'http') ? $item['image'] : asset($item['image']) }}" alt="{{ $item['alt'] ?? $item['name'] ?? 'Foto perangkat desa' }}">
                            @else
                                <span>&#128100;</span>
                            @endif
                        </div>
                        <h3>{{ $item['role'] ?? '' }}</h3>
                        <p>{{ $item['name'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    </main>

    @include('partials.footer')

    <script src="{{ asset('assets/js/script.js') }}"></script>
</body>
</html>

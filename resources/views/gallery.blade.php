<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Kegiatan Desa Pesing</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
    @php
        $imageUrl = function (?string $path) {
            $path = trim((string) $path);

            if ($path === '') {
                return asset('assets/Images/kantor desa.jpg');
            }

            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }

            return asset($path);
        };
    @endphp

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
                <li><a href="{{ route('home') }}#kontak">Kontak</a></li>
            </ul>
        </nav>
        <a class="topbar-cta" href="{{ route('home') }}#galeri">Kembali</a>
    </header>

    <main>
        <section class="section gallery-detail">
            <div class="section-header">
                <p class="eyebrow">{{ $gallery['eyebrow'] ?? 'Dokumentasi' }}</p>
                <h2>Foto Kegiatan Desa</h2>
                <p>{{ $gallery['description'] ?? 'Dokumentasi kegiatan warga dan suasana Desa Pesing.' }}</p>
            </div>

            <div class="gallery-detail-grid">
                @foreach ($gallery['items'] ?? [] as $item)
                    <article class="gallery-detail-card">
                        <img src="{{ $imageUrl($item['image'] ?? '') }}" alt="{{ $item['description'] ?? 'Foto kegiatan desa' }}" loading="lazy">
                        <div>
                            <h3>{{ $item['description'] ?? 'Kegiatan Desa' }}</h3>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </main>

    @include('partials.footer')

    <script src="{{ asset('assets/js/script.js') }}"></script>
</body>
</html>

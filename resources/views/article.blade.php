<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->title }} - Desa Pesing</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
    @php
        $formatDate = function (?string $date) {
            try {
                return \Illuminate\Support\Carbon::parse($date)->format('d/m/Y');
            } catch (Throwable) {
                return $date;
            }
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
                <li><a href="{{ route('home') }}#berita">Artikel</a></li>
                <li><a href="{{ route('home') }}#kontak">Kontak</a></li>
            </ul>
        </nav>
        <a class="topbar-cta" href="{{ route('home') }}#berita">Kembali</a>
    </header>

    <main>
        <article class="article-detail">
            @if ($article->image)
                <img class="article-detail-image" src="{{ str_starts_with($article->image, 'http') ? $article->image : asset($article->image) }}" alt="{{ $article->title }}">
            @endif

            <div class="article-detail-body">
                <div class="article-detail-meta">
                    <span class="badge">{{ $article->badge }}</span>
                    <span>{{ $formatDate($article->date) }}</span>
                </div>
                <h1>{{ $article->title }}</h1>

                @if ($article->description)
                    <p class="article-detail-lead">{{ $article->description }}</p>
                @endif

                <div class="article-detail-content">
                    <p>{{ $article->detail ?: $article->description }}</p>
                </div>
            </div>
        </article>
    </main>

    @include('partials.footer')

    <script src="{{ asset('assets/js/script.js') }}"></script>
</body>
</html>

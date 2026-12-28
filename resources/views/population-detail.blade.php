<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Penduduk Per Dusun - Desa Pesing</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
    <header class="topbar">
        <div class="brand">
            <img src="{{ asset('assets/Images/logo Kediri.png') }}" alt="Logo Desa Pesing" class="brand-logo" loading="lazy">
            <div>
                <p class="eyebrow">Website Resmi</p>
                <h1 class="brand-title">Desa Pesing</h1>
                <p class="brand-subtitle">Kabupaten Kediri</p>
            </div>
        </div>
        <nav class="nav-menu">
            <ul>
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li><a href="{{ route('home') }}#penduduk">Penduduk</a></li>
                <li><a href="{{ route('home') }}#kontak">Kontak</a></li>
            </ul>
        </nav>
        <a class="topbar-cta" href="{{ route('home') }}#penduduk">Kembali</a>
    </header>

    <main>
        <section class="section population-detail-page">
            <div class="section-header">
                <p class="eyebrow">Data Penduduk</p>
                <h2>Data Penduduk Per Dusun</h2>
                <p>Rincian data kependudukan Desa Pesing berdasarkan wilayah dusun.</p>
            </div>

            <div class="stats-container">
                @foreach ($population['items'] as $item)
                    <div class="stat-box">
                        <span>{{ $item['value'] ?? '' }}</span>
                        <p>{{ $item['label'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>

            <div class="population-table-card">
                <table class="population-table">
                    <thead>
                        <tr>
                            <th>Dusun</th>
                            <th>Penduduk</th>
                            <th>KK</th>
                            <th>Sementara</th>
                            <th>Laki-Laki</th>
                            <th>Perempuan</th>
                            <th>Mutasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($population['hamlets'] as $hamlet)
                            <tr>
                                <td>{{ $hamlet['name'] ?? '' }}</td>
                                <td>{{ $hamlet['population'] ?? '0' }}</td>
                                <td>{{ $hamlet['families'] ?? '0' }}</td>
                                <td>{{ $hamlet['temporary'] ?? '0' }}</td>
                                <td>{{ $hamlet['male'] ?? '0' }}</td>
                                <td>{{ $hamlet['female'] ?? '0' }}</td>
                                <td>{{ $hamlet['mutation'] ?? '0' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    @include('partials.footer')

    <script src="{{ asset('assets/js/script.js') }}"></script>
</body>
</html>

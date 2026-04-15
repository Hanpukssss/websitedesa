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
</head>
<body>
    <header class="topbar">
        <div class="brand">
            <button class="menu-toggle" aria-label="Toggle menu">☰</button>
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
                <div class="sotk-card">
                    <div class="card-icon">👤</div>
                    <h3>Kepala Desa</h3>
                    <p>Oktotina Mayline A.H</p>
                </div>

                <div class="sotk-card">
                    <div class="card-icon">📋</div>
                    <h3>Sekretaris Desa</h3>
                    <p>Hendra Dwi Cahyono S.H</p>
                </div>

                <div class="sotk-card">
                    <div class="card-icon">🏛️</div>
                    <h3>Kasi Pemerintahan</h3>
                    <p>Harminto</p>
                </div>

                <div class="sotk-card">
                    <div class="card-icon">🛡️</div>
                    <h3>Kasi Pelayanan</h3>
                    <p>Siti Marwiyah</p>
                </div>

                <div class="sotk-card">
                    <div class="card-icon">🌱</div>
                    <h3>Kasi Kesejahteraan</h3>
                    <p>Ferdian Husna Ahmad</p>
                </div>

                <div class="sotk-card">
                    <div class="card-icon">📊</div>
                    <h3>Kaur Tata Usaha dan Umum</h3>
                    <p>Misbachul Munir</p>
                </div>

                <div class="sotk-card">
                    <div class="card-icon">📈</div>
                    <h3>Kaur Perencanaan</h3>
                    <p>Agus Purnomo</p>
                </div>

                <div class="sotk-card">
                    <div class="card-icon">💰</div>
                    <h3>Kaur Keuangan</h3>
                    <p>Moch Patiraga</p>
                </div>

                <div class="sotk-card">
                    <div class="card-icon">🏘️</div>
                    <h3>Kepala Dusun Pesing</h3>
                    <p>Wahyu Suferi</p>
                </div>

                <div class="sotk-card">
                    <div class="card-icon">🏘️</div>
                    <h3>Kepala Dusun Wonorenggo</h3>
                    <p>Sutikno</p>
                </div>

                <div class="sotk-card">
                    <div class="card-icon">🏘️</div>
                    <h3>Kepala Dusun Semanding</h3>
                    <p>Muhammad Syahadine Arinto Indra Kurniawan</p>
                </div>

                <div class="sotk-card">
                    <div class="card-icon">🏘️</div>
                    <h3>Kepala Dusun Gempol Payung</h3>
                    <p>Puji Isyanto</p>
                </div>
            </div>
        </section>
    </main>

    <footer id="kontak">
        <div class="footer-container">
            <div class="footer-left footer-left-row">
                <img src="{{ asset('assets/Images/logo Kediri.png') }}" alt="Logo Desa Pesing" class="footer-logo">
                <div class="footer-text">
                    <h3>Pemerintah Desa Pesing</h3>
                    <p>Jl. Semeru, Wonorenggo, Pesing, Kec. Purwoasri, Kabupaten Kediri, Jawa Timur 64154.</p>
                </div>
            </div>
            <div class="footer-middle">
                <h3>Hubungi Kami</h3>
                <p><span class="icon">📞</span> 082150208664</p>
                <p><span class="icon">📧</span> Pesing</p>
                <div class="social-icons">
                    <a href="#"><span class="icon">📷</span></a>
                    <a href="#"><span class="icon">📘</span></a>
                    <a href="#"><span class="icon">𝕏</span></a>
                    <a href="#"><span class="icon">🎥</span></a>
                    <a href="#"><span class="icon">🎵</span></a>
                </div>
            </div>
            <div class="footer-middle">
                <h3>Nomor Telepon Penting</h3>
                <p>Kades Pesing</p>
                <p>Mobil Siaga Pesing</p>
            </div>
            <div class="footer-right">
                <h3>Jelajahi</h3>
                <a href="https://kemendesa.go.id/" class="footer-link">Website Kemendesa</a>
                <a href="https://kedirikab.go.id/" class="footer-link">Website Kabupaten Kediri</a>
            </div>
        </div>
        <p class="footer-bottom">© 2025 Powered by PMM</p>
    </footer>

    <script src="{{ asset('assets/js/script.js') }}"></script>
</body>
</html>

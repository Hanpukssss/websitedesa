<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Website Resmi Desa Pesing, Kabupaten Kediri - Informasi pemerintahan, berita, dan layanan masyarakat."> <!-- Tambah untuk SEO -->
    <meta property="og:title" content="Website Resmi Desa Pesing, Kabupaten Kediri">
    <meta property="og:description" content="Informasi pemerintahan, berita, layanan publik, dan dokumentasi kegiatan Desa Pesing.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset('assets/Images/kantor desa.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Website Resmi Desa Pesing, Kabupaten Kediri">
    <meta name="twitter:description" content="Informasi pemerintahan, berita, layanan publik, dan dokumentasi kegiatan Desa Pesing.">
    <meta name="twitter:image" content="{{ asset('assets/Images/kantor desa.jpg') }}">
    <title>Website Resmi Desa Pesing</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
    <a class="skip-link" href="#home">Skip to content</a>
    <header class="topbar">
        <div class="brand">
            <button class="menu-toggle" aria-label="Toggle menu">☰</button>
            <img src="{{ asset('assets/Images/logo Kediri.png') }}" alt="Logo Desa Pesing" class="brand-logo" loading="lazy">
            <div>
                <p class="eyebrow">Website Resmi</p>
                <h1 class="brand-title">Desa Pesing</h1>
                <p class="brand-subtitle">Kabupaten Kediri</p>
            </div>
        </div>

        <nav class="nav-menu">
            <ul>
                <li><a href="#home">Beranda</a></li>
                <li><a href="#profil">Profil Desa</a></li>
                <li><a href="#berita">Berita</a></li>
                <li><a href="#penduduk">Penduduk</a></li>
                <li><a href="#galeri">Galeri</a></li>
                <li><a href="#kontak">Kontak</a></li>
            </ul>
        </nav>

        <a class="topbar-cta" href="#kontak">Hubungi</a>
    </header>

    <main>
        <!-- Hero -->
        <section id="home" class="hero">
            <div class="slider-container">
                <div class="slider">
                    <img src="{{ asset('assets/Images/kantor desa.jpg') }}" alt="Kantor Desa Pesing" class="slide" loading="lazy">
                    <img src="{{ asset('assets/Images/pagi.jpg') }}" alt="Pagi di Desa Pesing" class="slide" loading="lazy">
                    <img src="{{ asset('assets/Images/3.jpg') }}" alt="Aktivitas Desa" class="slide" loading="lazy">
                    <img src="{{ asset('assets/Images/sore.jpg') }}" alt="Sore di Desa Pesing" class="slide" loading="lazy">
                </div>
                <button class="prev-btn" aria-label="Sebelumnya">❮</button>
                <button class="next-btn" aria-label="Berikutnya">❯</button>
                <div class="hero-overlay"></div>
            </div>
            <div class="hero-content">
                <p class="eyebrow">Selamat datang</p>
                <h2>Website Resmi Desa Pesing</h2>
                <p class="lead">Pusat informasi, layanan publik, dan dokumentasi kegiatan Desa Pesing di Kabupaten Kediri.</p>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="#profil">Jelajahi Desa</a>
                    <a class="btn btn-ghost" href="{{ route('sotk') }}">Lihat Struktur</a>
                </div>
                <div class="hero-tags">
                    <span>Transparansi</span>
                    <span>Layanan Publik</span>
                    <span>Informasi Terkini</span>
                </div>
            </div>
        </section>

        <!-- Jelajahi Desa -->
        <section id="profil" class="section jelajahi-desa">
            <div class="section-header">
                <p class="eyebrow">Navigasi cepat</p>
                <h2>Jelajahi Desa</h2>
                <p>Temukan profil desa, potensi, berita terkini, dan layanan yang telah dikurasi untuk warga.</p>
            </div>
            <div class="feature-grid">
                <article class="feature-card">
                    <div class="feature-icon">
                        <img src="{{ asset('assets/Images/profil desa.png') }}" alt="Profil Desa" loading="lazy">
                    </div>
                    <h3>Profil Desa</h3>
                    <p>Data umum, visi misi, dan karakter Desa Pesing.</p>
                    <a class="text-link" href="#sotk">Lihat struktur & detail</a>
                </article>
                <article class="feature-card">
                    <div class="feature-icon">
                        <img src="{{ asset('assets/Images/Penduduk.png') }}" alt="Penduduk" loading="lazy">
                    </div>
                    <h3>Penduduk</h3>
                    <p>Statistik penduduk terbarui untuk mendukung layanan.</p>
                    <a class="text-link" href="#penduduk">Lihat angka</a>
                </article>
                <article class="feature-card">
                    <div class="feature-icon">
                        <img src="{{ asset('assets/Images/Berita.png') }}" alt="Berita" loading="lazy">
                    </div>
                    <h3>Berita</h3>
                    <p>Kabar terbaru kegiatan pemerintahan dan warga.</p>
                    <a class="text-link" href="#berita">Baca berita</a>
                </article>
                <article class="feature-card">
                    <div class="feature-icon">
                        <img src="{{ asset('assets/Images/kontak.png') }}" alt="Kontak" loading="lazy">
                    </div>
                    <h3>Kontak</h3>
                    <p>Hubungi perangkat desa dan akses kanal resmi.</p>
                    <a class="text-link" href="#kontak">Hubungi kami</a>
                </article>
            </div>
        </section>

        <!-- Sambutan -->
        <section class="section highlight sambutan">
            <div class="sambutan-card">
                <div class="sambutan-media">
                    <img src="{{ asset('assets/Images/logo Kediri.png') }}" alt="Logo Desa Pesing" loading="lazy">
                </div>
                <div class="sambutan-copy">
                    <p class="eyebrow">Sambutan Kepala Desa</p>
                    <h3>Oktotina Mayline A.H</h3>
                    <p class="role">Kepala Desa Pesing</p>
                    <p>Assalamu’alaikum warahmatullahi wabarakatuh,</p>
                    <p>Website ini kami hadirkan untuk memperkuat keterbukaan informasi, mempererat komunikasi, serta memperkenalkan potensi Desa Pesing. Semoga bermanfaat bagi warga di desa maupun perantau.</p>
                    <p>Terima kasih atas dukungan Anda untuk kemajuan desa tercinta.</p>
                </div>
            </div>
        </section>

        <!-- Peta -->
        <section id="peta" class="section peta">
            <div class="section-header">
                <p class="eyebrow">Lokasi</p>
                <h2>Peta Desa Pesing</h2>
                <p>Lihat posisi desa dan jelajahi lingkungan sekitar.</p>
            </div>
            <div class="map-card">
                <div class="map-controls">
                    <button class="btn btn-ghost">Telusuri Peta</button>
                    <button class="btn btn-primary">Lihat Semua</button>
                </div>
                <div class="map-container">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3163.9614433154966!2d112.1307285!3d-7.6355815!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd6a9f9f9f9f9f9%3A0x5f5b5b5b5b5b5b5b!2sPesing%2C%20Purwoasri%2C%20Kabupaten%20Kediri%2C%20Jawa%20Timur!5e0!3m2!1sen!2sid!4v1714895045000!5m2!1sen!2sid" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </section>

        <!-- SOTK Ringkas -->
        <section id="sotk" class="section sotk-preview">
            <div class="section-header">
                <p class="eyebrow">Struktur</p>
                <h2>SOTK Desa</h2>
                <p>Intip jajaran inti perangkat desa Pesing.</p>
            </div>
            <div class="sotk-container">
                <div class="card-sotk">
                    <img src="{{ asset('assets/Images/kantor desa.jpg') }}" alt="Kepala Desa" loading="lazy">
                    <div class="sotk-meta">
                        <h3>Oktotina Mayline A.H</h3>
                        <p>Kepala Desa</p>
                    </div>
                </div>
                <div class="card-sotk">
                    <img src="{{ asset('assets/Images/sekdes.jpg') }}" alt="Sekretaris Desa" loading="lazy">
                    <div class="sotk-meta">
                        <h3>Hendra Dwi Cahyono S.H</h3>
                        <p>Sekretaris Desa</p>
                    </div>
                </div>
                <div class="card-sotk">
                    <img src="{{ asset('assets/Images/arpan.jpg') }}" alt="Kaur Umum" loading="lazy">
                    <div class="sotk-meta">
                        <h3>Misbachul Munir</h3>
                        <p>Kaur Tata Usaha & Umum</p>
                    </div>
                </div>
                <div class="card-sotk">
                    <img src="{{ asset('assets/Images/saleh.jpg') }}" alt="Kaur Keuangan" loading="lazy">
                    <div class="sotk-meta">
                        <h3>Moch Patiraga</h3>
                        <p>Kaur Keuangan</p>
                    </div>
                </div>
            </div>
            <a href="{{ route('sotk') }}" class="sotk-link">
                Lihat struktur lengkap <span class="link-icon">🖥️</span>
            </a>
        </section>

        <!-- Administrasi Penduduk -->
        <section id="penduduk" class="section penduduk">
            <div class="section-header">
                <p class="eyebrow">Data ringkas</p>
                <h2>Administrasi Penduduk</h2>
                <p>Pengelolaan data kependudukan digital untuk pelayanan publik yang efektif.</p>
            </div>
            <div class="stats-container">
                <div class="stat-box">
                    <span>1.157</span>
                    <p>Penduduk</p>
                </div>
                <div class="stat-box">
                    <span>305</span>
                    <p>Kepala Keluarga</p>
                </div>
                <div class="stat-box">
                    <span>64</span>
                    <p>Penduduk Sementara</p>
                </div>
                <div class="stat-box">
                    <span>609</span>
                    <p>Laki-Laki</p>
                </div>
                <div class="stat-box">
                    <span>548</span>
                    <p>Perempuan</p>
                </div>
                <div class="stat-box">
                    <span>18</span>
                    <p>Mutasi Penduduk</p>
                </div>
            </div>
        </section>

        <!-- Berita -->
        <section id="berita" class="section berita">
            <div class="section-header">
                <p class="eyebrow">Berita Desa</p>
                <h2>Kabar Terbaru</h2>
                <p>Kompilasi berita dan pengumuman terkini.</p>
            </div>
            <div class="berita-container">
                <article class="berita-box">
                    <div class="badge">Berita</div>
                    <h3>Pelatihan UMKM</h3>
                    <p>Workshop peningkatan kapasitas usaha warga Pesing.</p>
                    <a class="text-link" href="#">Baca selengkapnya</a>
                </article>
                <article class="berita-box">
                    <div class="badge">Pengumuman</div>
                    <h3>Gotong Royong</h3>
                    <p>Jadwal kerja bakti lingkungan akhir pekan ini.</p>
                    <a class="text-link" href="#">Lihat jadwal</a>
                </article>
                <article class="berita-box">
                    <div class="badge">Kegiatan</div>
                    <h3>Layanan Administrasi</h3>
                    <p>Pelayanan KTP, KK, dan surat keterangan dibuka tiap Senin.</p>
                    <a class="text-link" href="#">Info layanan</a>
                </article>
            </div>
        </section>

        <!-- Agenda & Pengumuman -->
        <section id="agenda" class="section agenda">
            <div class="section-header">
                <p class="eyebrow">Agenda & Pengumuman</p>
                <h2>Kalender Warga</h2>
                <p>Jadwal kerja bakti, posyandu, musyawarah desa, dan info penting lainnya.</p>
            </div>
            <div class="agenda-grid">
                <article class="agenda-card">
                    <div class="agenda-meta">
                        <span class="agenda-date">Minggu, 12 Jan</span>
                        <span class="agenda-badge agenda-upcoming">Akan datang</span>
                    </div>
                    <h3>Kerja Bakti Bersih Desa</h3>
                    <p>Fokus area: sepanjang Jl. Semeru dan balai desa.</p>
                    <p class="agenda-info">Waktu: 07.00 WIB | Titik kumpul: Balai Desa</p>
                </article>
                <article class="agenda-card">
                    <div class="agenda-meta">
                        <span class="agenda-date">Rabu, 15 Jan</span>
                        <span class="agenda-badge agenda-info-badge">Info</span>
                    </div>
                    <h3>Posyandu Mawar</h3>
                    <p>Layanan imunisasi balita, cek kesehatan ibu, dan konsultasi gizi.</p>
                    <p class="agenda-info">Waktu: 08.00–11.00 WIB | Lokasi: Posyandu Dusun Pesing</p>
                </article>
                <article class="agenda-card">
                    <div class="agenda-meta">
                        <span class="agenda-date">Sabtu, 18 Jan</span>
                        <span class="agenda-badge agenda-announcement">Pengumuman</span>
                    </div>
                    <h3>Musyawarah Desa</h3>
                    <p>Paparan rencana pembangunan dan penetapan prioritas 2025.</p>
                    <p class="agenda-info">Waktu: 19.00 WIB | Lokasi: Balai Desa Pesing</p>
                </article>
            </div>
        </section>

        <!-- Layanan & Pengaduan -->
        <section id="layanan" class="section layanan">
            <div class="section-header">
                <p class="eyebrow">Layanan Publik</p>
                <h2>Layanan & Pengaduan</h2>
                <p>Ajukan permohonan surat, pengaduan warga, atau pertanyaan seputar layanan desa.</p>
            </div>
            <div class="layanan-grid">
                <div class="layanan-card">
                    <form class="layanan-form" aria-label="Form Layanan dan Pengaduan">
                        <div class="field">
                            <label for="nama">Nama Lengkap</label>
                            <input id="nama" name="nama" type="text" placeholder="Masukkan nama" required>
                        </div>
                        <div class="field">
                            <label for="nik">NIK</label>
                            <input id="nik" name="nik" type="text" placeholder="16 digit NIK" required>
                        </div>
                        <div class="field">
                            <label for="kontak">Kontak (HP/Email)</label>
                            <input id="kontak" name="kontak" type="text" placeholder="Nomor HP atau email" required>
                        </div>
                        <div class="field">
                            <label for="jenis">Jenis Layanan</label>
                            <select id="jenis" name="jenis" required>
                                <option value="">Pilih layanan</option>
                                <option value="surat_domisili">Surat Keterangan Domisili</option>
                                <option value="surat_usaha">Surat Keterangan Usaha</option>
                                <option value="pengaduan_warga">Pengaduan Warga</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="pesan">Pesan / Keterangan</label>
                            <textarea id="pesan" name="pesan" rows="4" placeholder="Tuliskan kebutuhan atau pengaduan Anda"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Kirim Permohonan</button>
                        <a class="btn btn-ghost wapp-btn" href="https://wa.me/6282150208664" target="_blank" rel="noopener">
                            Hubungi via WhatsApp
                        </a>
                    </form>
                </div>
                <div class="layanan-card layanan-info">
                    <h3>Jam Layanan Balai Desa</h3>
                    <ul>
                        <li>Senin–Kamis: 08.00–14.00 WIB</li>
                        <li>Jumat: 08.00–11.30 WIB</li>
                        <li>Sabtu: 09.00–12.00 WIB (pelayanan administrasi)</li>
                    </ul>
                    <div class="contact-block">
                        <p class="eyebrow">Kontak Cepat</p>
                        <p><span class="icon">📞</span> 082150208664 (Kantor Desa)</p>
                        <p><span class="icon">📧</span> Pesing</p>
                    </div>
                    <div class="note">
                        Lampirkan dokumen pendukung saat datang ke kantor atau saat mengirim via WhatsApp agar proses lebih cepat.
                    </div>
                </div>
            </div>
        </section>

        <!-- Galeri -->
        <section id="galeri" class="section galeri">
            <div class="section-header">
                <p class="eyebrow">Dokumentasi</p>
                <h2>Galeri Desa</h2>
                <p>Potret aktivitas dan suasana Desa Pesing.</p>
            </div>
            <div class="galeri-container">
                <div class="galeri-box"><img src="{{ asset('assets/Images/kantor desa.jpg') }}" alt="Kantor Desa" class="galeri-image" loading="lazy"></div>
                <div class="galeri-box"><img src="{{ asset('assets/Images/pagi.jpg') }}" alt="Pagi Desa" class="galeri-image" loading="lazy"></div>
                <div class="galeri-box"><img src="{{ asset('assets/Images/3.jpg') }}" alt="Aktivitas Desa" class="galeri-image" loading="lazy"></div>
                <div class="galeri-box"><img src="{{ asset('assets/Images/sore.jpg') }}" alt="Sore Desa" class="galeri-image" loading="lazy"></div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer id="kontak">
        <div class="footer-container">
            <div class="footer-left footer-left-row">
                <img src="{{ asset('assets/Images/logo Kediri.png') }}" alt="Logo Desa Pesing" class="footer-logo" loading="lazy">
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
        <p class="footer-bottom">© 2025 Powered by PMM Universitas Muhammadiyah Malang</p>
    </footer>

    <script src="{{ asset('assets/js/script.js') }}"></script>
    @verbatim
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "GovernmentOrganization",
      "name": "Pemerintah Desa Pesing",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Jl. Semeru, Wonorenggo, Pesing, Kec. Purwoasri",
        "addressLocality": "Kabupaten Kediri",
        "addressRegion": "Jawa Timur",
        "postalCode": "64154",
        "addressCountry": "ID"
      },
      "url": "{{ url('/') }}",
      "logo": "{{ asset('assets/Images/logo Kediri.png') }}",
      "telephone": "+6282150208664"
    }
    </script>
    @endverbatim
</body>
</html>

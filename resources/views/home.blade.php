<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Website Resmi Desa Pesing, Kabupaten Kediri - Informasi pemerintahan, berita, dan layanan masyarakat.">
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

        $formatDate = function (?string $date) {
            try {
                return \Illuminate\Support\Carbon::parse($date)->format('d/m/Y');
            } catch (Throwable) {
                return $date;
            }
        };
    @endphp

    <a class="skip-link" href="#home">Skip to content</a>
    <header class="topbar">
        <div class="brand">
            <button class="menu-toggle" aria-label="Toggle menu">&#9776;</button>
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
                <li><a href="#berita">Artikel</a></li>
                <li><a href="#agenda">Agenda</a></li>
                <li><a href="#penduduk">Penduduk</a></li>
                <li><a href="#galeri">Galeri</a></li>
                <li><a href="#kontak">Kontak</a></li>
            </ul>
        </nav>

        <a class="topbar-cta" href="#kontak">Hubungi</a>
    </header>

    <main>
        <section id="home" class="hero">
            <div class="slider-container">
                <div class="slider">
                    @foreach ($content['hero']['slides'] as $slide)
                        <img src="{{ $imageUrl($slide['image'] ?? '') }}" alt="{{ $slide['alt'] ?? 'Slide Desa Pesing' }}" class="slide" loading="lazy">
                    @endforeach
                </div>
                <button class="prev-btn" aria-label="Sebelumnya">&#10094;</button>
                <button class="next-btn" aria-label="Berikutnya">&#10095;</button>
                <div class="hero-overlay"></div>
            </div>
            <div class="hero-content">
                <p class="eyebrow">{{ $content['hero']['eyebrow'] }}</p>
                <h2>{{ $content['hero']['title'] }}</h2>
                <p class="lead">{{ $content['hero']['lead'] }}</p>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="{{ $content['hero']['primary_url'] }}">{{ $content['hero']['primary_label'] }}</a>
                    <a class="btn btn-ghost" href="{{ $content['hero']['secondary_url'] }}">{{ $content['hero']['secondary_label'] }}</a>
                </div>
                <div class="hero-tags">
                    @foreach ($content['hero']['tags'] as $tag)
                        <span>{{ $tag }}</span>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="profil" class="section jelajahi-desa">
            <div class="section-header">
                <p class="eyebrow">{{ $content['features']['eyebrow'] }}</p>
                <h2>{{ $content['features']['title'] }}</h2>
                <p>{{ $content['features']['description'] }}</p>
            </div>
            <div class="feature-grid">
                @foreach ($content['features']['items'] as $item)
                    <article class="feature-card">
                        <div class="feature-icon">
                            <img src="{{ $imageUrl($item['image'] ?? '') }}" alt="{{ $item['alt'] ?? $item['title'] ?? 'Ikon fitur' }}" loading="lazy">
                        </div>
                        <h3>{{ $item['title'] ?? '' }}</h3>
                        <p>{{ $item['description'] ?? '' }}</p>
                        <a class="text-link" href="{{ $item['link_url'] ?? '#' }}">{{ $item['link_label'] ?? 'Lihat detail' }}</a>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="section highlight sambutan">
            <div class="sambutan-card">
                <div class="sambutan-media">
                    <img src="{{ asset('assets/Images/logo Kediri.png') }}" alt="Logo Desa Pesing" loading="lazy">
                </div>
                <div class="sambutan-copy">
                    <p class="eyebrow">Sambutan Kepala Desa</p>
                    <h3>Oktotina Mayline A.H</h3>
                    <p class="role">Kepala Desa Pesing</p>
                    <p>Assalamu'alaikum warahmatullahi wabarakatuh,</p>
                    <p>Website ini kami hadirkan untuk memperkuat keterbukaan informasi, mempererat komunikasi, serta memperkenalkan potensi Desa Pesing. Semoga bermanfaat bagi warga di desa maupun perantau.</p>
                    <p>Terima kasih atas dukungan Anda untuk kemajuan desa tercinta.</p>
                </div>
            </div>
        </section>

        <section id="peta" class="section peta">
            <div class="section-header">
                <p class="eyebrow">Lokasi</p>
                <h2>Peta Desa Pesing</h2>
                <p>Lihat posisi desa dan jelajahi lingkungan sekitar.</p>
            </div>
            <div class="map-card">
                <div class="map-controls">
                    <button class="btn btn-ghost">Telusuri Peta</button>
                </div>
                <div class="map-container">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3163.9614433154966!2d112.1307285!3d-7.6355815!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd6a9f9f9f9f9f9%3A0x5f5b5b5b5b5b5b5b!2sPesing%2C%20Purwoasri%2C%20Kabupaten%20Kediri%2C%20Jawa%20Timur!5e0!3m2!1sen!2sid!4v1714895045000!5m2!1sen!2sid" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </section>

        <section id="sotk" class="section sotk-preview">
            <div class="section-header">
                <p class="eyebrow">{{ $content['sotk_preview']['eyebrow'] }}</p>
                <h2>{{ $content['sotk_preview']['title'] }}</h2>
                <p>{{ $content['sotk_preview']['description'] }}</p>
            </div>
            <div class="sotk-container">
                @foreach (array_slice($content['sotk_preview']['items'], 0, 4) as $item)
                    <div class="card-sotk">
                        @if (! empty($item['image']))
                            <img src="{{ $imageUrl($item['image']) }}" alt="{{ $item['alt'] ?? $item['name'] ?? 'Perangkat desa' }}" loading="lazy">
                        @else
                            <div class="sotk-photo-placeholder">
                                <span>&#128100;</span>
                            </div>
                        @endif
                        <div class="sotk-meta">
                            <h3>{{ $item['name'] ?? '' }}</h3>
                            <p>{{ $item['role'] ?? '' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <a href="{{ route('sotk') }}" class="sotk-link">
                {{ $content['sotk_preview']['link_label'] }} <span class="link-icon">&#128421;</span>
            </a>
        </section>

        <section id="penduduk" class="section penduduk">
            <div class="section-header">
                <p class="eyebrow">{{ $content['population']['eyebrow'] }}</p>
                <h2>{{ $content['population']['title'] }}</h2>
                <p>{{ $content['population']['description'] }}</p>
            </div>
            <div class="stats-container">
                @foreach ($content['population']['items'] as $item)
                    <div class="stat-box">
                        <span>{{ $item['value'] ?? '' }}</span>
                        <p>{{ $item['label'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
            <div class="section-action">
                <a class="btn btn-primary" href="{{ route('population.detail') }}">
                    {{ $content['population']['detail_button_label'] ?? 'Lihat data penduduk lengkap' }}
                </a>
            </div>
        </section>

        <section id="berita" class="section berita">
            <div class="section-header">
                <p class="eyebrow">{{ $content['news']['eyebrow'] }}</p>
                <h2>{{ $content['news']['title'] }}</h2>
                <p>{{ $content['news']['description'] }}</p>
            </div>
            <div class="berita-container">
                @forelse ($newsItems as $index => $item)
                    <article class="berita-box">
                        @if ($item->image)
                            <img class="article-image" src="{{ str_starts_with($item->image, 'http') ? $item->image : asset($item->image) }}" alt="{{ $item->title }}" loading="lazy">
                        @endif
                        <div class="badge">{{ $item->badge }}</div>
                        <p class="news-date">{{ $formatDate($item->date) }}</p>
                        <h3>{{ $item->title }}</h3>
                        <p>{{ $item->description }}</p>
                        <a class="text-link" href="{{ route('article.show', $item) }}">
                            Baca selengkapnya
                        </a>
                    </article>
                @empty
                    <article class="berita-box">
                        <div class="badge">Info</div>
                        <h3>Belum ada berita</h3>
                        <p>Berita desa akan ditampilkan setelah admin menambahkan data baru.</p>
                    </article>
                @endforelse
            </div>
        </section>

        <section id="agenda" class="section agenda">
            <div class="section-header">
                <p class="eyebrow">{{ $content['agenda']['eyebrow'] }}</p>
                <h2>{{ $content['agenda']['title'] }}</h2>
                <p>{{ $content['agenda']['description'] }}</p>
            </div>
            <div class="agenda-grid">
                @forelse ($agendas as $index => $item)
                    <article class="agenda-card">
                        <div class="agenda-meta">
                            <span class="agenda-date">{{ $formatDate($item->date) }}</span>
                            <span class="agenda-badge {{ $item->badge_class }}">{{ $item->badge }}</span>
                        </div>
                        <h3>{{ $item->title }}</h3>
                        <p>{{ $item->description }}</p>
                        <p class="agenda-info">{{ $item->info }}</p>
                        <button class="text-link agenda-detail-trigger" type="button" data-modal-target="agenda-modal-{{ $index }}">
                            Lihat selengkapnya
                        </button>
                    </article>
                @empty
                    <article class="agenda-card">
                        <h3>Belum ada agenda</h3>
                        <p>Agenda desa akan ditampilkan setelah admin menambahkan data baru.</p>
                    </article>
                @endforelse
            </div>

            @foreach ($agendas as $index => $item)
                <div class="news-modal" id="agenda-modal-{{ $index }}" aria-hidden="true">
                    <div class="news-modal-backdrop" data-modal-close></div>
                    <div class="news-modal-panel" role="dialog" aria-modal="true" aria-labelledby="agenda-modal-title-{{ $index }}">
                        <button class="news-modal-close" type="button" aria-label="Tutup detail agenda" data-modal-close>&times;</button>
                        <div class="agenda-modal-meta">
                            <span class="agenda-date">{{ $formatDate($item->date) }}</span>
                            <span class="agenda-badge {{ $item->badge_class }}">{{ $item->badge }}</span>
                        </div>
                        <h3 id="agenda-modal-title-{{ $index }}">{{ $item->title }}</h3>
                        <p>{{ $item->description }}</p>
                        @if ($item->info)
                            <p class="agenda-info modal-info">{{ $item->info }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </section>

        <section id="layanan" class="section layanan">
            <div class="section-header">
                <p class="eyebrow">{{ $content['services']['eyebrow'] }}</p>
                <h2>{{ $content['services']['title'] }}</h2>
                <p>{{ $content['services']['description'] }}</p>
            </div>
            <div class="layanan-grid">
                <div class="layanan-card">
                    @if (session('complaint_success'))
                        <div class="form-alert">{{ session('complaint_success') }}</div>
                    @endif
                    <form class="layanan-form" action="{{ route('complaints.store') }}" method="POST" aria-label="Form Layanan dan Pengaduan">
                        @csrf
                        <div class="field">
                            <label for="nama">Nama Lengkap</label>
                            <input id="nama" name="nama" type="text" placeholder="Masukkan nama" value="{{ old('nama') }}" required>
                        </div>
                        <div class="field">
                            <label for="kontak">Kontak (HP/Email)</label>
                            <input id="kontak" name="kontak" type="text" placeholder="Nomor HP atau email" value="{{ old('kontak') }}" required>
                        </div>
                        <div class="field">
                            <label for="jenis">Jenis Layanan</label>
                            <select id="jenis" name="jenis" required>
                                <option value="">Pilih layanan</option>
                                <option value="surat_domisili" @selected(old('jenis') === 'surat_domisili')>Surat Keterangan Domisili</option>
                                <option value="surat_usaha" @selected(old('jenis') === 'surat_usaha')>Surat Keterangan Usaha</option>
                                <option value="pengaduan_warga" @selected(old('jenis') === 'pengaduan_warga')>Pengaduan Warga</option>
                                <option value="lainnya" @selected(old('jenis') === 'lainnya')>Lainnya</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="pesan">Pesan / Keterangan</label>
                            <textarea id="pesan" name="pesan" rows="4" placeholder="Tuliskan kebutuhan atau pengaduan Anda">{{ old('pesan') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Kirim Permohonan</button>
                        <a class="btn btn-ghost wapp-btn" href="{{ $content['services']['whatsapp_url'] }}" target="_blank" rel="noopener">
                            Hubungi via WhatsApp
                        </a>
                    </form>
                </div>
                <div class="layanan-card layanan-info">
                    <h3>{{ $content['services']['office_title'] }}</h3>
                    <ul>
                        @foreach ($content['services']['office_hours'] as $hour)
                            <li>{{ $hour }}</li>
                        @endforeach
                    </ul>
                    <div class="contact-block">
                        <p class="eyebrow">Kontak Cepat</p>
                        <p><span class="icon">&#128222;</span> {{ $content['services']['contact_phone'] }}</p>
                        <p><span class="icon">&#128231;</span> {{ $content['services']['contact_email'] }}</p>
                    </div>
                    <div class="note">
                        {{ $content['services']['note'] }}
                    </div>
                </div>
            </div>
        </section>

        <section id="galeri" class="section galeri">
            <div class="section-header">
                <p class="eyebrow">{{ $content['gallery']['eyebrow'] }}</p>
                <h2>{{ $content['gallery']['title'] }}</h2>
                <p>{{ $content['gallery']['description'] }}</p>
            </div>
            <div class="galeri-container">
                @foreach (array_slice($content['gallery']['items'], 0, 4) as $item)
                    <div class="galeri-box">
                        <img src="{{ $imageUrl($item['image'] ?? '') }}" alt="{{ $item['description'] ?? 'Galeri Desa' }}" class="galeri-image" loading="lazy">
                        <p class="galeri-caption">{{ $item['description'] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
            <div class="section-action">
                <a class="btn btn-primary" href="{{ route('gallery.detail') }}">Lihat foto kegiatan lengkap</a>
            </div>
        </section>
    </main>

    @include('partials.footer')

    <script src="{{ asset('assets/js/script.js') }}"></script>
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'GovernmentOrganization',
            'name' => 'Pemerintah Desa Pesing',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Jl. Semeru, Wonorenggo, Pesing, Kec. Purwoasri',
                'addressLocality' => 'Kabupaten Kediri',
                'addressRegion' => 'Jawa Timur',
                'postalCode' => '64154',
                'addressCountry' => 'ID',
            ],
            'url' => url('/'),
            'logo' => asset('assets/Images/logo Kediri.png'),
            'telephone' => '+6282150208664',
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
</body>
</html>

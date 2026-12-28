<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Desa Pesing</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body>
    @php
        $input = function (string $label, string $name, mixed $value, string $type = 'text') {
            return '<label><span>'.$label.'</span><input type="'.$type.'" name="'.$name.'" value="'.e((string) $value).'"></label>';
        };

        $textarea = function (string $label, string $name, mixed $value, int $rows = 3) {
            return '<label><span>'.$label.'</span><textarea name="'.$name.'" rows="'.$rows.'">'.e((string) $value).'</textarea></label>';
        };

        $formatDate = function (?string $date) {
            try {
                return \Illuminate\Support\Carbon::parse($date)->format('d/m/Y');
            } catch (Throwable) {
                return $date;
            }
        };
    @endphp

    <header class="admin-topbar">
        <div>
            <p class="eyebrow">Admin Website Desa</p>
            <h1>Kelola Landing Page</h1>
        </div>
        <div class="admin-actions">
            <a href="{{ route('home') }}" target="_blank">Lihat Website</a>
            <button class="secondary-action" form="logout-form" type="submit">Logout</button>
            <button form="content-form" type="submit">{{ $activeSection === 'agenda' ? 'Tambah Agenda' : ($activeSection === 'news' ? 'Tambah Artikel' : ($activeSection === 'gallery' ? 'Tambah Foto' : 'Simpan '.$sections[$activeSection])) }}</button>
        </div>
    </header>
    <form id="logout-form" method="POST" action="{{ route('admin.logout') }}">
        @csrf
    </form>

    <main class="admin-shell">
        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="admin-layout">
            <aside class="admin-sidebar" aria-label="Menu fitur admin">
                <p class="eyebrow">Menu Konten</p>
                @foreach ($sections as $key => $label)
                    <a class="{{ $activeSection === $key ? 'active' : '' }}" href="{{ route('admin.dashboard.section', $key) }}">
                        {{ $label }}
                    </a>
                @endforeach
            </aside>

            <form id="content-form" method="POST" action="{{ $activeSection === 'agenda' ? route('admin.agendas.store') : ($activeSection === 'news' ? route('admin.news.store') : ($activeSection === 'gallery' ? route('admin.gallery.store') : route('admin.dashboard.update', $activeSection))) }}" enctype="multipart/form-data">
                @csrf

            @if ($activeSection === 'hero')
            <section class="panel">
                <div class="panel-heading">
                    <p class="eyebrow">Hero</p>
                    <h2>Bagian Pembuka</h2>
                </div>
                <div class="form-grid">
                    {!! $input('Eyebrow', 'hero[eyebrow]', $content['hero']['eyebrow']) !!}
                    {!! $input('Judul', 'hero[title]', $content['hero']['title']) !!}
                    {!! $textarea('Deskripsi', 'hero[lead]', $content['hero']['lead']) !!}
                    {!! $input('Teks Tombol Utama', 'hero[primary_label]', $content['hero']['primary_label']) !!}
                    {!! $input('Link Tombol Utama', 'hero[primary_url]', $content['hero']['primary_url']) !!}
                    {!! $input('Teks Tombol Kedua', 'hero[secondary_label]', $content['hero']['secondary_label']) !!}
                    {!! $input('Link Tombol Kedua', 'hero[secondary_url]', $content['hero']['secondary_url']) !!}
                </div>
                <h3>Tag Hero</h3>
                <div class="repeat-grid">
                    @foreach ($content['hero']['tags'] as $index => $tag)
                        {!! $input('Tag '.($index + 1), "hero[tags][$index]", $tag) !!}
                    @endforeach
                </div>
                <h3>Slide Gambar</h3>
                <div class="repeat-grid">
                    @foreach ($content['hero']['slides'] as $index => $slide)
                        <div class="mini-card">
                            {!! $input('Path Gambar', "hero[slides][$index][image]", $slide['image'] ?? '') !!}
                            {!! $input('Alt Gambar', "hero[slides][$index][alt]", $slide['alt'] ?? '') !!}
                        </div>
                    @endforeach
                </div>
            </section>
            @endif

            @if ($activeSection === 'features')
            <section class="panel">
                <div class="panel-heading">
                    <p class="eyebrow">Jelajahi Desa</p>
                    <h2>Kartu Navigasi Cepat</h2>
                </div>
                <div class="form-grid">
                    {!! $input('Eyebrow', 'features[eyebrow]', $content['features']['eyebrow']) !!}
                    {!! $input('Judul', 'features[title]', $content['features']['title']) !!}
                    {!! $textarea('Deskripsi', 'features[description]', $content['features']['description']) !!}
                </div>
                <div class="repeat-grid">
                    @foreach ($content['features']['items'] as $index => $item)
                        <div class="mini-card">
                            {!! $input('Judul Kartu', "features[items][$index][title]", $item['title'] ?? '') !!}
                            {!! $textarea('Deskripsi', "features[items][$index][description]", $item['description'] ?? '') !!}
                            {!! $input('Path Ikon', "features[items][$index][image]", $item['image'] ?? '') !!}
                            {!! $input('Alt Ikon', "features[items][$index][alt]", $item['alt'] ?? '') !!}
                            {!! $input('Teks Link', "features[items][$index][link_label]", $item['link_label'] ?? '') !!}
                            {!! $input('URL Link', "features[items][$index][link_url]", $item['link_url'] ?? '') !!}
                        </div>
                    @endforeach
                </div>
            </section>
            @endif

            @if ($activeSection === 'sotk_preview')
            <section class="panel">
                <div class="panel-heading">
                    <p class="eyebrow">SOTK</p>
                    <h2>Data Perangkat Desa</h2>
                </div>
                <div class="table-wrap">
                    <table class="admin-table form-table">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>Jabatan</th>
                                <th>Upload Foto</th>
                                <th>Alt Foto</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($content['sotk_preview']['items'] as $index => $item)
                                <tr>
                                    <td>
                                        @if (! empty($item['image']))
                                            <img class="table-preview-image" src="{{ str_starts_with($item['image'], 'http') ? $item['image'] : asset($item['image']) }}" alt="{{ $item['alt'] ?? $item['name'] ?? 'Foto perangkat desa' }}">
                                        @else
                                            <div class="table-photo-empty">Belum ada</div>
                                        @endif
                                    </td>
                                    <td>
                                        <input type="text" name="sotk_preview[items][{{ $index }}][name]" value="{{ $item['name'] ?? '' }}">
                                    </td>
                                    <td>
                                        <input type="text" name="sotk_preview[items][{{ $index }}][role]" value="{{ $item['role'] ?? '' }}">
                                    </td>
                                    <td>
                                        <input type="hidden" name="sotk_preview[items][{{ $index }}][existing_image]" value="{{ $item['image'] ?? '' }}">
                                        <input type="file" name="sotk_preview[items][{{ $index }}][image_file]" accept="image/*">
                                    </td>
                                    <td>
                                        <input type="text" name="sotk_preview[items][{{ $index }}][alt]" value="{{ $item['alt'] ?? '' }}">
                                    </td>
                                </tr>
                            @endforeach
                            @php
                                $startIndex = count($content['sotk_preview']['items']);
                            @endphp
                            @for ($extra = 0; $extra < 3; $extra++)
                                @php
                                    $index = $startIndex + $extra;
                                @endphp
                                <tr class="empty-input-row">
                                    <td>
                                        <div class="table-photo-empty">Baru</div>
                                    </td>
                                    <td>
                                        <input type="text" name="sotk_preview[items][{{ $index }}][name]" value="" placeholder="Nama perangkat baru">
                                    </td>
                                    <td>
                                        <input type="text" name="sotk_preview[items][{{ $index }}][role]" value="" placeholder="Jabatan baru">
                                    </td>
                                    <td>
                                        <input type="hidden" name="sotk_preview[items][{{ $index }}][existing_image]" value="">
                                        <input type="file" name="sotk_preview[items][{{ $index }}][image_file]" accept="image/*">
                                    </td>
                                    <td>
                                        <input type="text" name="sotk_preview[items][{{ $index }}][alt]" value="" placeholder="Keterangan foto">
                                    </td>
                                </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
            </section>
            @endif

            @if ($activeSection === 'sotk_full')
            <section class="panel">
                <div class="panel-heading">
                    <p class="eyebrow">SOTK Lengkap</p>
                    <h2>Data Lengkap Perangkat Desa</h2>
                </div>
                <div class="table-wrap">
                    <table class="admin-table form-table">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>Jabatan</th>
                                <th>Upload Foto</th>
                                <th>Alt Foto</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($content['sotk_full']['items'] as $index => $item)
                                <tr>
                                    <td>
                                        @if (! empty($item['image']))
                                            <img class="table-preview-image" src="{{ str_starts_with($item['image'], 'http') ? $item['image'] : asset($item['image']) }}" alt="{{ $item['alt'] ?? $item['name'] ?? 'Foto perangkat desa' }}">
                                        @else
                                            <div class="table-photo-empty">Belum ada</div>
                                        @endif
                                    </td>
                                    <td>
                                        <input type="text" name="sotk_full[items][{{ $index }}][name]" value="{{ $item['name'] ?? '' }}">
                                    </td>
                                    <td>
                                        <input type="text" name="sotk_full[items][{{ $index }}][role]" value="{{ $item['role'] ?? '' }}">
                                    </td>
                                    <td>
                                        <input type="hidden" name="sotk_full[items][{{ $index }}][existing_image]" value="{{ $item['image'] ?? '' }}">
                                        <input type="file" name="sotk_full[items][{{ $index }}][image_file]" accept="image/*">
                                    </td>
                                    <td>
                                        <input type="text" name="sotk_full[items][{{ $index }}][alt]" value="{{ $item['alt'] ?? '' }}">
                                    </td>
                                </tr>
                            @endforeach
                            @php
                                $startIndex = count($content['sotk_full']['items']);
                            @endphp
                            @for ($extra = 0; $extra < 3; $extra++)
                                @php
                                    $index = $startIndex + $extra;
                                @endphp
                                <tr class="empty-input-row">
                                    <td>
                                        <div class="table-photo-empty">Baru</div>
                                    </td>
                                    <td>
                                        <input type="text" name="sotk_full[items][{{ $index }}][name]" value="" placeholder="Nama perangkat baru">
                                    </td>
                                    <td>
                                        <input type="text" name="sotk_full[items][{{ $index }}][role]" value="" placeholder="Jabatan baru">
                                    </td>
                                    <td>
                                        <input type="hidden" name="sotk_full[items][{{ $index }}][existing_image]" value="">
                                        <input type="file" name="sotk_full[items][{{ $index }}][image_file]" accept="image/*">
                                    </td>
                                    <td>
                                        <input type="text" name="sotk_full[items][{{ $index }}][alt]" value="" placeholder="Keterangan foto">
                                    </td>
                                </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
            </section>
            @endif

            @if ($activeSection === 'population')
            <section class="panel">
                <div class="panel-heading">
                    <p class="eyebrow">Penduduk</p>
                    <h2>Administrasi Penduduk</h2>
                </div>
                <div class="form-grid">
                    {!! $input('Eyebrow', 'population[eyebrow]', $content['population']['eyebrow']) !!}
                    {!! $input('Judul', 'population[title]', $content['population']['title']) !!}
                    {!! $textarea('Deskripsi', 'population[description]', $content['population']['description']) !!}
                    {!! $input('Teks Tombol Detail', 'population[detail_button_label]', $content['population']['detail_button_label'] ?? 'Lihat data penduduk lengkap') !!}
                </div>
                <div class="repeat-grid compact">
                    @foreach ($content['population']['items'] as $index => $item)
                        <div class="mini-card">
                            {!! $input('Angka', "population[items][$index][value]", $item['value'] ?? '') !!}
                            {!! $input('Label', "population[items][$index][label]", $item['label'] ?? '') !!}
                        </div>
                    @endforeach
                </div>
                <h3>Data Per Dusun</h3>
                <div class="repeat-grid">
                    @foreach ($content['population']['hamlets'] as $index => $hamlet)
                        <div class="mini-card">
                            {!! $input('Nama Dusun', "population[hamlets][$index][name]", $hamlet['name'] ?? '') !!}
                            {!! $input('Penduduk', "population[hamlets][$index][population]", $hamlet['population'] ?? '0') !!}
                            {!! $input('Kepala Keluarga', "population[hamlets][$index][families]", $hamlet['families'] ?? '0') !!}
                            {!! $input('Penduduk Sementara', "population[hamlets][$index][temporary]", $hamlet['temporary'] ?? '0') !!}
                            {!! $input('Laki-Laki', "population[hamlets][$index][male]", $hamlet['male'] ?? '0') !!}
                            {!! $input('Perempuan', "population[hamlets][$index][female]", $hamlet['female'] ?? '0') !!}
                            {!! $input('Mutasi Penduduk', "population[hamlets][$index][mutation]", $hamlet['mutation'] ?? '0') !!}
                        </div>
                    @endforeach
                </div>
            </section>
            @endif

            @if ($activeSection === 'news')
            <section class="panel">
                <div class="panel-heading">
                    <p class="eyebrow">Artikel</p>
                    <h2>Tambah Artikel Kegiatan</h2>
                </div>
                <div class="form-grid">
                    <label>
                        <span>Tanggal</span>
                        <input type="date" name="date" value="{{ old('date') }}">
                    </label>
                    <label>
                        <span>Jenis Artikel</span>
                        <select name="badge">
                            @foreach (['Berita', 'Pengumuman', 'Kegiatan', 'Info'] as $badge)
                                <option value="{{ $badge }}" @selected(old('badge', 'Berita') === $badge)>{{ $badge }}</option>
                            @endforeach
                        </select>
                        <small class="field-help">Jenis ini akan tampil sebagai label kecil di kartu berita.</small>
                    </label>
                    {!! $input('Judul Artikel', 'title', old('title')) !!}
                    <label>
                        <span>Foto Utama Artikel</span>
                        <input type="file" name="image_file" accept="image/*">
                    </label>
                    {!! $textarea('Ringkasan Artikel', 'description', old('description')) !!}
                    {!! $textarea('Isi Artikel Lengkap', 'detail', old('detail'), 7) !!}
                </div>
            </section>

            <section class="panel">
                <div class="panel-heading">
                    <p class="eyebrow">Daftar</p>
                    <h2>Seluruh Artikel</h2>
                </div>
                <div class="table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th>Foto</th>
                                <th>Judul</th>
                                <th>Ringkasan</th>
                                <th>Detail</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($newsItems as $news)
                                <tr>
                                    <td>{{ $formatDate($news->date) }}</td>
                                    <td>{{ $news->badge }}</td>
                                    <td>
                                        @if ($news->image)
                                            <img class="table-preview-image" src="{{ str_starts_with($news->image, 'http') ? $news->image : asset($news->image) }}" alt="{{ $news->title }}">
                                        @else
                                            <div class="table-photo-empty">Belum ada</div>
                                        @endif
                                    </td>
                                    <td>{{ $news->title }}</td>
                                    <td>{{ $news->description ?: '-' }}</td>
                                    <td>{{ $news->detail ?: '-' }}</td>
                                    <td>
                                        <button class="btn-danger" type="submit" formaction="{{ route('admin.news.destroy', $news) }}" formmethod="POST">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="empty-table">Belum ada artikel.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
            @endif

            @if ($activeSection === 'agenda')
            <section class="panel">
                <div class="panel-heading">
                    <p class="eyebrow">Agenda</p>
                    <h2>Tambah Agenda Baru</h2>
                </div>
                <div class="form-grid">
                    <label>
                        <span>Tanggal</span>
                        <input type="date" name="date" value="{{ old('date') }}">
                        <small class="field-help">Klik ikon kalender untuk memilih tanggal agenda.</small>
                    </label>
                    <label>
                        <span>Badge</span>
                        <select name="badge">
                            @foreach (['Info', 'Pengumuman', 'Akan datang', 'Kegiatan'] as $badge)
                                <option value="{{ $badge }}" @selected(old('badge', 'Info') === $badge)>{{ $badge }}</option>
                            @endforeach
                        </select>
                        <small class="field-help">Badge adalah label kecil/status yang tampil di kartu agenda.</small>
                    </label>
                    <label>
                        <span>Warna Badge</span>
                        <select name="badge_class">
                            <option value="agenda-upcoming" @selected(old('badge_class') === 'agenda-upcoming')>Hijau</option>
                            <option value="agenda-info-badge" @selected(old('badge_class', 'agenda-info-badge') === 'agenda-info-badge')>Kuning</option>
                            <option value="agenda-announcement" @selected(old('badge_class') === 'agenda-announcement')>Pengumuman</option>
                        </select>
                    </label>
                    {!! $input('Judul Agenda', 'title', old('title')) !!}
                    {!! $textarea('Deskripsi', 'description', old('description')) !!}
                    {!! $input('Info Waktu/Lokasi', 'info', old('info')) !!}
                </div>
            </section>

            <section class="panel">
                <div class="panel-heading">
                    <p class="eyebrow">Daftar</p>
                    <h2>Seluruh Agenda</h2>
                </div>
                <div class="table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Badge</th>
                                <th>Judul</th>
                                <th>Deskripsi</th>
                                <th>Info</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($agendas as $agenda)
                                <tr>
                                    <td>{{ $formatDate($agenda->date) }}</td>
                                    <td>{{ $agenda->badge }}</td>
                                    <td>{{ $agenda->title }}</td>
                                    <td>{{ $agenda->description ?: '-' }}</td>
                                    <td>{{ $agenda->info ?: '-' }}</td>
                                    <td>
                                        <button class="btn-danger" type="submit" formaction="{{ route('admin.agendas.destroy', $agenda) }}" formmethod="POST">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="empty-table">Belum ada agenda.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
            @endif

            @if ($activeSection === 'services')
            <section class="panel">
                <div class="panel-heading">
                    <p class="eyebrow">Layanan</p>
                    <h2>Kontak Layanan</h2>
                </div>
                <div class="form-grid">
                    {!! $input('Link WhatsApp', 'services[whatsapp_url]', $content['services']['whatsapp_url']) !!}
                    {!! $input('Judul Jam Layanan', 'services[office_title]', $content['services']['office_title']) !!}
                    {!! $input('Telepon Kontak', 'services[contact_phone]', $content['services']['contact_phone']) !!}
                    {!! $input('Email/Alamat Kontak', 'services[contact_email]', $content['services']['contact_email']) !!}
                    {!! $textarea('Catatan', 'services[note]', $content['services']['note']) !!}
                </div>
                <h3>Jam Layanan</h3>
                <div class="repeat-grid compact">
                    @foreach ($content['services']['office_hours'] as $index => $hour)
                        {!! $input('Jam '.($index + 1), "services[office_hours][$index]", $hour) !!}
                    @endforeach
                </div>
            </section>

            <section class="panel">
                <div class="panel-heading">
                    <p class="eyebrow">Data Warga</p>
                    <h2>Pengaduan Masuk</h2>
                </div>
                <div class="table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Nama</th>
                                <th>Kontak</th>
                                <th>Jenis</th>
                                <th>Pesan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($complaints as $complaint)
                                <tr>
                                    <td>{{ $complaint->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $complaint->name }}</td>
                                    <td>{{ $complaint->contact }}</td>
                                    <td>{{ str_replace('_', ' ', $complaint->service_type) }}</td>
                                    <td>{{ $complaint->message ?: '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="empty-table">Belum ada pengaduan warga.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
            @endif

            @if ($activeSection === 'gallery')
            <section class="panel">
                <div class="panel-heading">
                    <p class="eyebrow">Galeri</p>
                    <h2>Tambah Foto Galeri</h2>
                </div>
                <div class="form-grid">
                    <label>
                        <span>Upload Gambar</span>
                        <input type="file" name="image_file" accept="image/*" required>
                    </label>
                    {!! $textarea('Penjelasan Gambar', 'description', old('description'), 4) !!}
                </div>
            </section>

            <section class="panel">
                <div class="panel-heading">
                    <p class="eyebrow">Daftar</p>
                    <h2>Foto Galeri Tersimpan</h2>
                </div>
                <div class="table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Penjelasan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($content['gallery']['items'] as $index => $item)
                                <tr>
                                    <td>
                                        @if (! empty($item['image']))
                                            <img class="table-preview-image" src="{{ str_starts_with($item['image'], 'http') ? $item['image'] : asset($item['image']) }}" alt="{{ $item['description'] ?? 'Gambar galeri' }}">
                                        @else
                                            <div class="table-photo-empty">Belum ada</div>
                                        @endif
                                    </td>
                                    <td>{{ $item['description'] ?? '-' }}</td>
                                    <td>
                                        <button class="btn-danger" type="submit" formaction="{{ route('admin.gallery.destroy', $index) }}" formmethod="POST" formnovalidate>
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="empty-table">Belum ada foto galeri.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
            @endif

            @if ($activeSection === 'footer')
            <section class="panel">
                <div class="panel-heading">
                    <p class="eyebrow">Footer</p>
                    <h2>Kontak & Link</h2>
                </div>
                <div class="form-grid">
                    {!! $input('Nama Instansi', 'footer[title]', $content['footer']['title']) !!}
                    {!! $textarea('Alamat', 'footer[address]', $content['footer']['address']) !!}
                    {!! $input('Telepon', 'footer[phone]', $content['footer']['phone']) !!}
                    {!! $input('Email/Alamat Kontak', 'footer[email]', $content['footer']['email']) !!}
                </div>
                <h3>Sosial Media</h3>
                <div class="repeat-grid compact">
                    @foreach ($content['footer']['social_links'] ?? [] as $index => $social)
                        <div class="mini-card">
                            {!! $input('Nama Sosial Media', "footer[social_links][$index][label]", $social['label'] ?? '') !!}
                            {!! $input('Teks Ikon', "footer[social_links][$index][icon]", $social['icon'] ?? '') !!}
                            {!! $input('Link Akun', "footer[social_links][$index][url]", $social['url'] ?? '') !!}
                        </div>
                    @endforeach
                </div>
                <h3>Nomor Penting</h3>
                <div class="repeat-grid compact">
                    @foreach ($content['footer']['important_numbers'] as $index => $number)
                        @php
                            $number = is_array($number) ? $number : ['label' => $number, 'url' => '#'];
                        @endphp
                        <div class="mini-card">
                            {!! $input('Nama Kontak', "footer[important_numbers][$index][label]", $number['label'] ?? '') !!}
                            {!! $input('Link WhatsApp / URL', "footer[important_numbers][$index][url]", $number['url'] ?? '') !!}
                        </div>
                    @endforeach
                </div>
                <h3>Link Jelajahi</h3>
                <div class="repeat-grid compact">
                    @foreach ($content['footer']['links'] as $index => $link)
                        <div class="mini-card">
                            {!! $input('Label', "footer[links][$index][label]", $link['label'] ?? '') !!}
                            {!! $input('URL', "footer[links][$index][url]", $link['url'] ?? '') !!}
                        </div>
                    @endforeach
                </div>
            </section>
            @endif

            <div class="sticky-save">
                <a href="{{ route('home') }}" target="_blank">Preview</a>
                <button type="submit">{{ $activeSection === 'agenda' ? 'Tambah Agenda' : ($activeSection === 'news' ? 'Tambah Artikel' : ($activeSection === 'gallery' ? 'Tambah Foto' : 'Simpan '.$sections[$activeSection])) }}</button>
            </div>
            </form>
        </div>
    </main>
</body>
</html>

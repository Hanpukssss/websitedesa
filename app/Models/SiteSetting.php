<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value'];

    protected $casts = [
        'value' => 'array',
    ];

    public static function getValue(string $key, array $default = []): array
    {
        return static::query()->where('key', $key)->value('value') ?? $default;
    }

    public static function putValue(string $key, array $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }

    public static function defaults(): array
    {
        return [
            'hero' => [
                'eyebrow' => 'Selamat datang',
                'title' => 'Website Resmi Desa Pesing',
                'lead' => 'Pusat informasi, layanan publik, dan dokumentasi kegiatan Desa Pesing di Kabupaten Kediri.',
                'primary_label' => 'Jelajahi Desa',
                'primary_url' => '#profil',
                'secondary_label' => 'Lihat Struktur',
                'secondary_url' => '/sotk',
                'tags' => ['Transparansi', 'Layanan Publik', 'Informasi Terkini'],
                'slides' => [
                    ['image' => 'assets/Images/kantor desa.jpg', 'alt' => 'Kantor Desa Pesing'],
                    ['image' => 'assets/Images/pagi.jpg', 'alt' => 'Pagi di Desa Pesing'],
                    ['image' => 'assets/Images/3.jpg', 'alt' => 'Aktivitas Desa'],
                    ['image' => 'assets/Images/sore.jpg', 'alt' => 'Sore di Desa Pesing'],
                ],
            ],
            'features' => [
                'eyebrow' => 'Navigasi cepat',
                'title' => 'Jelajahi Desa',
                'description' => 'Temukan profil desa, potensi, berita terkini, dan layanan yang telah dikurasi untuk warga.',
                'items' => [
                    ['title' => 'Profil Desa', 'description' => 'Data umum, visi misi, dan karakter Desa Pesing.', 'image' => 'assets/Images/profil desa.png', 'alt' => 'Profil Desa', 'link_label' => 'Lihat struktur & detail', 'link_url' => '#sotk'],
                    ['title' => 'Penduduk', 'description' => 'Statistik penduduk terbarui untuk mendukung layanan.', 'image' => 'assets/Images/Penduduk.png', 'alt' => 'Penduduk', 'link_label' => 'Lihat angka', 'link_url' => '#penduduk'],
                    ['title' => 'Berita', 'description' => 'Kabar terbaru kegiatan pemerintahan dan warga.', 'image' => 'assets/Images/Berita.png', 'alt' => 'Berita', 'link_label' => 'Baca berita', 'link_url' => '#berita'],
                    ['title' => 'Kontak', 'description' => 'Hubungi perangkat desa dan akses kanal resmi.', 'image' => 'assets/Images/kontak.png', 'alt' => 'Kontak', 'link_label' => 'Hubungi kami', 'link_url' => '#kontak'],
                ],
            ],
            'sotk_preview' => [
                'eyebrow' => 'Struktur',
                'title' => 'SOTK Desa',
                'description' => 'Intip jajaran inti perangkat desa Pesing.',
                'link_label' => 'Lihat struktur lengkap',
                'items' => [
                    ['name' => 'Oktotina Mayline A.H', 'role' => 'Kepala Desa', 'image' => 'assets/Images/kantor desa.jpg', 'alt' => 'Kepala Desa'],
                    ['name' => 'Hendra Dwi Cahyono S.H', 'role' => 'Sekretaris Desa', 'image' => 'assets/Images/sekdes.jpg', 'alt' => 'Sekretaris Desa'],
                    ['name' => 'Harminto', 'role' => 'Kasi Pemerintahan', 'image' => '', 'alt' => 'Kasi Pemerintahan'],
                    ['name' => 'Siti Marwiyah', 'role' => 'Kasi Pelayanan', 'image' => '', 'alt' => 'Kasi Pelayanan'],
                    ['name' => 'Ferdian Husna Ahmad', 'role' => 'Kasi Kesejahteraan', 'image' => '', 'alt' => 'Kasi Kesejahteraan'],
                    ['name' => 'Misbachul Munir', 'role' => 'Kaur Tata Usaha & Umum', 'image' => 'assets/Images/arpan.jpg', 'alt' => 'Kaur Umum'],
                    ['name' => 'Agus Purnomo', 'role' => 'Kaur Perencanaan', 'image' => '', 'alt' => 'Kaur Perencanaan'],
                    ['name' => 'Moch Patiraga', 'role' => 'Kaur Keuangan', 'image' => 'assets/Images/saleh.jpg', 'alt' => 'Kaur Keuangan'],
                    ['name' => 'Wahyu Suferi', 'role' => 'Kepala Dusun Pesing', 'image' => '', 'alt' => 'Kepala Dusun Pesing'],
                    ['name' => 'Sutikno', 'role' => 'Kepala Dusun Wonorenggo', 'image' => '', 'alt' => 'Kepala Dusun Wonorenggo'],
                    ['name' => 'Muhammad Syahadine Arinto Indra Kurniawan', 'role' => 'Kepala Dusun Semanding', 'image' => '', 'alt' => 'Kepala Dusun Semanding'],
                    ['name' => 'Puji Isyanto', 'role' => 'Kepala Dusun Gempol Payung', 'image' => '', 'alt' => 'Kepala Dusun Gempol Payung'],
                ],
            ],
            'sotk_full' => [
                'items' => [
                    ['name' => 'Oktotina Mayline A.H', 'role' => 'Kepala Desa', 'image' => '', 'alt' => 'Kepala Desa'],
                    ['name' => 'Hendra Dwi Cahyono S.H', 'role' => 'Sekretaris Desa', 'image' => '', 'alt' => 'Sekretaris Desa'],
                    ['name' => 'Harminto', 'role' => 'Kasi Pemerintahan', 'image' => '', 'alt' => 'Kasi Pemerintahan'],
                    ['name' => 'Siti Marwiyah', 'role' => 'Kasi Pelayanan', 'image' => '', 'alt' => 'Kasi Pelayanan'],
                    ['name' => 'Ferdian Husna Ahmad', 'role' => 'Kasi Kesejahteraan', 'image' => '', 'alt' => 'Kasi Kesejahteraan'],
                    ['name' => 'Misbachul Munir', 'role' => 'Kaur Tata Usaha dan Umum', 'image' => '', 'alt' => 'Kaur Tata Usaha dan Umum'],
                    ['name' => 'Agus Purnomo', 'role' => 'Kaur Perencanaan', 'image' => '', 'alt' => 'Kaur Perencanaan'],
                    ['name' => 'Moch Patiraga', 'role' => 'Kaur Keuangan', 'image' => '', 'alt' => 'Kaur Keuangan'],
                    ['name' => 'Wahyu Suferi', 'role' => 'Kepala Dusun Pesing', 'image' => '', 'alt' => 'Kepala Dusun Pesing'],
                    ['name' => 'Sutikno', 'role' => 'Kepala Dusun Wonorenggo', 'image' => '', 'alt' => 'Kepala Dusun Wonorenggo'],
                    ['name' => 'Muhammad Syahadine Arinto Indra Kurniawan', 'role' => 'Kepala Dusun Semanding', 'image' => '', 'alt' => 'Kepala Dusun Semanding'],
                    ['name' => 'Puji Isyanto', 'role' => 'Kepala Dusun Gempol Payung', 'image' => '', 'alt' => 'Kepala Dusun Gempol Payung'],
                ],
            ],
            'population' => [
                'eyebrow' => 'Data ringkas',
                'title' => 'Administrasi Penduduk',
                'description' => 'Pengelolaan data kependudukan digital untuk pelayanan publik yang efektif.',
                'detail_button_label' => 'Lihat data penduduk lengkap',
                'items' => [
                    ['value' => '1.157', 'label' => 'Penduduk'],
                    ['value' => '305', 'label' => 'Kepala Keluarga'],
                    ['value' => '64', 'label' => 'Penduduk Sementara'],
                    ['value' => '609', 'label' => 'Laki-Laki'],
                    ['value' => '548', 'label' => 'Perempuan'],
                    ['value' => '18', 'label' => 'Mutasi Penduduk'],
                ],
                'hamlets' => [
                    ['name' => 'Dusun Pesing', 'population' => '0', 'families' => '0', 'temporary' => '0', 'male' => '0', 'female' => '0', 'mutation' => '0'],
                    ['name' => 'Dusun Wonorenggo', 'population' => '0', 'families' => '0', 'temporary' => '0', 'male' => '0', 'female' => '0', 'mutation' => '0'],
                    ['name' => 'Dusun Semanding', 'population' => '0', 'families' => '0', 'temporary' => '0', 'male' => '0', 'female' => '0', 'mutation' => '0'],
                    ['name' => 'Dusun Gempol Payung', 'population' => '0', 'families' => '0', 'temporary' => '0', 'male' => '0', 'female' => '0', 'mutation' => '0'],
                    ['name' => 'Dusun Magersari', 'population' => '0', 'families' => '0', 'temporary' => '0', 'male' => '0', 'female' => '0', 'mutation' => '0'],
                ],
            ],
            'news' => [
                'eyebrow' => 'Berita Desa',
                'title' => 'Kabar Terbaru',
                'description' => 'Kompilasi berita dan pengumuman terkini.',
                'items' => [
                    ['badge' => 'Berita', 'date' => '12 Januari 2025', 'title' => 'Pelatihan UMKM', 'description' => 'Workshop peningkatan kapasitas usaha warga Pesing.', 'detail' => 'Pelatihan UMKM diselenggarakan untuk membantu warga meningkatkan kemampuan produksi, pemasaran, dan pengelolaan usaha kecil. Kegiatan ini terbuka untuk pelaku usaha rumahan, pemuda desa, dan warga yang ingin memulai usaha baru.', 'link_label' => 'Baca selengkapnya', 'link_url' => '#'],
                    ['badge' => 'Pengumuman', 'date' => '15 Januari 2025', 'title' => 'Gotong Royong', 'description' => 'Jadwal kerja bakti lingkungan akhir pekan ini.', 'detail' => 'Kegiatan gotong royong akan difokuskan pada pembersihan lingkungan, saluran air, dan area sekitar fasilitas umum desa. Warga diharapkan membawa alat kebersihan masing-masing dan berkumpul sesuai titik yang diumumkan perangkat desa.', 'link_label' => 'Lihat jadwal', 'link_url' => '#'],
                    ['badge' => 'Kegiatan', 'date' => '18 Januari 2025', 'title' => 'Layanan Administrasi', 'description' => 'Pelayanan KTP, KK, dan surat keterangan dibuka tiap Senin.', 'detail' => 'Pelayanan administrasi desa melayani kebutuhan surat keterangan, pengantar KTP, KK, domisili, dan dokumen pendukung lainnya. Warga disarankan membawa dokumen pendukung agar proses pelayanan lebih cepat.', 'link_label' => 'Info layanan', 'link_url' => '#'],
                ],
            ],
            'agenda' => [
                'eyebrow' => 'Agenda & Pengumuman',
                'title' => 'Kalender Warga',
                'description' => 'Jadwal kerja bakti, posyandu, musyawarah desa, dan info penting lainnya.',
                'items' => [
                    ['date' => 'Minggu, 12 Jan', 'badge' => 'Akan datang', 'badge_class' => 'agenda-upcoming', 'title' => 'Kerja Bakti Bersih Desa', 'description' => 'Fokus area: sepanjang Jl. Semeru dan balai desa.', 'info' => 'Waktu: 07.00 WIB | Titik kumpul: Balai Desa'],
                    ['date' => 'Rabu, 15 Jan', 'badge' => 'Info', 'badge_class' => 'agenda-info-badge', 'title' => 'Posyandu Mawar', 'description' => 'Layanan imunisasi balita, cek kesehatan ibu, dan konsultasi gizi.', 'info' => 'Waktu: 08.00-11.00 WIB | Lokasi: Posyandu Dusun Pesing'],
                    ['date' => 'Sabtu, 18 Jan', 'badge' => 'Pengumuman', 'badge_class' => 'agenda-announcement', 'title' => 'Musyawarah Desa', 'description' => 'Paparan rencana pembangunan dan penetapan prioritas 2025.', 'info' => 'Waktu: 19.00 WIB | Lokasi: Balai Desa Pesing'],
                ],
            ],
            'services' => [
                'eyebrow' => 'Layanan Publik',
                'title' => 'Layanan & Pengaduan',
                'description' => 'Ajukan permohonan surat, pengaduan warga, atau pertanyaan seputar layanan desa.',
                'whatsapp_url' => 'https://wa.me/6282150208664',
                'office_title' => 'Jam Layanan Balai Desa',
                'office_hours' => ['Senin-Kamis: 08.00-14.00 WIB', 'Jumat: 08.00-11.30 WIB', 'Sabtu: 09.00-12.00 WIB (pelayanan administrasi)'],
                'contact_phone' => '082150208664 (Kantor Desa)',
                'contact_email' => 'Pesing',
                'note' => 'Lampirkan dokumen pendukung saat datang ke kantor atau saat mengirim via WhatsApp agar proses lebih cepat.',
            ],
            'gallery' => [
                'eyebrow' => 'Dokumentasi',
                'title' => 'Galeri Desa',
                'description' => 'Potret aktivitas dan suasana Desa Pesing.',
                'items' => [
                    ['image' => 'assets/Images/kantor desa.jpg', 'description' => 'Kantor Desa'],
                    ['image' => 'assets/Images/pagi.jpg', 'description' => 'Pagi Desa'],
                    ['image' => 'assets/Images/3.jpg', 'description' => 'Aktivitas Desa'],
                    ['image' => 'assets/Images/sore.jpg', 'description' => 'Sore Desa'],
                ],
            ],
            'footer' => [
                'title' => 'Pemerintah Desa Pesing',
                'address' => 'Jl. Semeru, Wonorenggo, Pesing, Kec. Purwoasri, Kabupaten Kediri, Jawa Timur 64154.',
                'phone' => '082150208664',
                'email' => 'Pesing',
                'social_links' => [
                    ['label' => 'Instagram', 'icon' => 'IG', 'url' => '#'],
                    ['label' => 'Facebook', 'icon' => 'FB', 'url' => '#'],
                    ['label' => 'YouTube', 'icon' => 'YT', 'url' => '#'],
                    ['label' => 'TikTok', 'icon' => 'TT', 'url' => '#'],
                ],
                'important_numbers' => [
                    ['label' => 'Kades Pesing', 'url' => 'https://wa.me/6282150208664'],
                    ['label' => 'Mobil Siaga Pesing', 'url' => 'https://wa.me/6282150208664'],
                ],
                'links' => [
                    ['label' => 'Website Kemendesa', 'url' => 'https://kemendesa.go.id/'],
                    ['label' => 'Website Kabupaten Kediri', 'url' => 'https://kedirikab.go.id/'],
                ],
                'copyright' => '© 2025 Powered by PMM Universitas Muhammadiyah Malang',
            ],
        ];
    }

    public static function allContent(): array
    {
        $defaults = static::defaults();

        foreach (array_keys($defaults) as $key) {
            $defaults[$key] = array_replace_recursive($defaults[$key], static::getValue($key, []));
        }

        return $defaults;
    }
}

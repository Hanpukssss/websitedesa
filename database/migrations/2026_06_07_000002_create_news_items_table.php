<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('news_items')) {
            return;
        }

        Schema::create('news_items', function (Blueprint $table) {
            $table->id();
            $table->string('badge')->default('Berita');
            $table->date('date');
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('detail')->nullable();
            $table->timestamps();
        });

        DB::table('news_items')->insert([
            [
                'badge' => 'Berita',
                'date' => '2025-01-12',
                'title' => 'Pelatihan UMKM',
                'description' => 'Workshop peningkatan kapasitas usaha warga Pesing.',
                'detail' => 'Pelatihan UMKM diselenggarakan untuk membantu warga meningkatkan kemampuan produksi, pemasaran, dan pengelolaan usaha kecil. Kegiatan ini terbuka untuk pelaku usaha rumahan, pemuda desa, dan warga yang ingin memulai usaha baru.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'badge' => 'Pengumuman',
                'date' => '2025-01-15',
                'title' => 'Gotong Royong',
                'description' => 'Jadwal kerja bakti lingkungan akhir pekan ini.',
                'detail' => 'Kegiatan gotong royong akan difokuskan pada pembersihan lingkungan, saluran air, dan area sekitar fasilitas umum desa. Warga diharapkan membawa alat kebersihan masing-masing dan berkumpul sesuai titik yang diumumkan perangkat desa.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'badge' => 'Kegiatan',
                'date' => '2025-01-18',
                'title' => 'Layanan Administrasi',
                'description' => 'Pelayanan KTP, KK, dan surat keterangan dibuka tiap Senin.',
                'detail' => 'Pelayanan administrasi desa melayani kebutuhan surat keterangan, pengantar KTP, KK, domisili, dan dokumen pendukung lainnya. Warga disarankan membawa dokumen pendukung agar proses pelayanan lebih cepat.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('news_items');
    }
};

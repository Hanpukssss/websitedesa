<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('agendas')) {
            return;
        }

        Schema::create('agendas', function (Blueprint $table) {
            $table->id();
            $table->string('date');
            $table->string('badge')->default('Info');
            $table->string('badge_class')->default('agenda-info-badge');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('info')->nullable();
            $table->timestamps();
        });

        DB::table('agendas')->insert([
            [
                'date' => 'Minggu, 12 Jan',
                'badge' => 'Akan datang',
                'badge_class' => 'agenda-upcoming',
                'title' => 'Kerja Bakti Bersih Desa',
                'description' => 'Fokus area: sepanjang Jl. Semeru dan balai desa.',
                'info' => 'Waktu: 07.00 WIB | Titik kumpul: Balai Desa',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'date' => 'Rabu, 15 Jan',
                'badge' => 'Info',
                'badge_class' => 'agenda-info-badge',
                'title' => 'Posyandu Mawar',
                'description' => 'Layanan imunisasi balita, cek kesehatan ibu, dan konsultasi gizi.',
                'info' => 'Waktu: 08.00-11.00 WIB | Lokasi: Posyandu Dusun Pesing',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'date' => 'Sabtu, 18 Jan',
                'badge' => 'Pengumuman',
                'badge_class' => 'agenda-announcement',
                'title' => 'Musyawarah Desa',
                'description' => 'Paparan rencana pembangunan dan penetapan prioritas 2025.',
                'info' => 'Waktu: 19.00 WIB | Lokasi: Balai Desa Pesing',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('agendas');
    }
};

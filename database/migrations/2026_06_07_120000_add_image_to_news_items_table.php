<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('news_items') || Schema::hasColumn('news_items', 'image')) {
            return;
        }

        Schema::table('news_items', function (Blueprint $table) {
            $table->string('image')->nullable()->after('title');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('news_items') || ! Schema::hasColumn('news_items', 'image')) {
            return;
        }

        Schema::table('news_items', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};

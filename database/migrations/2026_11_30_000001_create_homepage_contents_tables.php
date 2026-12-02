<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Video Edukasi
        Schema::create('educational_videos', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('youtube_url');
            $table->boolean('is_featured')->default(false); // Video utama di kiri
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // 2. Tabel Poster / Infografis SKM (Kolom Tengah Pengaduan)
        Schema::create('skm_infographics', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('image');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // 3. Tabel Pengaturan Key-Value (Kontak, Sosmed, Link Form, Quick Access, Logo, Peta)
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('educational_videos');
        Schema::dropIfExists('skm_infographics');
        Schema::dropIfExists('site_settings');
    }
};
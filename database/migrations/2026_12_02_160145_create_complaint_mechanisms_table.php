<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaint_mechanisms', function (Blueprint $table) {
            $table->id();
            $table->string('title')->default('Mekanisme Pengaduan');
            $table->string('subtitle')->nullable();
            $table->string('lead_text')->nullable();
            $table->text('points')->nullable();
            $table->string('pdf_file')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaint_mechanisms');
    }
};
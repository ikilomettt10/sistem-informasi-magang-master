<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_perusahaan')->constrained('perusahaans')->cascadeOnDelete();
            $table->foreignId('id_dosen')->constrained('dosens')->cascadeOnDelete();
            $table->foreignId('id_kelompok_magang')->nullable()->constrained('kelompok_magangs')->cascadeOnDelete();
            $table->date('tanggal_penugasan');
            $table->date('tanggal_visitasi')->nullable();
            $table->enum('status_visitasi', ['ditugaskan', 'selesai'])->default('ditugaskan');
            $table->timestamp('published_at')->nullable();
            $table->longText('dokumentasi_visitasi')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique('id_kelompok_magang', 'unique_kelompok_visitasi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitasis');
    }
};

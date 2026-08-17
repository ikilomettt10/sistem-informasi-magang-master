<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('undangan_kelompok_magangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_kelompok_magang')->constrained('kelompok_magangs')->cascadeOnDelete();
            $table->foreignId('id_mahasiswa')->constrained('mahasiswas')->cascadeOnDelete();
            $table->foreignId('id_mahasiswa_pengirim')->constrained('mahasiswas')->cascadeOnDelete();
            $table->enum('status', ['menunggu', 'diterima', 'ditolak', 'dibatalkan'])->default('menunggu');
            $table->text('alasan_penolakan')->nullable();
            $table->timestamps();

            $table->unique(['id_kelompok_magang', 'id_mahasiswa', 'status'], 'undangan_kelompok_mhs_status_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('undangan_kelompok_magangs');
    }
};

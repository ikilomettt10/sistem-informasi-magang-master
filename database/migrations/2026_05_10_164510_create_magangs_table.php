<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('magangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_mahasiswa')->constrained('mahasiswas')->cascadeOnDelete();
            $table->foreignId('id_periode_magang')->constrained('periode_magangs')->cascadeOnDelete();

            $table->text('judul_laporan_magang')->nullable();
            $table->enum('status_pemberkasan_awal', ['belum', 'menunggu', 'revisi', 'disetujui'])->default('belum');
            $table->enum('status_pemberkasan_akhir', ['belum', 'menunggu', 'revisi', 'disetujui'])->default('belum');
            $table->timestamp('diajukan_pemberkasan_akhir_at')->nullable();
            $table->date('tanggal_selesai_magang')->nullable();
            $table->boolean('is_completed')->default(0);

            $table->timestamps();

            $table->unique(['id_mahasiswa', 'id_periode_magang'], 'magangs_mahasiswa_periode_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('magangs');
    }
};

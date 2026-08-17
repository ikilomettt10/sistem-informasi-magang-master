<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ujian_magangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_magang')->constrained('magangs')->cascadeOnDelete();
            $table->date('tanggal_pengajuan');
            $table->string('dokumen_laporan')->nullable();
            $table->dateTime('tanggal_ujian')->nullable();
            $table->string('tempat_ujian')->nullable();
            $table->text('catatan_dosen')->nullable();
            $table->enum('status', ['diajukan', 'dijadwalkan', 'revisi', 'selesai', 'dibatalkan'])->default('diajukan');
            $table->enum('hasil_ujian', ['lulus', 'tidak_lulus'])->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('approved_by_koordinator_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ujian_magangs');
    }
};

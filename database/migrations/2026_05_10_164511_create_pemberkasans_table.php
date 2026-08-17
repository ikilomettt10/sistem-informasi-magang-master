<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemberkasans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_magang')->constrained('magangs')->cascadeOnDelete();
            $table->foreignId('id_jenis_dokumen')->constrained('jenis_dokumens')->cascadeOnDelete();
            $table->text('nama_file');
            $table->text('link_url')->nullable();
            $table->enum('status_verifikasi', ['belum', 'diverifikasi', 'revisi'])->default('belum');
            $table->enum('status_verifikasi_admin', ['belum', 'diverifikasi', 'revisi'])->default('belum');
            $table->text('catatan_admin')->nullable();
            $table->enum('status_verifikasi_koordinator', ['belum', 'diverifikasi', 'revisi'])->default('belum');
            $table->text('catatan_koordinator')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['id_magang', 'id_jenis_dokumen'], 'pemberkasans_magang_jenis_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemberkasans');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_izin_prodis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_kelompok_magang')->constrained('kelompok_magangs')->cascadeOnDelete();
            $table->foreignId('id_program_studi')->nullable()->constrained('program_studis')->nullOnDelete();
            $table->foreignId('id_jurusan')->nullable()->constrained('jurusans')->nullOnDelete();
            $table->string('nomor_surat');
            $table->date('tanggal_surat');
            $table->string('perihal')->default('Pengantar Ijin Magang');
            $table->string('tujuan')->default('Kabag AKPSI Politeknik Negeri Banyuwangi');
            $table->string('status')->default('dibuat');
            $table->foreignId('id_admin_prodi')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_file')->nullable();
            $table->timestamp('diterbitkan_pada')->nullable();
            $table->timestamps();

            $table->unique('id_kelompok_magang', 'surat_izin_prodis_kelompok_unique');
            $table->unique(['id_jurusan', 'nomor_surat']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_izin_prodis');
    }
};

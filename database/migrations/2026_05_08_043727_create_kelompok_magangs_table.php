<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kelompok_magangs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelompok');
            $table->unsignedSmallInteger('nomor_kelompok')->nullable();
            $table->date('mulai_magang')->nullable();
            $table->date('akhir_magang')->nullable();
            $table->enum('status', ['pengajuan', 'berjalan', 'selesai', 'ditolak']);
            $table->enum('status_pendaftaran_magang', [
                'belum_pengajuan',
                'menunggu_persetujuan',
                'disetujui',
                'ditolak',
            ])->default('belum_pengajuan');
            $table->enum('status_pemberkasan_pendaftaran', [
                'belum',
                'menunggu_verifikasi',
                'disetujui',
                'revisi',
            ])->default('belum');
            $table->enum('status_pemberkasan_tahap_2', [
                'belum',
                'menunggu_verifikasi',
                'disetujui',
                'revisi',
            ])->default('belum');
            $table->text('catatan')->nullable();
            $table->timestamp('slot_locked_until')->nullable();

            $table->foreignId('id_periode_magang')->constrained('periode_magangs')->cascadeOnDelete();
            $table->foreignId('id_perusahaan')->constrained('perusahaans')->restrictOnDelete();
            $table->foreignId('id_dosen')->nullable()->constrained('dosens')->nullOnDelete();
            // FK ke mahasiswas ditambahkan setelah tabel mahasiswas dibuat (dependensi sirkuler).
            $table->unsignedBigInteger('id_mahasiswa_ketua')->nullable();
            $table->timestamp('plotting_dipublikasikan_pada')->nullable();
            $table->foreignId('id_pembimbing_lapang')->nullable()->constrained('pembimbing_lapangs')->nullOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelompok_magangs');
    }
};

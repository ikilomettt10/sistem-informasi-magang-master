<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengunduran_anggota_kelompoks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_kelompok_magang')->constrained('kelompok_magangs')->restrictOnDelete();
            $table->foreignId('id_mahasiswa')->constrained('mahasiswas')->restrictOnDelete();
            $table->string('sumber', 32)->default('sukarela');
            $table->enum('status', ['diajukan', 'disetujui', 'ditolak'])->default('diajukan');
            $table->text('alasan');
            $table->string('bukti_file');
            $table->text('catatan_verifikator')->nullable();
            $table->foreignId('id_diproses_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('id_ketua_baru')->nullable()->constrained('mahasiswas')->nullOnDelete();
            $table->string('snapshot_nama_kelompok')->nullable();
            $table->string('snapshot_nama_perusahaan')->nullable();
            $table->timestamp('diajukan_pada')->nullable();
            $table->timestamp('diproses_pada')->nullable();
            $table->timestamp('notifikasi_dibaca_pada')->nullable();
            $table->timestamps();

            $table->index(['status', 'id_mahasiswa']);
            $table->index(['sumber', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengunduran_anggota_kelompoks');
    }
};

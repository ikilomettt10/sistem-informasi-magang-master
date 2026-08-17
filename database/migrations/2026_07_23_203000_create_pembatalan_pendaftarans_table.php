<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembatalan_pendaftarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_kelompok_magang')->constrained('kelompok_magangs')->cascadeOnDelete();
            $table->foreignId('id_mahasiswa_pengaju')->constrained('mahasiswas')->restrictOnDelete();
            $table->enum('status', ['diajukan', 'disetujui', 'ditolak'])->default('diajukan');
            $table->text('alasan');
            $table->string('bukti_file');
            $table->text('catatan_verifikator')->nullable();
            $table->foreignId('id_verifikator')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diajukan_pada')->nullable();
            $table->timestamp('diproses_pada')->nullable();
            $table->timestamps();

            $table->index(['status', 'id_kelompok_magang']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembatalan_pendaftarans');
    }
};

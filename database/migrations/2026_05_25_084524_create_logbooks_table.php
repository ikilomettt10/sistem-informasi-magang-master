<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logbooks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_mahasiswa')->constrained('mahasiswas')->cascadeOnDelete();
            $table->date('tanggal');
            $table->text('kegiatan');
            $table->string('dokumentasi_kegiatan', 255)->nullable();
            $table->enum('status_validasi', ['menunggu', 'disetujui'])->default('menunggu');
            $table->timestamp('publish_logbook')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logbooks');
    }
};

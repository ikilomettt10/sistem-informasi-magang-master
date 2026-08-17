<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('revisi_ujians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_ujian_magang')->constrained('ujian_magangs')->cascadeOnDelete();
            $table->unsignedSmallInteger('nomor_urut')->default(1);
            $table->string('halaman', 50);
            $table->text('catatan_revisi');
            $table->enum('status', ['menunggu', 'disetujui'])->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('revisi_ujians');
    }
};

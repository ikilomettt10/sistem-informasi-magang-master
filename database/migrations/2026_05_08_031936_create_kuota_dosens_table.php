<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kuota_dosens', function (Blueprint $table) {
            $table->id();
            $table->integer('jumlah_kuota');
            $table->foreignId('id_dosen')->constrained('dosens')->restrictOnDelete();
            $table->foreignId('id_periode_magang')->constrained('periode_magangs')->restrictOnDelete();
            $table->unique(['id_dosen', 'id_periode_magang'], 'kuota_dosen_unique');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kuota_dosens');
    }
};

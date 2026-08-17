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
        Schema::create('perusahaan_prodis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_perusahaan')->constrained('perusahaans')->onDelete('cascade');
            $table->foreignId('id_program_studi')->constrained('program_studis')->onDelete('cascade');
            $table->unsignedInteger('kuota_kelompok')->default(0);
            $table->unsignedInteger('sisa_kuota_kelompok')->default(0);
            $table->unique(['id_perusahaan', 'id_program_studi'], 'perusahaan_prodi_unique');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perusahaan_prodis');
    }
};

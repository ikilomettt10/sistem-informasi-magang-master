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
        Schema::create('penilaian_dosen_pembimbings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_magang')->constrained('magangs')->onDelete('cascade');
            $table->foreignId('id_kriteria')->constrained('kriteria_penilaians')->onDelete('cascade');
            $table->foreignId('id_dosen')->constrained('dosens')->onDelete('cascade');
            $table->integer('nilai');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaian_dosen_pembimbings');
    }
};

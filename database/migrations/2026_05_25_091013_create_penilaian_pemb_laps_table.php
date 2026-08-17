<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaian_pemb_laps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_magang')->constrained('magangs')->onDelete('cascade');
            $table->foreignId('id_kriteria')->constrained('kriteria_penilaians')->onDelete('cascade');
            $table->foreignId('id_pembimbing_lapang')->constrained('pembimbing_lapangs')->onDelete('cascade');
            $table->integer('nilai');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian_pemb_laps');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('persyaratan_magangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_mahasiswa')->constrained('mahasiswas')->cascadeOnDelete();
            $table->string('kode');
            $table->timestamps();

            $table->unique(['id_mahasiswa', 'kode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('persyaratan_magangs');
    }
};

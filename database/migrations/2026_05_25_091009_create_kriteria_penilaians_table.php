<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kriteria_penilaians', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kriteria');
            $table->enum('kategori', ['pembimbing_lapang', 'bimbingan', 'ujian']);
            $table->foreignId('id_periode_magang')
                ->nullable()
                ->constrained('periode_magangs')
                ->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kriteria_penilaians');
    }
};

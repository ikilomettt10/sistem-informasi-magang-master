<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periode_magangs', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->enum('semester', ['Ganjil', 'Genap'])->default('Ganjil');
            $table->string('tahun_akademik', 9);
            $table->date('mulai_daftar');
            $table->date('akhir_daftar');
            $table->date('mulai_magang');
            $table->date('akhir_magang');
            $table->date('mulai_pemberkasan');
            $table->date('akhir_pemberkasan');
            $table->boolean('is_active')->default(false);
            $table->foreignId('id_jurusan')->constrained('jurusans')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['semester', 'tahun_akademik', 'id_jurusan'], 'periode_magangs_semester_tahun_jurusan_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periode_magangs');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembimbingans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_mahasiswa')->constrained('mahasiswas')->cascadeOnDelete();
            $table->date('tanggal');
            $table->text('catatan_mahasiswa');
            $table->text('catatan_dosen')->nullable();
            $table->string('dokumentasi', 255)->nullable();
            $table->enum('status_validasi', ['menunggu', 'disetujui'])->default('menunggu');
            $table->timestamp('publish_pembimbingan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembimbingans');
    }
};

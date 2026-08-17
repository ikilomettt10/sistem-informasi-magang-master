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
        Schema::create('dosens', function (Blueprint $table) {
            $table->id();
            $table->string('nip')->unique();
            $table->string('jenis_nomor', 10)->default('nip');
            $table->string('nidn')->nullable();
            $table->string('nama_dosen');
            $table->enum('jenis_kelamin', ['L', 'P']); // L = Laki-laki, P = Perempuan
            $table->string('email')->unique();
            $table->string('telp');
            $table->text('alamat');
            $table->string('bidang_keahlian');
            $table->foreignId('id_jurusan')->constrained('jurusans')->onDelete('cascade');
            $table->foreignId('id_program_studi')->nullable()->constrained('program_studis')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dosens');
    }
};

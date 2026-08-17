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
        Schema::create('program_studis', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->string('display');
            $table->string('nama_koorprodi')->nullable();
            $table->string('identitas_koorprodi')->nullable();
            $table->string('jenis_identitas_koorprodi', 20)->nullable();

            // Foreign key
            $table->foreignId('jurusan_id')
                ->constrained('jurusans')
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_studis');
    }
};

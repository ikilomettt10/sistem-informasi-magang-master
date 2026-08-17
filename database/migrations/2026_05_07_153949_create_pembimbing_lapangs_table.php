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
        Schema::create('pembimbing_lapangs', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 50)->unique();
            $table->string('nama_pl', 255);
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('email', 191)->unique();
            $table->string('telp', 20);
            $table->text('alamat');
            $table->foreignId('id_perusahaan')->constrained('perusahaans')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembimbing_lapangs');
    }
};

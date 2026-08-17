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
        Schema::create('jenis_dokumens', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->enum('jenis', ['pendaftaran', 'ujian', 'pemberkasan']);
            $table->string('tahap', 20)->default('tahap_1');
            $table->enum('tipe_dokumen', ['pdf', 'doc', 'image', 'link']);
            $table->unsignedInteger('max_ukuran');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_dokumens');
    }
};

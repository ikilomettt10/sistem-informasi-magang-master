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
        Schema::create('bobot_penilaians', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_penilaian'); // Magang, Bimbingan, Ujian
            $table->integer('persentase'); // 40, 35, 25
            $table->foreignId('id_periode_magang')
                ->nullable()
                ->constrained('periode_magangs')
                ->onDelete('cascade');
            $table->timestamps();

            $table->unique(
                ['jenis_penilaian', 'id_periode_magang'],
                'bobot_penilaians_jenis_periode_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bobot_penilaians');
    }
};

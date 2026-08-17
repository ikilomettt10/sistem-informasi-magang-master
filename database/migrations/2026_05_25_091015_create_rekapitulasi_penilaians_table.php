<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekapitulasi_penilaians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_magang')->unique()->constrained('magangs')->onDelete('cascade');
            $table->decimal('rata_rata_pemb_lap', 5, 2)->default(0);
            $table->decimal('rata_rata_dospem', 5, 2)->default(0);
            $table->decimal('rata_rata_ujian', 5, 2)->default(0);
            $table->decimal('total_keseluruhan_nilai', 5, 2)->default(0);
            $table->timestamp('approved_by_dospem')->nullable();
            $table->timestamp('approved_by_koormagang')->nullable();
            $table->timestamp('approved_by_koorprodi')->nullable();
            $table->string('document_token', 36)->nullable()->unique();
            $table->timestamp('token_generated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekapitulasi_penilaians');
    }
};

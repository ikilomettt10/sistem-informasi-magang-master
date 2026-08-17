<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->id();
            $table->string('kelas')->nullable();
            $table->string('nim')->unique();
            $table->string('nama_mhs');
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->string('email')->nullable()->unique();
            $table->string('telp')->nullable();
            $table->enum('semester', [
                'Semester 5',
                'Semester 6',
                'Semester 7',
                'Semester 8',
                'Semester 9',
                'Semester 10',
                'Semester 11',
                'Semester 12',
                'Semester 13',
                'Semester 14',
            ])->nullable();
            $table->string('tahun_akademik', 9);
            $table->text('alamat')->nullable();
            $table->string('dosen_wali')->nullable();
            $table->string('telp_dosen_wali', 20)->nullable();
            $table->foreignId('id_program_studi')->nullable()->constrained('program_studis')->nullOnDelete();
            $table->foreignId('id_kelompok_magang')->nullable()->constrained('kelompok_magangs')->nullOnDelete();
            $table->timestamps();
        });

        Schema::table('kelompok_magangs', function (Blueprint $table) {
            $table->foreign('id_mahasiswa_ketua')
                ->references('id')
                ->on('mahasiswas')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('kelompok_magangs', function (Blueprint $table) {
            $table->dropForeign(['id_mahasiswa_ketua']);
        });

        Schema::dropIfExists('mahasiswas');
    }
};

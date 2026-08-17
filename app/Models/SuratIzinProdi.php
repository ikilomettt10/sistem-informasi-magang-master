<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratIzinProdi extends Model
{
    public const STATUS_DIBUAT = 'dibuat';

    protected $fillable = [
        'id_kelompok_magang',
        'id_program_studi',
        'id_jurusan',
        'nomor_surat',
        'tanggal_surat',
        'perihal',
        'tujuan',
        'status',
        'id_admin_prodi',
        'nama_file',
        'diterbitkan_pada',
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
        'diterbitkan_pada' => 'datetime',
    ];

    public function kelompokMagang()
    {
        return $this->belongsTo(KelompokMagang::class, 'id_kelompok_magang');
    }

    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class, 'id_program_studi');
    }

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'id_jurusan');
    }

    public function adminProdi()
    {
        return $this->belongsTo(User::class, 'id_admin_prodi');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramStudi extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'display',
        'jurusan_id',
        'nama_koorprodi',
        'identitas_koorprodi',
        'jenis_identitas_koorprodi',
    ];

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function perusahaans()
    {
        return $this->belongsToMany(Perusahaan::class, 'perusahaan_prodis', 'id_program_studi', 'id_perusahaan');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'nama_kajur',
        'identitas_kajur',
        'jenis_identitas_kajur',
    ];

    public function programStudi()
    {
        return $this->hasMany(ProgramStudi::class);
    }
}

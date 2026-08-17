<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersyaratanMagang extends Model
{
    protected $fillable = [
        'id_mahasiswa',
        'kode',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa');
    }
}

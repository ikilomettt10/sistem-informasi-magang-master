<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KartuKendali extends Model
{
    protected $guarded = [];
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa');
    }
}

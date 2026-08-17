<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerusahaanGaleri extends Model
{
    protected $guarded = [];

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class, 'id_perusahaan');
    }
}

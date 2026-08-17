<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerusahaanProdi extends Model
{
    protected $guarded = [];

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class, 'id_perusahaan');
    }

    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class, 'id_program_studi');
    }
}

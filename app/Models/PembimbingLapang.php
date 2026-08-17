<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembimbingLapang extends Model
{
    protected $fillable = [
        'id_perusahaan',
        'nik',
        'nama_pl',
        'jenis_kelamin',
        'email',
        'telp',
        'alamat',
    ];

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class, 'id_perusahaan');
    }

    public function user()
    {
        return $this->morphOne(User::class, 'userable');
    }
}

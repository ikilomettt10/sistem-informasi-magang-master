<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    public const JENIS_NOMOR_NIP = 'nip';

    public const JENIS_NOMOR_NIPPPK = 'nipppk';

    public const JENIS_NOMOR_NIK = 'nik';

    public const JENIS_NOMOR_OPTIONS = [
        self::JENIS_NOMOR_NIP,
        self::JENIS_NOMOR_NIPPPK,
        self::JENIS_NOMOR_NIK,
    ];

    protected $fillable = [
        'nip',
        'jenis_nomor',
        'nidn',
        'nama_dosen',
        'jenis_kelamin',
        'email',
        'telp',
        'alamat',
        'bidang_keahlian',
        'id_jurusan',
        'id_program_studi',
    ];

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'id_jurusan');
    }

    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class, 'id_program_studi');
    }

    public function kuotaDosens()
    {
        return $this->hasMany(KuotaDosen::class, 'id_dosen');
    }

    public function user()
    {
        return $this->morphOne(User::class, 'userable');
    }

    public function visitasis()
    {
        return $this->hasMany(Visitasi::class, 'id_dosen');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembatalanPendaftaran extends Model
{
    public const STATUS_DIAJUKAN = 'diajukan';

    public const STATUS_DISETUJUI = 'disetujui';

    public const STATUS_DITOLAK = 'ditolak';

    protected $table = 'pembatalan_pendaftarans';

    protected $fillable = [
        'id_kelompok_magang',
        'id_mahasiswa_pengaju',
        'status',
        'alasan',
        'bukti_file',
        'catatan_verifikator',
        'id_verifikator',
        'diajukan_pada',
        'diproses_pada',
    ];

    protected $casts = [
        'diajukan_pada' => 'datetime',
        'diproses_pada' => 'datetime',
    ];

    public function kelompokMagang()
    {
        return $this->belongsTo(KelompokMagang::class, 'id_kelompok_magang');
    }

    public function mahasiswaPengaju()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa_pengaju');
    }

    public function verifikator()
    {
        return $this->belongsTo(User::class, 'id_verifikator');
    }
}

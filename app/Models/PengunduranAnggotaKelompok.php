<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengunduranAnggotaKelompok extends Model
{
    public const STATUS_DIAJUKAN = 'diajukan';

    public const STATUS_DISETUJUI = 'disetujui';

    public const STATUS_DITOLAK = 'ditolak';

    protected $table = 'pengunduran_anggota_kelompoks';

    protected $fillable = [
        'id_kelompok_magang',
        'id_mahasiswa',
        'status',
        'alasan',
        'bukti_file',
        'catatan_verifikator',
        'id_diproses_oleh',
        'id_ketua_baru',
        'snapshot_nama_kelompok',
        'snapshot_nama_perusahaan',
        'diajukan_pada',
        'diproses_pada',
        'notifikasi_dibaca_pada',
    ];

    protected $casts = [
        'diajukan_pada' => 'datetime',
        'diproses_pada' => 'datetime',
        'notifikasi_dibaca_pada' => 'datetime',
    ];

    public function kelompokMagang()
    {
        return $this->belongsTo(KelompokMagang::class, 'id_kelompok_magang');
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa');
    }

    public function diprosesOleh()
    {
        return $this->belongsTo(User::class, 'id_diproses_oleh');
    }

    public function ketuaBaru()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_ketua_baru');
    }

    public function isUnreadNotification(): bool
    {
        return $this->status === self::STATUS_DISETUJUI
            && $this->notifikasi_dibaca_pada === null;
    }

    public function isSlotTerkunci(): bool
    {
        return $this->status === self::STATUS_DISETUJUI;
    }

    public function judulNotifikasi(): string
    {
        return 'Pengajuan mundur dari kelompok telah disetujui';
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemberkasan extends Model
{
    protected $table = 'pemberkasans';

    protected $fillable = [
        'id_magang',
        'id_jenis_dokumen',
        'nama_file',
        'link_url',
        'status_verifikasi',
        'catatan',
        'status_verifikasi_admin',
        'catatan_admin',
        'status_verifikasi_koordinator',
        'catatan_koordinator',
    ];

    public const VERIFIKASI_BELUM = 'belum';

    public const VERIFIKASI_DIVERIFIKASI = 'diverifikasi';

    public const VERIFIKASI_REVISI = 'revisi';

    public function magang()
    {
        return $this->belongsTo(Magang::class, 'id_magang');
    }

    public function jenisDokumen()
    {
        return $this->belongsTo(JenisDokumen::class, 'id_jenis_dokumen');
    }

    public function getFileUrlAttribute(): ?string
    {
        if ($this->link_url) {
            return $this->link_url;
        }

        if (! $this->nama_file || $this->nama_file === 'link') {
            return null;
        }

        return asset('storage/files/pemberkasan/'.$this->nama_file);
    }

    public function hasContent(): bool
    {
        if (filled($this->link_url)) {
            return true;
        }

        return filled($this->nama_file) && $this->nama_file !== 'link';
    }

    public function isRevisiAkhir(): bool
    {
        return $this->status_verifikasi_admin === self::VERIFIKASI_REVISI
            || $this->status_verifikasi_koordinator === self::VERIFIKASI_REVISI;
    }

    public function isLockedAkhir(bool $sudahDiajukan = false): bool
    {
        if (! $this->hasContent()) {
            return false;
        }

        if ($this->isRevisiAkhir()) {
            return false;
        }

        return $sudahDiajukan;
    }
}

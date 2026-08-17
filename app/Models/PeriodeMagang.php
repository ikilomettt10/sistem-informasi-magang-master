<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class PeriodeMagang extends Model
{
    protected $table = 'periode_magangs';

    protected $fillable = [
        'nama',
        'semester',
        'tahun_akademik',
        'mulai_daftar',
        'akhir_daftar',
        'mulai_magang',
        'akhir_magang',
        'mulai_pemberkasan',
        'akhir_pemberkasan',
        'is_active',
        'id_jurusan',
    ];

    protected $casts = [
        'mulai_daftar' => 'date',
        'akhir_daftar' => 'date',
        'mulai_magang' => 'date',
        'akhir_magang' => 'date',
        'mulai_pemberkasan' => 'date',
        'akhir_pemberkasan' => 'date',
        'is_active' => 'boolean',
    ];

    protected $appends = ['label'];

    public function getLabelAttribute(): string
    {
        if ($this->semester && $this->tahun_akademik) {
            return trim($this->semester.' '.$this->tahun_akademik);
        }

        return (string) ($this->nama ?? '-');
    }

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'id_jurusan');
    }

    public function kuotaDosens()
    {
        return $this->hasMany(KuotaDosen::class, 'id_periode_magang');
    }

    public function kelompokMagangs()
    {
        return $this->hasMany(KelompokMagang::class, 'id_periode_magang');
    }

    public function magangs()
    {
        return $this->hasMany(Magang::class, 'id_periode_magang');
    }

    public function isWindowPemberkasanAktif(?Carbon $today = null): bool
    {
        if (! $this->mulai_pemberkasan || ! $this->akhir_pemberkasan) {
            return false;
        }

        $today = ($today ?? now())->copy()->startOfDay();

        return $today->greaterThanOrEqualTo($this->mulai_pemberkasan->copy()->startOfDay())
            && $today->lessThanOrEqualTo($this->akhir_pemberkasan->copy()->startOfDay());
    }
}

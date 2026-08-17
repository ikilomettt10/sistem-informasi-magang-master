<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visitasi extends Model
{
    protected $fillable = [
        'id_kelompok_magang',
        'id_perusahaan',
        'id_dosen',
        'tanggal_penugasan',
        'tanggal_visitasi',
        'dokumentasi_visitasi',
        'catatan',
        'status_visitasi',
        'published_at',
    ];

    protected $casts = [
        'tanggal_penugasan' => 'date',
        'tanggal_visitasi'  => 'date',
        'published_at'      => 'datetime',
    ];

    public function kelompokMagang()
    {
        return $this->belongsTo(KelompokMagang::class, 'id_kelompok_magang');
    }

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class, 'id_perusahaan');
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'id_dosen');
    }

    public function getDokumentasiUrlsAttribute(): array
    {
        if (! $this->dokumentasi_visitasi) {
            return [];
        }

        $paths = json_decode($this->dokumentasi_visitasi, true);
        if (! is_array($paths)) {
            return [];
        }

        return collect($paths)
            ->filter()
            ->map(function ($path) {
                $path = ltrim(str_replace('\\', '/', (string) $path), '/');
                if ($path === '') {
                    return null;
                }

                // File lama tersimpan di storage/app/public (disk Laravel) — pindahkan ke public/storage
                // agar URL /storage/... konsisten dengan modul lain (tanpa symlink).
                $publicFile = public_path('storage/'.$path);
                $legacyFile = storage_path('app/public/'.$path);
                if (! is_file($publicFile) && is_file($legacyFile)) {
                    $dir = dirname($publicFile);
                    if (! is_dir($dir)) {
                        mkdir($dir, 0755, true);
                    }
                    @copy($legacyFile, $publicFile);
                }

                return asset('storage/'.$path);
            })
            ->filter()
            ->values()
            ->all();
    }
}

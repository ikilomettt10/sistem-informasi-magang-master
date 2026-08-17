<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Magang extends Model
{
    protected $table = 'magangs';

    protected $fillable = [
        'id_mahasiswa',
        'id_periode_magang',
        'judul_laporan_magang',
        'status_pemberkasan_awal',
        'status_pemberkasan_akhir',
        'diajukan_pemberkasan_akhir_at',
        'tanggal_selesai_magang',
        'is_completed',
    ];

    protected $casts = [
        'diajukan_pemberkasan_akhir_at' => 'datetime',
        'tanggal_selesai_magang' => 'date',
        'is_completed' => 'boolean',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa');
    }

    public function periodeMagang()
    {
        return $this->belongsTo(PeriodeMagang::class, 'id_periode_magang');
    }

    public function pemberkasans()
    {
        return $this->hasMany(Pemberkasan::class, 'id_magang');
    }

    public function ujianMagangs()
    {
        return $this->hasMany(UjianMagang::class, 'id_magang');
    }

    public function penilaianPembLaps()
    {
        return $this->hasMany(PenilaianPembLap::class, 'id_magang');
    }

    public function penilaianDosenPembimbings()
    {
        return $this->hasMany(PenilaianDosenPembimbing::class, 'id_magang');
    }

    public function penilaianUjians()
    {
        return $this->hasMany(PenilaianUjian::class, 'id_magang');
    }

    public function rekapitulasiPenilaian()
    {
        return $this->hasOne(RekapitulasiPenilaian::class, 'id_magang');
    }

    public function isPemberkasanAkhirDiajukan(): bool
    {
        return filled($this->diajukan_pemberkasan_akhir_at);
    }

    public function isPemberkasanAkhirAccAdmin(): bool
    {
        $requiredIds = JenisDokumen::requiredAkhirIds();
        if ($requiredIds->isEmpty()) {
            return false;
        }

        $this->loadMissing('pemberkasans');

        $verified = $this->pemberkasans
            ->whereIn('id_jenis_dokumen', $requiredIds)
            ->where('status_verifikasi_admin', Pemberkasan::VERIFIKASI_DIVERIFIKASI)
            ->count();

        return $verified >= $requiredIds->count();
    }

    public function isPemberkasanAkhirAccKoordinator(): bool
    {
        $requiredIds = JenisDokumen::requiredAkhirIds();
        if ($requiredIds->isEmpty()) {
            return false;
        }

        $this->loadMissing('pemberkasans');

        $verified = $this->pemberkasans
            ->whereIn('id_jenis_dokumen', $requiredIds)
            ->where('status_verifikasi_koordinator', Pemberkasan::VERIFIKASI_DIVERIFIKASI)
            ->count();

        return $verified >= $requiredIds->count();
    }

    public function isPemberkasanAkhirTerverifikasi(): bool
    {
        return $this->isPemberkasanAkhirAccAdmin() || $this->isPemberkasanAkhirAccKoordinator();
    }

    public function isSelesaiMagang(): bool
    {
        $pemberkasanOk = $this->status_pemberkasan_akhir === 'disetujui'
            || $this->isPemberkasanAkhirAccKoordinator();

        if (! $pemberkasanOk) {
            return false;
        }

        $this->loadMissing('mahasiswa.kelompokMagang');
        $kelompok = $this->mahasiswa?->kelompokMagang;

        return $kelompok && $kelompok->sudahMelewatiMasaMagang();
    }

    public function syncStatusPemberkasanAkhir(): void
    {
        $requiredIds = JenisDokumen::requiredAkhirIds();
        if ($requiredIds->isEmpty()) {
            return;
        }

        $this->loadMissing('pemberkasans');
        $docs = $this->pemberkasans->whereIn('id_jenis_dokumen', $requiredIds);

        if ($docs->where('status_verifikasi_koordinator', Pemberkasan::VERIFIKASI_REVISI)->isNotEmpty()
            || $docs->where('status_verifikasi_admin', Pemberkasan::VERIFIKASI_REVISI)->isNotEmpty()) {
            $this->update(['status_pemberkasan_akhir' => 'revisi']);

            return;
        }

        $koordinatorOk = $docs
            ->where('status_verifikasi_koordinator', Pemberkasan::VERIFIKASI_DIVERIFIKASI)
            ->count();

        if ($koordinatorOk >= $requiredIds->count()) {
            $this->loadMissing('mahasiswa.kelompokMagang');
            $kelompok = $this->mahasiswa?->kelompokMagang;
            $sudahLewatMasaMagang = $kelompok?->sudahMelewatiMasaMagang() ?? false;

            $this->update([
                'status_pemberkasan_akhir' => 'disetujui',
                'is_completed' => $sudahLewatMasaMagang,
                'tanggal_selesai_magang' => $sudahLewatMasaMagang
                    ? ($this->tanggal_selesai_magang ?? Carbon::today())
                    : $this->tanggal_selesai_magang,
            ]);

            return;
        }

        if ($this->isPemberkasanAkhirDiajukan()) {
            $this->update(['status_pemberkasan_akhir' => 'menunggu']);

            return;
        }

        $this->update(['status_pemberkasan_akhir' => 'belum']);
    }
}

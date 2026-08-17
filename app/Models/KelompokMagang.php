<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class KelompokMagang extends Model
{
    public const STATUS_BELUM_PENGAJUAN = 'belum_pengajuan';

    public const STATUS_MENUNGGU_PERSETUJUAN = 'menunggu_persetujuan';

    public const STATUS_DISETUJUI = 'disetujui';

    public const STATUS_DITOLAK = 'ditolak';

    public const PEMBERKASAN_BELUM = 'belum';

    public const PEMBERKASAN_MENUNGGU_VERIFIKASI = 'menunggu_verifikasi';

    public const PEMBERKASAN_DISETUJUI = 'disetujui';

    public const PEMBERKASAN_REVISI = 'revisi';

    public const PEMBERKASAN_TAHAP_2_BELUM = 'belum';

    public const PEMBERKASAN_TAHAP_2_MENUNGGU_VERIFIKASI = 'menunggu_verifikasi';

    public const PEMBERKASAN_TAHAP_2_DISETUJUI = 'disetujui';

    public const PEMBERKASAN_TAHAP_2_REVISI = 'revisi';

    protected $table = 'kelompok_magangs';

    protected $fillable = [
        'nama_kelompok',
        'nomor_kelompok',
        'mulai_magang',
        'akhir_magang',
        'status',
        'status_pendaftaran_magang',
        'status_pemberkasan_pendaftaran',
        'status_pemberkasan_tahap_2',
        'catatan',
        'slot_locked_until',
        'id_periode_magang',
        'id_perusahaan',
        'id_dosen',
        'plotting_dipublikasikan_pada',
        'id_mahasiswa_ketua',
        'id_pembimbing_lapang',
    ];

    protected $casts = [
        'mulai_magang' => 'date',
        'akhir_magang' => 'date',
        'slot_locked_until' => 'datetime',
        'plotting_dipublikasikan_pada' => 'datetime',
    ];

    /**
     * Filter status pemberkasan tahap 2.
     *
     * @param  Builder<static>  $query
     * @param  string|null  $status
     * @return Builder<static>
     *
     * @see docs/NAMING.md
     */
    public function scopeWhereStatusPemberkasanTahap2(Builder $query, ?string $status): Builder
    {
        return $query->where('status_pemberkasan_tahap_2', $status);
    }

    public function periodeMagang()
    {
        return $this->belongsTo(PeriodeMagang::class, 'id_periode_magang');
    }

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class, 'id_perusahaan');
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'id_dosen');
    }

    public function isPlottingDipublikasikan(): bool
    {
        return $this->id_dosen !== null && $this->plotting_dipublikasikan_pada !== null;
    }

    public function mahasiswaKetua()
    {
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa_ketua');
    }

    public function pembimbingLapang()
    {
        return $this->belongsTo(PembimbingLapang::class, 'id_pembimbing_lapang');
    }

    public function mahasiswas()
    {
        return $this->hasMany(Mahasiswa::class, 'id_kelompok_magang');
    }

    public function undanganKelompokMagangs()
    {
        return $this->hasMany(UndanganKelompokMagang::class, 'id_kelompok_magang');
    }

    public function undanganMenunggu()
    {
        return $this->hasMany(UndanganKelompokMagang::class, 'id_kelompok_magang')
            ->where('status', 'menunggu');
    }

    public function suratIzinProdi()
    {
        return $this->hasOne(SuratIzinProdi::class, 'id_kelompok_magang');
    }

    public function pembatalanPendaftarans()
    {
        return $this->hasMany(PembatalanPendaftaran::class, 'id_kelompok_magang');
    }

    public function pembatalanPendaftaranAktif()
    {
        return $this->hasOne(PembatalanPendaftaran::class, 'id_kelompok_magang')
            ->where('status', PembatalanPendaftaran::STATUS_DIAJUKAN)
            ->latestOfMany();
    }

    public function pengunduranAnggotaKelompoks()
    {
        return $this->hasMany(PengunduranAnggotaKelompok::class, 'id_kelompok_magang');
    }

    public function pengunduranAnggotaAktif()
    {
        return $this->hasOne(PengunduranAnggotaKelompok::class, 'id_kelompok_magang')
            ->where('status', PengunduranAnggotaKelompok::STATUS_DIAJUKAN)
            ->latestOfMany();
    }

    public function visitasi()
    {
        return $this->hasOne(Visitasi::class, 'id_kelompok_magang');
    }

    public function sudahMelewatiMasaMagang(): bool
    {
        if (! $this->akhir_magang) {
            return false;
        }

        return Carbon::today()->gt($this->akhir_magang);
    }

    public function semuaAnggotaSelesaiPemberkasanAkhir(): bool
    {
        $this->loadMissing(['mahasiswas.magang.pemberkasans']);

        if ($this->mahasiswas->isEmpty()) {
            return false;
        }

        return $this->mahasiswas->every(function (Mahasiswa $mahasiswa) {
            $magang = $mahasiswa->magang;

            return $magang && $magang->isPemberkasanAkhirAccKoordinator();
        });
    }

    public function bisaDitutupSebagaiSelesai(): bool
    {
        return $this->status === 'berjalan'
            && $this->semuaAnggotaSelesaiPemberkasanAkhir()
            && $this->sudahMelewatiMasaMagang();
    }

    public function syncStatusSelesai(): void
    {
        if (! $this->bisaDitutupSebagaiSelesai()) {
            return;
        }

        $this->update(['status' => 'selesai']);

        $this->loadMissing('mahasiswas.magang');
        foreach ($this->mahasiswas as $mahasiswa) {
            $magang = $mahasiswa->magang;
            if (! $magang || $magang->is_completed) {
                continue;
            }

            $magang->update([
                'is_completed' => true,
                'tanggal_selesai_magang' => $magang->tanggal_selesai_magang ?? Carbon::today(),
            ]);
        }
    }
}

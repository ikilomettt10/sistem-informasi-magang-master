<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    public const SEMESTER_OPTIONS = [
        'Semester 5',
        'Semester 6',
        'Semester 7',
        'Semester 8',
        'Semester 9',
        'Semester 10',
        'Semester 11',
        'Semester 12',
        'Semester 13',
        'Semester 14',
    ];

    protected $fillable = [
        'kelas',
        'nim',
        'nama_mhs',
        'jenis_kelamin',
        'email',
        'telp',
        'semester',
        'tahun_akademik',
        'alamat',
        'dosen_wali',
        'telp_dosen_wali',
        'id_program_studi',
        'id_kelompok_magang',
    ];

    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class, 'id_program_studi');
    }

    public function kelompokMagang()
    {
        return $this->belongsTo(KelompokMagang::class, 'id_kelompok_magang');
    }

    public function undanganKelompokMagangs()
    {
        return $this->hasMany(UndanganKelompokMagang::class, 'id_mahasiswa');
    }

    public function undanganMenunggu()
    {
        return $this->hasMany(UndanganKelompokMagang::class, 'id_mahasiswa')
            ->where('status', 'menunggu');
    }

    public function magang()
    {
        return $this->hasOne(Magang::class, 'id_mahasiswa');
    }

    public function persyaratanMagangs()
    {
        return $this->hasMany(PersyaratanMagang::class, 'id_mahasiswa');
    }

    public function user()
    {
        return $this->morphOne(User::class, 'userable');
    }

    public function logbooks()
    {
        return $this->hasMany(Logbook::class, 'id_mahasiswa');
    }

    public function pembimbingans()
    {
        return $this->hasMany(Pembimbingan::class, 'id_mahasiswa');
    }

    /**
     * Resolve periode Magang tanpa FK langsung di mahasiswa:
     * kelompok → magang → periode aktif sesuai tahun akademik + jurusan.
     */
    public function resolvePeriodeMagang(): ?PeriodeMagang
    {
        $this->loadMissing(['kelompokMagang.periodeMagang', 'magang.periodeMagang', 'programStudi']);

        if ($this->kelompokMagang?->periodeMagang) {
            return $this->kelompokMagang->periodeMagang;
        }

        if ($this->magang?->periodeMagang) {
            return $this->magang->periodeMagang;
        }

        $jurusanId = $this->programStudi?->jurusan_id;
        if (! $jurusanId || ! $this->tahun_akademik) {
            return null;
        }

        return PeriodeMagang::where('id_jurusan', $jurusanId)
            ->where('tahun_akademik', $this->tahun_akademik)
            ->where('is_active', true)
            ->first()
            ?? PeriodeMagang::where('id_jurusan', $jurusanId)
                ->where('tahun_akademik', $this->tahun_akademik)
                ->orderByDesc('id')
                ->first();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perusahaan extends Model
{
    protected $fillable = [
        'logo',
        'nama_perusahaan',
        'alamat',
        'email',
        'telp',
        'kuota_kelompok',
        'sisa_kuota_kelompok',
        'deskripsi_perusahaan',
        'hanya_individu',
        'wajib_proposal',
    ];

    protected $casts = [
        'hanya_individu' => 'boolean',
        'wajib_proposal' => 'boolean',
    ];

    public function programStudis()
    {
        return $this->belongsToMany(ProgramStudi::class, 'perusahaan_prodis', 'id_perusahaan', 'id_program_studi');
    }

    public function perusahaanProdis()
    {
        return $this->hasMany(PerusahaanProdi::class, 'id_perusahaan');
    }

    public function galeris()
    {
        return $this->hasMany(PerusahaanGaleri::class, 'id_perusahaan');
    }

    public function kelompokMagangs()
    {
        return $this->hasMany(KelompokMagang::class, 'id_perusahaan');
    }

    public function pembimbingLapang()
    {
        return $this->hasOne(PembimbingLapang::class, 'id_perusahaan');
    }

    public function visitasis()
    {
        return $this->hasMany(Visitasi::class, 'id_perusahaan');
    }

    public function user()
    {
        return $this->morphOne(User::class, 'userable');
    }

    public function syncPembimbingLapangAccount(): PembimbingLapang
    {
        $pembimbing = $this->pembimbingLapang;

        $email = filled($this->email) ? $this->email : 'pl-' . $this->id . '@perusahaan.local';
        if (PembimbingLapang::where('email', $email)->when($pembimbing, fn ($query) => $query->where('id', '!=', $pembimbing->id))->exists()) {
            $email = 'pl-' . $this->id . '@perusahaan.local';
        }

        $payload = [
            'nama_pl' => $this->nama_perusahaan,
            'email' => $email,
            'telp' => filled($this->telp) ? $this->telp : '-',
            'alamat' => filled($this->alamat) ? $this->alamat : '-',
            'id_perusahaan' => $this->id,
        ];

        if (! $pembimbing) {
            $payload['nik'] = $this->uniquePembimbingNik();
            $payload['jenis_kelamin'] = 'L';

            return PembimbingLapang::create($payload);
        }

        $pembimbing->update($payload);

        return $pembimbing->fresh();
    }

    private function uniquePembimbingNik(): string
    {
        $base = 'PL' . str_pad((string) $this->id, 8, '0', STR_PAD_LEFT);
        $nik = $base;
        $suffix = 2;

        while (PembimbingLapang::where('nik', $nik)->exists()) {
            $nik = $base . $suffix;
            $suffix++;
        }

        return $nik;
    }
}

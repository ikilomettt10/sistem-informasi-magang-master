<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class JenisDokumen extends Model
{
    public const TAHAP_1 = 'tahap_1';

    public const TAHAP_2 = 'tahap_2';

    public const TAHAP_AKHIR = 'akhir';

    protected $fillable = [
        'nama',
        'jenis',
        'tahap',
        'tipe_dokumen',
        'max_ukuran',
    ];

    public static function jenisOptions(): array
    {
        return [
            'pendaftaran' => 'Pendaftaran',
            'ujian' => 'Ujian',
            'pemberkasan' => 'Pemberkasan',
        ];
    }

    public static function tahapOptions(): array
    {
        return [
            self::TAHAP_1 => 'Tahap 1',
            self::TAHAP_2 => 'Tahap 2',
            self::TAHAP_AKHIR => 'Akhir',
        ];
    }

    public static function tipeDokumenOptions(): array
    {
        return [
            'pdf' => 'PDF',
            'doc' => 'DOC',
            'image' => 'Image',
            'link' => 'Link',
        ];
    }

    public function getJenisLabelAttribute(): string
    {
        return self::jenisOptions()[$this->jenis] ?? '-';
    }

    public function getTahapLabelAttribute(): string
    {
        $tahap = $this->tahap ?? self::TAHAP_1;

        return self::tahapOptions()[$tahap] ?? $tahap;
    }

    public function pemberkasans()
    {
        return $this->hasMany(Pemberkasan::class, 'id_jenis_dokumen');
    }

    public function isTahap1(): bool
    {
        return ($this->tahap ?? self::TAHAP_1) === self::TAHAP_1;
    }

    public function isTahap2(): bool
    {
        return ($this->tahap ?? self::TAHAP_1) === self::TAHAP_2;
    }

    public function isTahapAkhir(): bool
    {
        return ($this->tahap ?? self::TAHAP_1) === self::TAHAP_AKHIR;
    }

    public function isLink(): bool
    {
        return ($this->tipe_dokumen ?? '') === 'link';
    }

    public function isProposalMagang(): bool
    {
        return (bool) preg_match('/proposal\s*magang/i', $this->nama);
    }

    public function isFrMg005(): bool
    {
        return (bool) preg_match('/FR-MG-005/i', $this->nama);
    }

    public function isPendaftaranWajib(bool $wajibProposal = false): bool
    {
        if ($this->isTahap2()) {
            return true;
        }

        if ($this->jenis !== 'pendaftaran' || $this->isFrMg005()) {
            return false;
        }

        if ($this->isProposalMagang()) {
            return $wajibProposal;
        }

        return true;
    }

    public static function requiredTahap1Ids(bool $wajibProposal = false): Collection
    {
        return static::query()
            ->where('tahap', self::TAHAP_1)
            ->where('jenis', 'pendaftaran')
            ->when(
                ! $wajibProposal,
                fn ($query) => $query
                    ->where('nama', 'not like', '%Proposal Magang%')
            )
            ->pluck('id');
    }

    public static function requiredTahap2Ids(): Collection
    {
        return static::query()
            ->where('tahap', self::TAHAP_2)
            ->where('jenis', 'pendaftaran')
            ->orderBy('nama')
            ->pluck('id');
    }

    public static function requiredPendaftaranSemuaIds(bool $wajibProposal = false): Collection
    {
        return static::requiredTahap1Ids($wajibProposal)
            ->merge(static::requiredTahap2Ids())
            ->unique()
            ->values();
    }

    public static function dokumenTahap1Query()
    {
        return static::query()
            ->where('tahap', self::TAHAP_1)
            ->where('jenis', 'pendaftaran')
            ->orderBy('nama');
    }

    public static function dokumenTahap2Query()
    {
        return static::query()
            ->where('tahap', self::TAHAP_2)
            ->where('jenis', 'pendaftaran')
            ->orderBy('nama');
    }

    public static function requiredAkhirIds(): Collection
    {
        return static::query()
            ->where('tahap', self::TAHAP_AKHIR)
            ->orderBy('id')
            ->pluck('id');
    }

    public static function dokumenAkhirQuery()
    {
        return static::query()
            ->where('tahap', self::TAHAP_AKHIR)
            ->orderBy('id');
    }
}

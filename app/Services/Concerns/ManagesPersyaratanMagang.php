<?php

namespace App\Services\Concerns;

use App\Models\Mahasiswa;
use App\Models\PersyaratanMagang;
use App\Services\PersyaratanMagangService;
use Illuminate\Support\Collection;

trait ManagesPersyaratanMagang
{
    /**
     * @return array{mahasiswa: Mahasiswa, semesterAkademik: string, persyaratanGroups: Collection, persyaratanStatus: array{label: string, class: string, stage: string}}
     */
    public function detailForShow(Mahasiswa $mahasiswa): array
    {
        $mahasiswa->loadMissing(['programStudi.jurusan', 'kelompokMagang.periodeMagang', 'magang.periodeMagang', 'persyaratanMagangs']);

        $validated = $mahasiswa->persyaratanMagangs->pluck('kode')->all();

        $persyaratanGroups = collect(PersyaratanMagangService::PERSYARATAN)->map(function (array $group) use ($validated) {
            $group['items'] = collect($group['items'])->map(fn (string $deskripsi, string $kode) => [
                'kode' => $kode,
                'deskripsi' => $deskripsi,
                'is_validated' => in_array($kode, $validated, true),
            ])->values()->all();

            return $group;
        })->values();

        return [
            'mahasiswa' => $mahasiswa,
            'semesterAkademik' => $this->buildSemesterAkademik($mahasiswa),
            'persyaratanGroups' => $persyaratanGroups,
            'persyaratanStatus' => $this->resolveStatusPersyaratan($mahasiswa),
        ];
    }

    public function toggleValidasi(Mahasiswa $mahasiswa, string $kode): string
    {
        $validKodes = collect(PersyaratanMagangService::PERSYARATAN)
            ->flatMap(fn (array $group) => array_keys($group['items']))
            ->all();

        if (! in_array($kode, $validKodes, true)) {
            throw new \InvalidArgumentException('Kode persyaratan tidak valid.');
        }

        $existing = PersyaratanMagang::where('id_mahasiswa', $mahasiswa->id)
            ->where('kode', $kode)
            ->first();

        if ($existing) {
            $existing->delete();

            return 'Validasi persyaratan berhasil dibatalkan.';
        }

        PersyaratanMagang::create([
            'id_mahasiswa' => $mahasiswa->id,
            'kode' => $kode,
        ]);

        return 'Persyaratan berhasil divalidasi.';
    }

    private function buildSemesterAkademik(Mahasiswa $mahasiswa): string
    {
        $tahunAkademik = $mahasiswa->tahun_akademik
            ? 'Tahun Akademik '.$mahasiswa->tahun_akademik
            : null;

        return trim(collect([
            $mahasiswa->semester,
            $tahunAkademik,
        ])->filter()->implode(' / ')) ?: '-';
    }

    /**
     * @return list<string>
     */
    public function validKodes(): array
    {
        return collect(PersyaratanMagangService::PERSYARATAN)
            ->flatMap(fn (array $group) => array_keys($group['items']))
            ->all();
    }

    /**
     * Cek apakah checklist wajib Admin Prodi untuk grup dokumen sudah lengkap.
     * Item opsional (mis. fr_mg_005_4) tidak diwajibkan.
     */
    public function isGroupValidated(Mahasiswa $mahasiswa, string $groupKey): bool
    {
        $items = PersyaratanMagangService::PERSYARATAN[$groupKey]['items'] ?? null;
        if (! is_array($items) || $items === []) {
            return true;
        }

        $required = collect(array_keys($items))->diff(PersyaratanMagangService::PERSYARATAN_OPSIONAL);
        $mahasiswa->loadMissing('persyaratanMagangs');
        $validated = $mahasiswa->persyaratanMagangs->pluck('kode')->unique();

        return $required->diff($validated)->isEmpty();
    }

    /**
     * Gate unduh/upload FR-MG-003 / FR-MG-005 berdasarkan validasi Admin Prodi.
     *
     * @return array{requires_admin_prodi: bool, validated: bool, group: string|null}|null
     */
    public function resolveAdminProdiGateForDokumen(Mahasiswa $mahasiswa, string $namaDokumen): ?array
    {
        if (preg_match('/FR-MG-003/i', $namaDokumen)) {
            return [
                'requires_admin_prodi' => true,
                'validated' => $this->isGroupValidated($mahasiswa, 'fr_mg_003'),
                'group' => 'fr_mg_003',
            ];
        }

        if (preg_match('/FR-MG-005/i', $namaDokumen)) {
            return [
                'requires_admin_prodi' => true,
                'validated' => $this->isGroupValidated($mahasiswa, 'fr_mg_005'),
                'group' => 'fr_mg_005',
            ];
        }

        return null;
    }
}

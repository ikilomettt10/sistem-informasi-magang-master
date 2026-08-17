<?php

namespace App\Services;

use App\Models\Dosen;
use App\Models\Jurusan;
use App\Models\PeriodeMagang;
use App\Models\Perusahaan;
use App\Models\PerusahaanProdi;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PeriodeMagangService
{
    /**
     * @param  array{semester?: string, tahun_akademik?: string, status?: string, jurusan?: string}  $filters
     * @return array{periode: Collection, tahunOptions: Collection, jurusan: Collection}
     */
    public function listForIndex(array $filters): array
    {
        $query = PeriodeMagang::with('jurusan')
            ->withCount(['kelompokMagangs', 'magangs', 'kuotaDosens']);

        $filterSemester = $filters['semester'] ?? 'semua';
        $filterTahun = $filters['tahun_akademik'] ?? 'semua';
        $filterStatus = $filters['status'] ?? 'semua';
        $filterJurusan = $filters['jurusan'] ?? 'semua';

        if (isActiveRole('Koordinator_Magang')) {
            $jurusanId = $this->resolveKoordinatorMagangJurusanId();
            if ($jurusanId) {
                $query->where('id_jurusan', $jurusanId);
            } else {
                $query->whereRaw('1 = 0');
            }
        } elseif (isActiveRole('Koordinator_Prodi')) {
            $jurusanId = resolveUserJurusanId();
            if ($jurusanId) {
                $query->where('id_jurusan', $jurusanId);
            }
        }

        if ($filterSemester !== 'semua' && $filterSemester) {
            $query->where('semester', $filterSemester);
        }

        if ($filterTahun !== 'semua' && $filterTahun) {
            $query->where('tahun_akademik', $filterTahun);
        }

        if ($filterStatus === 'aktif') {
            $query->where('is_active', 1);
        } elseif ($filterStatus === 'nonaktif') {
            $query->where('is_active', 0);
        }

        if (isActiveRole('Super_Admin') && $filterJurusan !== 'semua' && $filterJurusan) {
            $query->where('id_jurusan', $filterJurusan);
        }

        $tahunOptions = PeriodeMagang::query()
            ->select('tahun_akademik')
            ->distinct()
            ->orderByDesc('tahun_akademik')
            ->pluck('tahun_akademik');

        return [
            'periode' => $query->latest('id')->get(),
            'tahunOptions' => $tahunOptions,
            'jurusan' => Jurusan::orderBy('nama')->get(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createForAllJurusan(array $data): void
    {
        $jurusans = Jurusan::orderBy('id')->pluck('id');
        if ($jurusans->isEmpty()) {
            throw ValidationException::withMessages([
                'jurusan' => 'Belum ada data jurusan',
            ]);
        }

        $payload = $this->periodePayload($data);

        foreach ($jurusans as $jurusanId) {
            if ($this->periodeExists($payload['semester'], $payload['tahun_akademik'], (int) $jurusanId)) {
                throw ValidationException::withMessages([
                    'periode' => 'Periode Magang '.$payload['semester'].' '.$payload['tahun_akademik'].' sudah ada untuk salah satu jurusan',
                ]);
            }
        }

        foreach ($jurusans as $jurusanId) {
            PeriodeMagang::create(array_merge($payload, [
                'id_jurusan' => $jurusanId,
                'is_active' => 0,
            ]));
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(PeriodeMagang $periodeMagang, array $data, bool $scheduleOnly = false): void
    {
        if ($scheduleOnly) {
            $periodeMagang->update(collect($data)->only([
                'mulai_daftar',
                'akhir_daftar',
                'mulai_magang',
                'akhir_magang',
                'mulai_pemberkasan',
                'akhir_pemberkasan',
            ])->all());

            return;
        }

        $payload = $this->periodePayload($data);

        if ($this->periodeExists(
            $payload['semester'],
            $payload['tahun_akademik'],
            (int) $periodeMagang->id_jurusan,
            $periodeMagang->id
        )) {
            throw ValidationException::withMessages([
                'periode' => 'Periode Magang sudah ada',
            ]);
        }

        $periodeMagang->update($payload);
    }

    /**
     * @return array{kelompok: int, magang: int, kuota: int, total: int}
     */
    public function usageCounts(PeriodeMagang $periodeMagang): array
    {
        $kelompok = (int) ($periodeMagang->kelompok_magangs_count
            ?? $periodeMagang->kelompokMagangs()->count());
        $magang = (int) ($periodeMagang->magangs_count
            ?? $periodeMagang->magangs()->count());
        $kuota = (int) ($periodeMagang->kuota_dosens_count
            ?? $periodeMagang->kuotaDosens()->count());

        return [
            'kelompok' => $kelompok,
            'magang' => $magang,
            'kuota' => $kuota,
            'total' => $kelompok + $magang + $kuota,
        ];
    }

    public function buildDeleteBlockedMessage(PeriodeMagang $periodeMagang, array $counts): string
    {
        $label = $periodeMagang->label;
        $lines = [];

        if ($counts['kelompok'] > 0) {
            $lines[] = "• {$counts['kelompok']} kelompok pendaftaran";
        }
        if ($counts['magang'] > 0) {
            $lines[] = "• {$counts['magang']} data Magang mahasiswa";
        }
        if ($counts['kuota'] > 0) {
            $lines[] = "• {$counts['kuota']} kuota dosen";
        }

        $detail = implode("\n", $lines);

        return "Periode {$label} tidak dapat dihapus karena sudah digunakan:\n{$detail}\n\nHapus dapat menghilangkan data magang. Biarkan sebagai arsip, atau nonaktifkan saja.";
    }

    public function delete(PeriodeMagang $periodeMagang): void
    {
        if ($periodeMagang->is_active) {
            throw ValidationException::withMessages([
                'periode' => 'Periode Magang aktif tidak dapat dihapus. Nonaktifkan terlebih dahulu, atau aktifkan periode lain.',
            ]);
        }

        $counts = $this->usageCounts($periodeMagang);
        if ($counts['total'] > 0) {
            throw ValidationException::withMessages([
                'periode' => $this->buildDeleteBlockedMessage($periodeMagang, $counts),
            ]);
        }

        $periodeMagang->delete();
    }

    public function changeStatus(PeriodeMagang $periodeMagang, int $isActive): void
    {
        if ($isActive === 0) {
            $activeCount = PeriodeMagang::where('id_jurusan', $periodeMagang->id_jurusan)
                ->where('is_active', 1)
                ->count();

            if ($activeCount <= 1) {
                throw ValidationException::withMessages([
                    'periode' => 'Setidaknya satu periode harus aktif untuk setiap jurusan',
                ]);
            }
        }

        DB::transaction(function () use ($periodeMagang, $isActive) {
            if ($isActive === 1) {
                PeriodeMagang::where('id_jurusan', $periodeMagang->id_jurusan)
                    ->where('is_active', 1)
                    ->update(['is_active' => 0]);

                // Data kelompok/magang periode lama tetap di periodenya (arsip).
                // Periode baru dimulai bersih; kuota perusahaan direset untuk jurusan ini.
                $this->resetKuotaPerusahaanForJurusan((int) $periodeMagang->id_jurusan);
            }

            $periodeMagang->update(['is_active' => $isActive]);
        });
    }

    /**
     * Reset sisa kuota perusahaan (per prodi + agregat perusahaan)
     * untuk program studi di jurusan periode yang baru diaktifkan.
     */
    public function resetKuotaPerusahaanForJurusan(int $jurusanId): void
    {
        if ($jurusanId <= 0) {
            return;
        }

        PerusahaanProdi::query()
            ->whereHas('programStudi', fn ($q) => $q->where('jurusan_id', $jurusanId))
            ->update([
                'sisa_kuota_kelompok' => DB::raw('kuota_kelompok'),
            ]);

        $perusahaanIds = PerusahaanProdi::query()
            ->whereHas('programStudi', fn ($q) => $q->where('jurusan_id', $jurusanId))
            ->pluck('id_perusahaan')
            ->unique()
            ->filter()
            ->values();

        foreach ($perusahaanIds as $perusahaanId) {
            $sumSisa = (int) PerusahaanProdi::query()
                ->where('id_perusahaan', $perusahaanId)
                ->sum('sisa_kuota_kelompok');

            $perusahaan = Perusahaan::query()->find($perusahaanId);
            if (! $perusahaan) {
                continue;
            }

            $perusahaan->update([
                'sisa_kuota_kelompok' => $sumSisa,
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function toShowArray(PeriodeMagang $periodeMagang): array
    {
        return [
            'id' => $periodeMagang->id,
            'nama' => $periodeMagang->label,
            'semester' => $periodeMagang->semester,
            'tahun_akademik' => $periodeMagang->tahun_akademik,
            'mulai_daftar' => optional($periodeMagang->mulai_daftar)->format('Y-m-d'),
            'akhir_daftar' => optional($periodeMagang->akhir_daftar)->format('Y-m-d'),
            'mulai_magang' => optional($periodeMagang->mulai_magang)->format('Y-m-d'),
            'akhir_magang' => optional($periodeMagang->akhir_magang)->format('Y-m-d'),
            'mulai_pemberkasan' => optional($periodeMagang->mulai_pemberkasan)->format('Y-m-d'),
            'akhir_pemberkasan' => optional($periodeMagang->akhir_pemberkasan)->format('Y-m-d'),
            'id_jurusan' => $periodeMagang->id_jurusan,
        ];
    }

    public function resolveKoordinatorMagangJurusanId(): ?int
    {
        $userable = getInfoLogin()?->userable;
        if (! $userable) {
            return null;
        }

        if ($userable instanceof Dosen) {
            return $userable->id_jurusan ? (int) $userable->id_jurusan : null;
        }

        $userable->loadMissing('programStudi');

        return $userable->programStudi?->jurusan_id;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function periodePayload(array $data): array
    {
        $payload = collect($data)->only([
            'semester',
            'tahun_akademik',
            'mulai_daftar',
            'akhir_daftar',
            'mulai_magang',
            'akhir_magang',
            'mulai_pemberkasan',
            'akhir_pemberkasan',
        ])->all();

        $payload['nama'] = trim(($data['semester'] ?? '').' '.($data['tahun_akademik'] ?? ''));

        return $payload;
    }

    private function periodeExists(string $semester, string $tahunAkademik, int $jurusanId, ?int $exceptId = null): bool
    {
        $query = PeriodeMagang::where('semester', $semester)
            ->where('tahun_akademik', $tahunAkademik)
            ->where('id_jurusan', $jurusanId);

        if ($exceptId) {
            $query->where('id', '!=', $exceptId);
        }

        return $query->exists();
    }
}

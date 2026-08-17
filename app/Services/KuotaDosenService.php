<?php

namespace App\Services;

use App\Models\Dosen;
use App\Models\KuotaDosen;
use App\Models\PeriodeMagang;
use Illuminate\Support\Collection;

class KuotaDosenService
{
    /**
     * @return array{data: Collection, periode: Collection}
     */
    public function listForIndex(): array
    {
        $periode = $this->resolveActivePeriodes();
        $periodeIds = $periode->pluck('id');

        $data = collect();
        if ($periodeIds->isNotEmpty()) {
            $data = KuotaDosen::query()
                ->whereIn('id_periode_magang', $periodeIds)
                ->with(['dosen.jurusan'])
                ->get()
                ->sortBy(fn (KuotaDosen $item) => $item->dosen?->nama_dosen ?? '')
                ->values();
        }

        return [
            'data' => $data,
            'periode' => $periode,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function toShowArray(KuotaDosen $kuotaDosen): array
    {
        $kuotaDosen->load(['dosen.jurusan']);

        return [
            'id' => $kuotaDosen->id,
            'jumlah_kuota' => $kuotaDosen->jumlah_kuota,
            'id_dosen' => $kuotaDosen->id_dosen,
            'dosen' => [
                'nama_dosen' => $kuotaDosen->dosen?->nama_dosen,
                'nidn' => $kuotaDosen->dosen?->nidn,
                'nip' => $kuotaDosen->dosen?->nip,
                'jenis_nomor' => $kuotaDosen->dosen?->jenis_nomor,
                'nomor_identitas' => formatNomorIdentitasDosen($kuotaDosen->dosen),
                'jurusan' => $kuotaDosen->dosen?->jurusan?->nama,
            ],
        ];
    }

    public function update(KuotaDosen $kuotaDosen, int $jumlahKuota): void
    {
        $kuotaDosen->update(['jumlah_kuota' => $jumlahKuota]);
    }

    /**
     * @return array{created: int, updated: int, message: string}
     */
    public function createAll(int $jumlahKuota): array
    {
        $periodeIds = $this->resolveActivePeriodes()->pluck('id');

        if ($periodeIds->isEmpty()) {
            throw new \RuntimeException('Periode Magang belum dibuat atau belum aktif');
        }

        $dosens = Dosen::orderBy('nama_dosen')->get(['id']);

        if ($dosens->isEmpty()) {
            throw new \RuntimeException('Belum ada data dosen. Tambahkan dosen terlebih dahulu.');
        }

        $created = 0;
        $updated = 0;
        foreach ($periodeIds as $periodeId) {
            foreach ($dosens as $dosen) {
                $kuota = KuotaDosen::updateOrCreate(
                    [
                        'id_dosen' => $dosen->id,
                        'id_periode_magang' => $periodeId,
                    ],
                    [
                        'jumlah_kuota' => $jumlahKuota,
                    ]
                );

                if ($kuota->wasRecentlyCreated) {
                    $created++;
                } elseif ($kuota->wasChanged('jumlah_kuota')) {
                    $updated++;
                }
            }
        }

        if ($created === 0 && $updated === 0) {
            return [
                'created' => 0,
                'updated' => 0,
                'message' => 'Semua dosen sudah memiliki kuota '.$jumlahKuota.' pada periode aktif.',
            ];
        }

        if ($created > 0 && $updated > 0) {
            return [
                'created' => $created,
                'updated' => $updated,
                'message' => "Berhasil menambahkan kuota untuk {$created} dosen dan memperbarui {$updated} dosen.",
            ];
        }

        if ($updated > 0) {
            return [
                'created' => $created,
                'updated' => $updated,
                'message' => "Berhasil memperbarui kuota untuk {$updated} dosen.",
            ];
        }

        return [
            'created' => $created,
            'updated' => $updated,
            'message' => "Berhasil menambahkan kuota untuk {$created} dosen.",
        ];
    }

    public function resolveActivePeriodes(): Collection
    {
        $query = PeriodeMagang::query()->where('is_active', true);

        if (isActiveRole(['Koordinator_Magang', 'Admin_prodi'])) {
            $jurusanId = resolveUserJurusanId();
            if (! $jurusanId) {
                return collect();
            }

            return $query->where('id_jurusan', $jurusanId)->get();
        }

        if (isActiveRole('Koordinator_Prodi')) {
            $jurusanId = getInfoLogin()?->userable?->id_jurusan;
            if (! $jurusanId) {
                return collect();
            }

            return $query->where('id_jurusan', $jurusanId)->get();
        }

        return $query->get();
    }
}

<?php

namespace App\Services;

use App\Models\Dosen;
use App\Models\Jurusan;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ProgramStudiService
{
    /**
     * @return array{programStudi: Collection, jurusan: Collection}
     */
    public function listForIndex(): array
    {
        return [
            'programStudi' => ProgramStudi::with('jurusan')->get(),
            'jurusan' => Jurusan::all(),
        ];
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function dosenOptions(?int $jurusanId): Collection
    {
        return dosenOptionsForJurusan($jurusanId ?: null);
    }

    /**
     * @param  array{kode: string, nama: string, display?: mixed, jurusan_id: int}  $data
     */
    public function create(array $data, ?int $dosenKoorprodiId): ProgramStudi
    {
        return DB::transaction(function () use ($data, $dosenKoorprodiId) {
            $prodi = ProgramStudi::create([
                'kode' => $data['kode'],
                'nama' => $data['nama'],
                'display' => $data['display'] ?? null,
                'jurusan_id' => $data['jurusan_id'],
            ]);

            $this->syncKoordinatorProdi($prodi, $dosenKoorprodiId);

            return $prodi;
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function toShowArray(ProgramStudi $programStudi): array
    {
        return [
            'id' => $programStudi->id,
            'kode' => $programStudi->kode,
            'nama' => $programStudi->nama,
            'display' => $programStudi->display,
            'jurusan_id' => $programStudi->jurusan_id,
            'id_dosen_koorprodi' => $this->resolveDosenKoorprodiId($programStudi),
            'nama_koorprodi' => $programStudi->nama_koorprodi,
            'identitas_koorprodi' => $programStudi->identitas_koorprodi,
            'jenis_identitas_koorprodi' => $programStudi->jenis_identitas_koorprodi,
        ];
    }

    /**
     * @param  array{kode: string, nama: string, display?: mixed, jurusan_id: int}  $data
     */
    public function update(ProgramStudi $programStudi, array $data, ?int $dosenKoorprodiId): void
    {
        DB::transaction(function () use ($programStudi, $data, $dosenKoorprodiId) {
            $programStudi->update([
                'kode' => $data['kode'],
                'nama' => $data['nama'],
                'display' => $data['display'] ?? null,
                'jurusan_id' => $data['jurusan_id'],
            ]);

            $this->syncKoordinatorProdi($programStudi->fresh(), $dosenKoorprodiId);
        });
    }

    public function delete(ProgramStudi $programStudi): void
    {
        DB::transaction(function () use ($programStudi) {
            $this->syncKoordinatorProdi($programStudi, null);
            $programStudi->delete();
        });
    }

    private function resolveDosenKoorprodiId(ProgramStudi $programStudi): ?int
    {
        $byRole = User::role('Koordinator_Prodi')
            ->where('userable_type', Dosen::class)
            ->whereHasMorph('userable', [Dosen::class], function ($query) use ($programStudi) {
                $query->where('id_program_studi', $programStudi->id);
            })
            ->value('userable_id');

        if ($byRole) {
            return (int) $byRole;
        }

        if (blank($programStudi->nama_koorprodi)) {
            return null;
        }

        $byNama = Dosen::query()
            ->where('id_jurusan', $programStudi->jurusan_id)
            ->where('nama_dosen', $programStudi->nama_koorprodi)
            ->when(
                filled($programStudi->identitas_koorprodi),
                fn ($q) => $q->where('nip', $programStudi->identitas_koorprodi)
            )
            ->whereHas('user')
            ->value('id');

        return $byNama ? (int) $byNama : null;
    }

    private function syncKoordinatorProdi(ProgramStudi $programStudi, ?int $dosenId): void
    {
        $currentHolders = User::role('Koordinator_Prodi')
            ->where('userable_type', Dosen::class)
            ->whereHasMorph('userable', [Dosen::class], function ($query) use ($programStudi) {
                $query->where('id_program_studi', $programStudi->id);
            })
            ->with('userable')
            ->get();

        if (! $dosenId) {
            foreach ($currentHolders as $holder) {
                $holder->removeRole('Koordinator_Prodi');
            }

            $programStudi->update([
                'nama_koorprodi' => null,
                'identitas_koorprodi' => null,
                'jenis_identitas_koorprodi' => null,
            ]);

            return;
        }

        $dosen = Dosen::with('user')->find($dosenId);

        if (! $dosen) {
            throw new \Exception('Dosen yang dipilih tidak ditemukan.');
        }

        if ((int) $dosen->id_jurusan !== (int) $programStudi->jurusan_id) {
            throw new \Exception('Dosen harus berasal dari jurusan yang sama dengan program studi.');
        }

        if (! $dosen->user) {
            throw new \Exception('Dosen yang dipilih belum memiliki akun pengguna.');
        }

        if ($dosen->id_program_studi && (int) $dosen->id_program_studi !== (int) $programStudi->id) {
            $oldProdi = ProgramStudi::find($dosen->id_program_studi);
            if ($oldProdi && $oldProdi->nama_koorprodi === $dosen->nama_dosen) {
                $oldProdi->update([
                    'nama_koorprodi' => null,
                    'identitas_koorprodi' => null,
                    'jenis_identitas_koorprodi' => null,
                ]);
            }
        }

        foreach ($currentHolders as $holder) {
            if ((int) $holder->userable_id !== (int) $dosen->id) {
                $holder->removeRole('Koordinator_Prodi');
            }
        }

        if ($dosen->id_program_studi !== $programStudi->id) {
            $dosen->update(['id_program_studi' => $programStudi->id]);
        }

        if (! $dosen->user->hasRole('Koordinator_Prodi')) {
            $dosen->user->assignRole('Koordinator_Prodi');
        }

        $fields = pejabatFieldsFromDosen($dosen->fresh());
        $programStudi->update([
            'nama_koorprodi' => $fields['nama'],
            'identitas_koorprodi' => $fields['identitas'],
            'jenis_identitas_koorprodi' => $fields['jenis_identitas'],
        ]);
    }
}

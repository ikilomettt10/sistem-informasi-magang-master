<?php

namespace App\Services;

use App\Models\Dosen;
use App\Models\Jurusan;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class JurusanService
{
    /**
     * @return array{jurusan: Collection, dosenByJurusan: Collection}
     */
    public function listForIndex(): array
    {
        $query = Jurusan::query()->orderBy('nama');

        if ($this->shouldScopeToOwnJurusan()) {
            $jurusanId = resolveUserJurusanId();
            if ($jurusanId) {
                $query->whereKey($jurusanId);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        $jurusanList = $query->get();

        $dosenByJurusan = $jurusanList
            ->mapWithKeys(fn (Jurusan $item) => [
                $item->id => dosenOptionsForJurusan((int) $item->id),
            ]);

        return [
            'jurusan' => $jurusanList,
            'dosenByJurusan' => $dosenByJurusan,
        ];
    }

    /**
     * @param  array{kode: string, nama: string}  $data
     */
    public function create(array $data): Jurusan
    {
        return DB::transaction(function () use ($data) {
            return Jurusan::create([
                'kode' => $data['kode'],
                'nama' => $data['nama'],
            ]);
        });
    }

    /**
     * @return array<string, mixed>
     */
    public function toShowArray(Jurusan $jurusan): array
    {
        return [
            'id' => $jurusan->id,
            'kode' => $jurusan->kode,
            'nama' => $jurusan->nama,
            'id_dosen_kajur' => $this->resolveDosenKajurId($jurusan),
            'nama_kajur' => $jurusan->nama_kajur,
            'identitas_kajur' => $jurusan->identitas_kajur,
            'jenis_identitas_kajur' => $jurusan->jenis_identitas_kajur,
            'dosen_options' => dosenOptionsForJurusan((int) $jurusan->id),
        ];
    }

    /**
     * @param  array{kode: string, nama: string}  $data
     */
    public function update(Jurusan $jurusan, array $data, ?int $dosenKajurId): void
    {
        DB::transaction(function () use ($jurusan, $data, $dosenKajurId) {
            $jurusan->update([
                'kode' => $data['kode'],
                'nama' => $data['nama'],
            ]);

            $this->syncKetuaJurusan($jurusan->fresh(), $dosenKajurId);
        });
    }

    public function delete(Jurusan $jurusan): void
    {
        DB::transaction(function () use ($jurusan) {
            $this->syncKetuaJurusan($jurusan, null);
            $jurusan->delete();
        });
    }

    public function shouldScopeToOwnJurusan(): bool
    {
        return isActiveRole(['Koordinator_Magang', 'Koordinator_Jurusan']);
    }

    public function ensureCanAccessJurusan(Jurusan $jurusan): void
    {
        if (! $this->shouldScopeToOwnJurusan()) {
            return;
        }

        $jurusanId = resolveUserJurusanId();
        abort_unless($jurusanId && (int) $jurusan->id === (int) $jurusanId, 403);
    }

    private function resolveDosenKajurId(Jurusan $jurusan): ?int
    {
        $byRole = User::role('Koordinator_Jurusan')
            ->where('userable_type', Dosen::class)
            ->whereHasMorph('userable', [Dosen::class], function ($query) use ($jurusan) {
                $query->where('id_jurusan', $jurusan->id);
            })
            ->value('userable_id');

        if ($byRole) {
            return (int) $byRole;
        }

        if (blank($jurusan->nama_kajur)) {
            return null;
        }

        $byNama = Dosen::query()
            ->where('id_jurusan', $jurusan->id)
            ->where('nama_dosen', $jurusan->nama_kajur)
            ->when(
                filled($jurusan->identitas_kajur),
                fn ($q) => $q->where('nip', $jurusan->identitas_kajur)
            )
            ->whereHas('user')
            ->value('id');

        return $byNama ? (int) $byNama : null;
    }

    private function syncKetuaJurusan(Jurusan $jurusan, ?int $dosenId): void
    {
        $currentHolders = User::role('Koordinator_Jurusan')
            ->where('userable_type', Dosen::class)
            ->whereHasMorph('userable', [Dosen::class], function ($query) use ($jurusan) {
                $query->where('id_jurusan', $jurusan->id);
            })
            ->get();

        if (! $dosenId) {
            foreach ($currentHolders as $holder) {
                $holder->removeRole('Koordinator_Jurusan');
            }

            $jurusan->update([
                'nama_kajur' => null,
                'identitas_kajur' => null,
                'jenis_identitas_kajur' => null,
            ]);

            return;
        }

        $dosen = Dosen::with('user')->find($dosenId);

        if (! $dosen) {
            throw new \Exception('Dosen yang dipilih tidak ditemukan.');
        }

        if ((int) $dosen->id_jurusan !== (int) $jurusan->id) {
            throw new \Exception('Dosen harus berasal dari jurusan ini.');
        }

        if (! $dosen->user) {
            throw new \Exception('Dosen yang dipilih belum memiliki akun pengguna.');
        }

        foreach ($currentHolders as $holder) {
            if ((int) $holder->userable_id !== (int) $dosen->id) {
                $holder->removeRole('Koordinator_Jurusan');
            }
        }

        if (! $dosen->user->hasRole('Koordinator_Jurusan')) {
            $dosen->user->assignRole('Koordinator_Jurusan');
        }

        $fields = pejabatFieldsFromDosen($dosen);
        $jurusan->update([
            'nama_kajur' => $fields['nama'],
            'identitas_kajur' => $fields['identitas'],
            'jenis_identitas_kajur' => $fields['jenis_identitas'],
        ]);
    }
}

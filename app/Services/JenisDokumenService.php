<?php

namespace App\Services;

use App\Models\JenisDokumen;
use Illuminate\Support\Collection;

class JenisDokumenService
{
    public function listForIndex(): Collection
    {
        return JenisDokumen::query()->orderBy('nama')->get();
    }

    /**
     * @param  array{nama: string, jenis: string, tahap: string, tipe_dokumen: string, max_ukuran: mixed}  $data
     */
    public function create(array $data): JenisDokumen
    {
        return JenisDokumen::create($data);
    }

    public function update(JenisDokumen $jenisDokumen, array $data): JenisDokumen
    {
        $jenisDokumen->update($data);

        return $jenisDokumen->fresh();
    }

    public function delete(JenisDokumen $jenisDokumen): void
    {
        $jenisDokumen->delete();
    }
}

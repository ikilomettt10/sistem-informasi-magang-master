<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use App\Models\ProgramStudi;
use Illuminate\Database\Seeder;

class ProgramStudiSeeder extends Seeder
{
    public function run(): void
    {
        $jurusanId = Jurusan::where('kode', 'J01')->value('id');

        if (! $jurusanId) {
            return;
        }

        $data = [
            [
                'kode' => 'TRPL',
                'nama' => 'Teknologi Rekayasa Perangkat Lunak',
                'display' => 'TRPL',
                'jurusan_id' => $jurusanId,
                'nama_koorprodi' => 'Lutfi Hakim, S.Pd., M.T.',
                'identitas_koorprodi' => '199203302019031012',
                'jenis_identitas_koorprodi' => 'NIP',
            ],
            [
                'kode' => 'TRK',
                'nama' => 'Teknologi Rekayasa Komputer',
                'display' => 'TRK',
                'jurusan_id' => $jurusanId,
                'nama_koorprodi' => 'Galih Hendra Wibowo, S.Tr.Kom., M.T.',
                'identitas_koorprodi' => '199209052022031004',
                'jenis_identitas_koorprodi' => 'NIP',
            ],
            [
                'kode' => 'BSD',
                'nama' => 'Bisnis Digital',
                'display' => 'BSD',
                'jurusan_id' => $jurusanId,
                'nama_koorprodi' => 'Moh. Nur Shodiq, S.T., M.T.',
                'identitas_koorprodi' => '198301192021210000',
                'jenis_identitas_koorprodi' => 'NIPPPK',
            ],
        ];

        foreach ($data as $row) {
            ProgramStudi::updateOrCreate(
                ['kode' => $row['kode']],
                $row
            );
        }
    }
}

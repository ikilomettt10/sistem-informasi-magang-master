<?php

namespace App\Services;

use App\Services\Concerns\BuildsPersyaratanMagangIndex;
use App\Services\Concerns\ManagesPersyaratanMagang;

/**
 * Facade persyaratan magang. Implementasi di Concerns.
 */
class PersyaratanMagangService
{
    use BuildsPersyaratanMagangIndex;
    use ManagesPersyaratanMagang;

    public const PERSYARATAN_OPSIONAL = [
        'fr_mg_005_4',
    ];

    public const PERSYARATAN = [
        'fr_mg_003' => [
            'kode_dokumen' => 'FR-MG-003',
            'judul' => 'Surat Keterangan Persyaratan Pendaftaran Magang',
            'items' => [
                'fr_mg_003_1' => 'Mahasiswa aktif semester 6 D-IV, dibuktikan dengan bukti heregistrasi semester 6',
                'fr_mg_003_2' => 'Tidak ada nilai D dan E pada KHS untuk semester yang telah ditempuh dibuktikan dengan melampirkan copy KHS semester 1-5 untuk D-IV.',
            ],
        ],
        'fr_mg_005' => [
            'kode_dokumen' => 'FR-MG-005',
            'judul' => 'Surat Kelayakan Berangkat Magang',
            'items' => [
                'fr_mg_005_1' => 'Sudah melaksanakan heregistrasi semester 7',
                'fr_mg_005_2' => 'Tidak ada nilai D dan E pada KHS semester 6 yang telah ditempuh',
                'fr_mg_005_3' => 'Sudah mendapatkan tempat magang, dibuktikan dengan copy LoA (Letter of Acceptance) dari instansi tempat magang',
                'fr_mg_005_4' => 'Sudah mengumpulkan copy proposal ke prodi (opsional)',
            ],
        ],
    ];
}

<?php

namespace App\Services;

use App\Services\Concerns\BuildsSuratIzinProdiDetail;
use App\Services\Concerns\BuildsSuratIzinProdiIndex;
use App\Services\Concerns\ManagesSuratIzinProdi;

/**
 * Facade surat izin prodi. Implementasi di Concerns.
 */
class SuratIzinProdiService
{
    use BuildsSuratIzinProdiIndex;
    use BuildsSuratIzinProdiDetail;
    use ManagesSuratIzinProdi;
}

<?php

namespace App\Services;

use App\Services\Concerns\BuildsPemberkasanAkhir;
use App\Services\Concerns\BuildsPemberkasanDetail;
use App\Services\Concerns\BuildsPemberkasanIndex;
use App\Services\Concerns\ScopesPemberkasanAdmin;

/**
 * Facade pemberkasan akhir/monitoring listing.
 * Implementasi di Concerns agar mudah di-maintain.
 */
class PemberkasanService
{
    use BuildsPemberkasanIndex;
    use BuildsPemberkasanDetail;
    use ScopesPemberkasanAdmin;
    use BuildsPemberkasanAkhir;
}

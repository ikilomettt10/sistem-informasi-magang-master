<?php

namespace App\Http\Controllers\Administrator\PendaftaranMagangMahasiswa;

use App\Http\Controllers\Controller;
use App\Models\JenisDokumen;
use App\Models\KelompokMagang;
use App\Models\Mahasiswa;
use App\Services\DokumenPendaftaranService;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DokumenPendaftaranController extends Controller
{
    public function __construct(private DokumenPendaftaranService $dokumenPendaftaranService)
    {
    }

    public function unduhDokumen(
        KelompokMagang $kelompokMagang,
        Mahasiswa $mahasiswa,
        JenisDokumen $jenisDokumen,
    ): Response {
        $this->dokumenPendaftaranService->ensureCanUnduhDokumen(
            $kelompokMagang,
            $mahasiswa,
            getInfoLogin(),
        );
        $this->dokumenPendaftaranService->ensureAdminProdiValidatedForUnduh(
            $mahasiswa,
            $jenisDokumen,
        );

        return $this->dokumenPendaftaranService->unduhDokumenPendaftaran(
            $kelompokMagang,
            $mahasiswa,
            $jenisDokumen,
        );
    }

    public function lihatDokumen(
        KelompokMagang $kelompokMagang,
        Mahasiswa $mahasiswa,
        JenisDokumen $jenisDokumen,
    ): BinaryFileResponse {
        $this->dokumenPendaftaranService->ensureCanUnduhDokumen(
            $kelompokMagang,
            $mahasiswa,
            getInfoLogin(),
        );

        return $this->dokumenPendaftaranService->lihatDokumenPemberkasan(
            $kelompokMagang,
            $mahasiswa,
            $jenisDokumen,
        );
    }
}

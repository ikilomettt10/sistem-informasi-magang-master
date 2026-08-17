<?php

namespace App\Http\Controllers\Administrator\DaftarPerusahaan;

use App\Http\Controllers\Controller;
use App\Models\Perusahaan;
use App\Services\PemberkasanPendaftaranService;
use App\Services\PerusahaanService;

class DaftarPerusahaanController extends Controller
{
    public function __construct(
        private PemberkasanPendaftaranService $pemberkasanPendaftaranService,
        private PerusahaanService $perusahaanService,
    ) {
    }

    public function index()
    {
        $this->authorize('viewDaftar', Perusahaan::class);

        $this->pemberkasanPendaftaranService->releaseExpiredSlots();

        $data = $this->perusahaanService->listForMahasiswa(getInfoLogin()->userable);

        return view('administrator.daftar-perusahaan.index', [
            'title' => 'Daftar Perusahaan',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Daftar Perusahaan', 'is_active' => true],
            ],
            'perusahaan' => $data['perusahaan'],
            'idProdiMahasiswa' => $data['idProdiMahasiswa'],
        ]);
    }

    public function show(Perusahaan $perusahaan)
    {
        $this->authorize('viewDaftar', Perusahaan::class);

        $this->pemberkasanPendaftaranService->releaseExpiredSlots();

        $data = $this->perusahaanService->detailForMahasiswa($perusahaan, getInfoLogin()->userable);

        return view('administrator.daftar-perusahaan.show', [
            'title' => 'Detail Perusahaan',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Daftar Perusahaan', 'url' => route('apps.daftar-perusahaan')],
                ['title' => 'Detail Perusahaan', 'is_active' => true],
            ],
            'perusahaan' => $data['perusahaan'],
            'idProdiMahasiswa' => $data['idProdiMahasiswa'],
            'sisaKuota' => $data['sisaKuota'],
            'totalKuota' => $data['totalKuota'],
            'mods' => 'daftar_perusahaan',
        ]);
    }
}

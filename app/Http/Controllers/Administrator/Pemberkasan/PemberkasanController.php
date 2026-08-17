<?php

namespace App\Http\Controllers\Administrator\Pemberkasan;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Services\PemberkasanService;
use Illuminate\Http\Request;

class PemberkasanController extends Controller
{
    public function __construct(protected PemberkasanService $pemberkasanService)
    {
    }

    public function index(Request $request)
    {
        $userable = getInfoLogin()->userable;

        if ($userable instanceof Mahasiswa) {
            return $this->renderDetail($userable);
        }

        $data = $this->pemberkasanService->listForIndex([
            'program_studi' => $request->program_studi,
            'periode' => $request->periode,
            'status' => $request->status,
        ]);

        return view('administrator.pemberkasan.index', [
            'title' => 'Pemberkasan',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Pemberkasan', 'is_active' => true],
            ],
            'mods' => ['mahasiswa', 'pemberkasan_export'],
            'mahasiswaList' => $data['mahasiswaList'],
            'prodi' => $data['prodi'],
            'periode' => $data['periode'],
            'kelompok' => $data['kelompok'],
            'canExport' => $data['canExport'],
            'exportJurusan' => $data['exportJurusan'],
            'exportProdi' => $data['exportProdi'],
            'isSuperAdminExport' => $data['isSuperAdminExport'],
        ]);
    }

    public function show(Mahasiswa $mahasiswa)
    {
        $this->pemberkasanService->assertCanViewMahasiswa($mahasiswa);

        return $this->renderDetail($mahasiswa, true);
    }

    protected function renderDetail(Mahasiswa $mahasiswa, bool $fromList = false)
    {
        $detail = $this->pemberkasanService->buildDetailData($mahasiswa);

        $breadcrumbs = [
            ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
        ];

        if ($fromList) {
            $breadcrumbs[] = ['title' => 'Pemberkasan', 'url' => route('apps.pemberkasan')];
            $breadcrumbs[] = ['title' => $mahasiswa->nama_mhs, 'is_active' => true];
        } else {
            $breadcrumbs[] = ['title' => 'Pemberkasan', 'is_active' => true];
        }

        return view('administrator.pemberkasan.index', [
            'title' => 'Pemberkasan',
            'breadcrumbs' => $breadcrumbs,
            'mods' => 'pemberkasan',
            'dataMagang' => $detail['dataMagang'],
            'magang' => $detail['magang'],
            'progressSteps' => $detail['progressSteps'],
            'doc' => $detail['doc'],
            'docAkhir' => $detail['docAkhir'],
            'detailMahasiswa' => $detail['detailMahasiswa'],
            'isMahasiswaView' => $detail['isMahasiswaView'],
            'verifierRole' => $detail['verifierRole'],
            'akhirContext' => $detail['akhirContext'],
            'uploadAkhirUrl' => route('apps.pemberkasan.upload-akhir', $mahasiswa),
            'ajukanAkhirUrl' => route('apps.pemberkasan.ajukan-akhir', $mahasiswa),
            'verifikasiAkhirUrl' => route('apps.pemberkasan.verifikasi-akhir', $mahasiswa),
        ]);
    }

    protected function assertMahasiswaOwner(Mahasiswa $mahasiswa): void
    {
        $this->pemberkasanService->assertMahasiswaOwner($mahasiswa);
    }

    protected function adminProdiJurusanId(): ?int
    {
        return $this->pemberkasanService->adminProdiJurusanId();
    }

    protected function resolveVerifierRole(): ?string
    {
        return $this->pemberkasanService->resolveVerifierRole();
    }
}

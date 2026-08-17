<?php

namespace App\Http\Controllers\Administrator\PersyaratanMagang;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\PersyaratanMagang;
use App\Services\PersyaratanMagangService;
use Illuminate\Http\Request;

class PersyaratanMagangController extends Controller
{
    public const PERSYARATAN_OPSIONAL = PersyaratanMagangService::PERSYARATAN_OPSIONAL;

    public const PERSYARATAN = PersyaratanMagangService::PERSYARATAN;

    public function __construct(private PersyaratanMagangService $persyaratanMagangService)
    {
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', PersyaratanMagang::class);

        $data = $this->persyaratanMagangService->listForIndex([
            'program_studi' => $request->program_studi,
            'periode' => $request->periode,
            'status' => $request->status,
        ]);

        return view('administrator.persyaratan-magang.index', [
            'title' => 'Persyaratan Magang',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Persyaratan Magang', 'is_active' => true],
            ],
            'mahasiswaList' => $data['mahasiswaList'],
            'prodi' => $data['prodi'],
            'periode' => $data['periode'],
        ]);
    }

    public function show(Mahasiswa $mahasiswa)
    {
        $this->authorize('viewAny', PersyaratanMagang::class);

        $data = $this->persyaratanMagangService->detailForShow($mahasiswa);

        return view('administrator.persyaratan-magang.index', [
            'title' => 'Persyaratan Magang',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Persyaratan Magang', 'url' => route('apps.persyaratan-magang')],
                ['title' => $mahasiswa->nama_mhs, 'is_active' => true],
            ],
            'mods' => 'persyaratan_magang',
            'detailMahasiswa' => $data['mahasiswa'],
            'semesterAkademik' => $data['semesterAkademik'],
            'persyaratanGroups' => $data['persyaratanGroups'],
            'persyaratanStatus' => $data['persyaratanStatus'],
        ]);
    }

    public function validasi(Request $request, Mahasiswa $mahasiswa)
    {
        $this->authorize('validate', PersyaratanMagang::class);

        $request->validate([
            'kode' => ['required', 'string', 'in:'.implode(',', $this->persyaratanMagangService->validKodes())],
        ]);

        $message = $this->persyaratanMagangService->toggleValidasi($mahasiswa, $request->kode);

        if ($request->expectsJson()) {
            return response()->json(['message' => $message]);
        }

        return redirect()
            ->route('apps.persyaratan-magang.show', $mahasiswa)
            ->with('success', $message);
    }
}

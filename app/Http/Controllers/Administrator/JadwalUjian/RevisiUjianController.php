<?php

namespace App\Http\Controllers\Administrator\JadwalUjian;

use App\Http\Controllers\Controller;
use App\Http\Requests\UjianMagang\RevisiUjianRequest;
use App\Models\RevisiUjian;
use App\Models\UjianMagang;
use App\Services\UjianMagangService;
use Illuminate\Http\Request;
use RuntimeException;

class RevisiUjianController extends Controller
{
    public function __construct(private UjianMagangService $ujianMagangService)
    {
    }

    public function index(UjianMagang $ujianMagang)
    {
        $this->authorize('view', $ujianMagang);

        return view('administrator.jadwal-ujian.revisi-ujian', $this->ujianMagangService->revisiIndexPayload($ujianMagang));
    }

    public function store(RevisiUjianRequest $request, UjianMagang $ujianMagang)
    {
        try {
            $this->ujianMagangService->storeRevisi($ujianMagang, $request->validated());
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => 'Revisi berhasil ditambahkan!']);
    }

    public function setujui(UjianMagang $ujianMagang, RevisiUjian $revisiUjian)
    {
        try {
            $result = $this->ujianMagangService->toggleSetujuiRevisi($ujianMagang, $revisiUjian);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => $result['message'], 'status' => $result['status']]);
    }

    public function destroy(UjianMagang $ujianMagang, RevisiUjian $revisiUjian)
    {
        try {
            $this->ujianMagangService->deleteRevisi($ujianMagang, $revisiUjian);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => 'Revisi berhasil dihapus!']);
    }

    public function publish(Request $request, UjianMagang $ujianMagang)
    {
        try {
            $this->ujianMagangService->publishRevisi($ujianMagang);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => 'Surat revisi berhasil dipublish!']);
    }

    public function unpublish(Request $request, UjianMagang $ujianMagang)
    {
        try {
            $this->ujianMagangService->unpublishRevisi($ujianMagang);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => 'Publish berhasil dibatalkan.']);
    }
}

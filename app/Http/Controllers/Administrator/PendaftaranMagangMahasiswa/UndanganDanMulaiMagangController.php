<?php

namespace App\Http\Controllers\Administrator\PendaftaranMagangMahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\PendaftaranMagangMahasiswa\PendaftaranMagangMahasiswaInviteRequest;
use App\Http\Requests\PendaftaranMagangMahasiswa\PendaftaranMagangMahasiswaSimpanMulaiRequest;
use App\Models\KelompokMagang;
use App\Models\UndanganKelompokMagang;
use App\Services\KelompokMagangService;
use App\Services\UndanganKelompokMagangService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

class UndanganDanMulaiMagangController extends Controller
{
    public function __construct(
        private UndanganKelompokMagangService $undanganKelompokService,
        private KelompokMagangService $kelompokMagangService,
    ) {}

    public function simpanMulaiMagang(PendaftaranMagangMahasiswaSimpanMulaiRequest $request, KelompokMagang $kelompokMagang): JsonResponse|RedirectResponse
    {
        $mahasiswa = $this->kelompokMagangService->resolveMahasiswa();

        if ($mahasiswa->id_kelompok_magang !== $kelompokMagang->id) {
            abort(403);
        }

        try {
            $payload = $this->undanganKelompokService->simpanMulaiMagang(
                $kelompokMagang,
                $mahasiswa,
                $request->mulai_magang
            );

            if ($request->expectsJson()) {
                return response()->json($payload);
            }

            return redirect()
                ->route('apps.pendaftaran-magang-mahasiswa.show', $kelompokMagang)
                ->with('success', $payload['message']);
        } catch (\Throwable $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function searchMahasiswa(Request $request, KelompokMagang $kelompokMagang): JsonResponse
    {
        $ketua = $this->kelompokMagangService->resolveMahasiswa();

        if ($ketua->id_kelompok_magang !== $kelompokMagang->id) {
            abort(403);
        }

        try {
            $target = $this->undanganKelompokService->searchMahasiswa(
                $kelompokMagang,
                $ketua,
                (string) $request->query('nim', '')
            );

            return response()->json([
                'mahasiswa' => [
                    'id' => $target->id,
                    'nim' => $target->nim,
                    'nama_mhs' => $target->nama_mhs,
                    'program_studi' => $target->programStudi?->nama ?? '-',
                ],
            ]);
        } catch (RuntimeException $e) {
            $status = in_array((int) $e->getCode(), [403, 404, 422], true)
                ? (int) $e->getCode()
                : 422;

            return response()->json(['message' => $e->getMessage()], $status);
        }
    }

    public function invite(PendaftaranMagangMahasiswaInviteRequest $request, KelompokMagang $kelompokMagang): JsonResponse|RedirectResponse
    {
        $ketua = $this->kelompokMagangService->resolveMahasiswa();

        if ($ketua->id_kelompok_magang !== $kelompokMagang->id) {
            abort(403);
        }

        try {
            $target = $this->undanganKelompokService->invite(
                $kelompokMagang,
                $ketua,
                $request->nim
            );

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Undangan berhasil dikirim ke '.$target->nama_mhs.'.',
                ]);
            }

            return redirect()
                ->route('apps.pendaftaran-magang-mahasiswa.show', $kelompokMagang)
                ->with('success', 'Undangan berhasil dikirim ke '.$target->nama_mhs.'.');
        } catch (\Throwable $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }

    public function terimaUndangan(UndanganKelompokMagang $undanganKelompokMagang): RedirectResponse
    {
        $mahasiswa = $this->kelompokMagangService->resolveMahasiswa();

        if (! isProfileMahasiswaComplete($mahasiswa)) {
            return redirect()
                ->route('apps.pendaftaran-magang-mahasiswa.undangan.show', $undanganKelompokMagang)
                ->with('error', 'Lengkapi profile Anda terlebih dahulu sebelum menerima undangan.')
                ->with('buka_modal_lengkapi_profile', true);
        }

        try {
            $namaKelompok = $this->undanganKelompokService->terimaUndangan($undanganKelompokMagang, $mahasiswa);

            return redirect()
                ->route('apps.pendaftaran-magang-mahasiswa', ['tab' => 'pendaftaran'])
                ->with('undangan_bergabung', $namaKelompok);
        } catch (\Throwable $e) {
            return redirect()
                ->route('apps.pendaftaran-magang-mahasiswa.undangan.show', $undanganKelompokMagang)
                ->with('error', $e->getMessage());
        }
    }

    public function tolakUndangan(Request $request, UndanganKelompokMagang $undanganKelompokMagang): RedirectResponse
    {
        $mahasiswa = $this->kelompokMagangService->resolveMahasiswa();

        try {
            $this->undanganKelompokService->tolakUndangan(
                $undanganKelompokMagang,
                $mahasiswa,
                (string) $request->input('alasan_penolakan', '')
            );

            return redirect()
                ->route('apps.pendaftaran-magang-mahasiswa', ['tab' => 'undangan'])
                ->with('info', 'Undangan kelompok Magang telah ditolak.');
        } catch (\Throwable $e) {
            return redirect()
                ->route('apps.pendaftaran-magang-mahasiswa.undangan.show', $undanganKelompokMagang)
                ->with('error', $e->getMessage());
        }
    }
}

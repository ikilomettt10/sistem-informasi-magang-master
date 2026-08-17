<?php

namespace App\Http\Controllers\Administrator\Pemberkasan;

use App\Http\Requests\Pemberkasan\PemberkasanAkhirUploadRequest;
use App\Http\Requests\Pemberkasan\PemberkasanAkhirVerifikasiRequest;
use App\Models\JenisDokumen;
use App\Models\Mahasiswa;
use App\Services\PemberkasanService;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class PemberkasanAkhirController extends PemberkasanController
{
    public function __construct(PemberkasanService $pemberkasanService)
    {
        parent::__construct($pemberkasanService);
    }

    public function uploadAkhir(PemberkasanAkhirUploadRequest $request, Mahasiswa $mahasiswa)
    {
        $this->assertMahasiswaOwner($mahasiswa);

        try {
            $this->pemberkasanService->uploadAkhir($mahasiswa, [
                'id_jenis_dokumen' => $request->integer('id_jenis_dokumen'),
                'link_url' => $request->validated('link_url'),
                'dokumen' => $request->file('dokumen'),
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Dokumen berhasil disimpan.',
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => $this->safeErrorMessage($e, 'Gagal menyimpan dokumen.'),
            ], 422);
        }
    }

    public function embedDokumenAkhir(Mahasiswa $mahasiswa, JenisDokumen $jenisDokumen)
    {
        $this->pemberkasanService->assertCanViewMahasiswa($mahasiswa);

        if ($jenisDokumen->isLink()) {
            $fileUrl = $this->pemberkasanService->resolveDokumenLinkUrl($mahasiswa, $jenisDokumen);

            return response()->view('administrator.pendaftaran-magang-administrator.embed-dokumen', [
                'fileUrl' => $fileUrl,
            ]);
        }

        return response()->view('administrator.pendaftaran-magang-administrator.embed-dokumen', [
            'fileUrl' => route('apps.pemberkasan.lihat-dokumen', [$mahasiswa, $jenisDokumen]),
        ]);
    }

    public function lihatDokumenAkhir(Mahasiswa $mahasiswa, JenisDokumen $jenisDokumen): BinaryFileResponse
    {
        $this->pemberkasanService->assertCanViewMahasiswa($mahasiswa);

        $file = $this->pemberkasanService->resolveDokumenFilePath($mahasiswa, $jenisDokumen);

        return response()->file($file['path'], [
            'Content-Disposition' => 'inline; filename="'.$file['filename'].'"',
        ]);
    }

    public function ajukanAkhir(Mahasiswa $mahasiswa)
    {
        $this->assertMahasiswaOwner($mahasiswa);

        try {
            $this->pemberkasanService->ajukanAkhir($mahasiswa);

            return response()->json([
                'status' => true,
                'message' => 'Pemberkasan akhir berhasil diajukan.',
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => $this->safeErrorMessage($e, 'Gagal mengajukan pemberkasan akhir.'),
            ], 422);
        }
    }

    public function verifikasiAkhir(PemberkasanAkhirVerifikasiRequest $request, Mahasiswa $mahasiswa)
    {
        $role = $this->pemberkasanService->assertCanVerify($mahasiswa);

        try {
            $this->pemberkasanService->verifikasiAkhir($mahasiswa, [
                'id_pemberkasan' => $request->integer('id_pemberkasan'),
                'status' => $request->validated('status'),
                'catatan' => $request->validated('catatan'),
            ], $role);

            return response()->json([
                'status' => true,
                'message' => 'Verifikasi dokumen berhasil disimpan.',
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => $this->safeErrorMessage($e, 'Gagal menyimpan verifikasi.'),
            ], 422);
        }
    }

    public function verifikasiSemuaAkhir(Mahasiswa $mahasiswa)
    {
        $role = $this->pemberkasanService->assertCanVerify($mahasiswa);

        try {
            $count = $this->pemberkasanService->verifikasiSemuaAkhir($mahasiswa, $role);

            return response()->json([
                'status' => true,
                'message' => "Berhasil memverifikasi {$count} berkas.",
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => $this->safeErrorMessage($e, 'Gagal memverifikasi semua berkas.'),
            ], 422);
        }
    }
}

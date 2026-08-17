<?php

namespace App\Http\Controllers\Administrator\PendaftaranMagangMahasiswa;

use App\Http\Controllers\Controller;
use App\Models\KelompokMagang;
use App\Models\Mahasiswa;
use App\Services\KelompokMagangService;
use App\Services\PemberkasanPendaftaranService;
use App\Services\PendaftaranMagangViewBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VerifikasiPemberkasanController extends Controller
{
    public function __construct(
        private PendaftaranMagangViewBuilder $viewBuilder,
        private KelompokMagangService $kelompokMagangService,
        private PemberkasanPendaftaranService $pemberkasanPendaftaranService,
    ) {}

    public function show(KelompokMagang $kelompokMagang)
    {
        $this->pemberkasanPendaftaranService->releaseExpiredSlots();

        $user = getInfoLogin();
        $isKoordinator = (bool) $user?->can('acc-pendaftaran-magang-mahasiswa');
        $mahasiswa = $user?->userable;

        if ($mahasiswa instanceof Mahasiswa) {
            $mahasiswa->refresh();

            if ($mahasiswa->id_kelompok_magang !== $kelompokMagang->id) {
                if (! $isKoordinator) {
                    if (! $mahasiswa->id_kelompok_magang) {
                        return redirect()
                            ->route('apps.pendaftaran-magang-mahasiswa')
                            ->with('info', 'Pendaftaran Magang telah berakhir karena melewati batas pemberkasan pendaftaran.');
                    }

                    abort(403);
                }
            }
        } elseif (! $isKoordinator) {
            abort(403);
        }

        $kelompokMagang->load([
            'perusahaan.perusahaanProdis.programStudi',
            'mahasiswas.programStudi',
            'mahasiswas.magang.pemberkasans',
            'undanganMenunggu.mahasiswa.programStudi',
            'periodeMagang',
            'mahasiswaKetua.programStudi',
        ]);

        if (! ($mahasiswa instanceof Mahasiswa) || $mahasiswa->id_kelompok_magang !== $kelompokMagang->id) {
            $mahasiswa = $kelompokMagang->mahasiswaKetua;

            if (! $mahasiswa) {
                abort(404);
            }
        }

        $mahasiswa->loadMissing(['magang.pemberkasans']);

        return view('administrator.pendaftaran-magang-mahasiswa.show', $this->viewBuilder->build(
            perusahaan: $kelompokMagang->perusahaan,
            mahasiswa: $mahasiswa,
            kelompok: $kelompokMagang,
            title: 'Pendaftaran Magang',
            activeBreadcrumb: 'Pendaftaran Magang',
            isKoordinatorReview: $isKoordinator
                && $kelompokMagang->status_pendaftaran_magang === KelompokMagang::STATUS_MENUNGGU_PERSETUJUAN,
        ));
    }

    public function showUndangan(\App\Models\UndanganKelompokMagang $undanganKelompokMagang)
    {
        $user = getInfoLogin();
        $mahasiswa = $user?->userable;

        if (! ($mahasiswa instanceof Mahasiswa)
            || (int) $undanganKelompokMagang->id_mahasiswa !== (int) $mahasiswa->id) {
            abort(403);
        }

        $undanganKelompokMagang->load([
            'kelompokMagang.perusahaan.perusahaanProdis.programStudi',
            'kelompokMagang.mahasiswas.programStudi',
            'kelompokMagang.mahasiswas.magang.pemberkasans',
            'kelompokMagang.undanganMenunggu.mahasiswa.programStudi',
            'kelompokMagang.periodeMagang',
            'kelompokMagang.mahasiswaKetua.programStudi',
            'pengirim',
        ]);

        $kelompok = $undanganKelompokMagang->kelompokMagang;
        if (! $kelompok || ! $kelompok->perusahaan) {
            abort(404);
        }

        $mahasiswa->loadMissing(['magang.pemberkasans']);

        $data = $this->viewBuilder->build(
            perusahaan: $kelompok->perusahaan,
            mahasiswa: $mahasiswa,
            kelompok: $kelompok,
            title: 'Undangan Kelompok Magang',
            activeBreadcrumb: 'Detail Undangan',
            isKoordinatorReview: false,
        );

        $statusUndangan = $undanganKelompokMagang->status === 'dibatalkan'
            ? 'ditolak'
            : $undanganKelompokMagang->status;
        $alasanPenolakan = $undanganKelompokMagang->alasan_penolakan;
        if ($undanganKelompokMagang->status === 'dibatalkan' && blank($alasanPenolakan)) {
            $alasanPenolakan = 'Sudah bergabung dengan kelompok lain';
        }

        $data['isUndanganDetail'] = true;
        $data['undangan'] = $undanganKelompokMagang;
        $data['statusUndangan'] = $statusUndangan;
        $data['alasanPenolakan'] = $alasanPenolakan;
        $data['canRespondUndangan'] = $undanganKelompokMagang->status === 'menunggu';
        $data['profileLengkap'] = isProfileMahasiswaComplete($mahasiswa);
        $data['terimaUndanganUrl'] = route('apps.pendaftaran-magang-mahasiswa.undangan.terima', $undanganKelompokMagang);
        $data['tolakUndanganUrl'] = route('apps.pendaftaran-magang-mahasiswa.undangan.tolak', $undanganKelompokMagang);
        $data['backUrl'] = route('apps.pendaftaran-magang-mahasiswa', ['tab' => 'undangan']);
        $data['canEditDataKelompok'] = false;
        $data['canEditMulaiMagang'] = false;
        $data['canEditRentangMagang'] = false;
        $data['showInviteAnggota'] = false;
        $data['canKirimUndanganAnggota'] = false;
        $data['canAjukanPendaftaran'] = false;
        $data['canAjukanPembatalan'] = false;
        $data['showDokumenSection'] = false;
        $data['canEditPemberkasan'] = false;
        $data['canEditPemberkasanTahap2'] = false;
        $data['canShowAjukanKelengkapanPemberkasan'] = false;
        $data['canShowAjukanPemberkasanTahap2'] = false;
        $data['pemberkasanTahap2Locked'] = false;
        $data['canAjukanKelengkapanPemberkasanTahap2'] = false;
        $data['canPlotDosenPembimbing'] = false;
        $data['canVerifikasiPemberkasan'] = false;
        $data['isKoordinatorReview'] = false;
        $data['isMagangMonitoring'] = false;
        $data['mods'] = 'pendaftaran_magang_mahasiswa';
        $data['breadcrumbs'] = [
            ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
            ['title' => 'Pendaftaran Magang', 'url' => route('apps.pendaftaran-magang-mahasiswa')],
            ['title' => 'Undangan Kelompok', 'url' => route('apps.pendaftaran-magang-mahasiswa', ['tab' => 'undangan'])],
            ['title' => 'Detail Undangan', 'is_active' => true],
        ];

        return view('administrator.pendaftaran-magang-mahasiswa.show', $data);
    }

    public function setujuiPendaftaran(Request $request, KelompokMagang $kelompokMagang): RedirectResponse
    {
        abort_unless(getInfoLogin()?->can('acc-pendaftaran-magang-mahasiswa'), 403);

        try {
            $this->kelompokMagangService->setujuiPendaftaran($kelompokMagang);

            return redirect()
                ->back()
                ->with('success', 'Pengajuan pendaftaran Magang berhasil disetujui.');
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }

    public function tolakPendaftaran(Request $request, KelompokMagang $kelompokMagang): RedirectResponse
    {
        abort_unless(getInfoLogin()?->can('reject-pendaftaran-magang-mahasiswa'), 403);

        try {
            $this->kelompokMagangService->tolakPengajuanPendaftaran(
                $kelompokMagang,
                $request->input('catatan')
            );

            return redirect()
                ->back()
                ->with('info', 'Pengajuan pendaftaran Magang telah ditolak.');
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }
}

<?php

namespace App\Services;

use App\Models\JenisDokumen;
use App\Models\KelompokMagang;
use App\Models\Mahasiswa;
use App\Models\PeriodeMagang;
use App\Models\Perusahaan;
use Illuminate\Support\Collection;

class PendaftaranMagangViewBuilder
{
    public function __construct(
        protected KelompokMagangService $kelompokMagangService,
        protected PemberkasanPendaftaranService $pemberkasanPendaftaranService,
        protected PlottingDospemService $plottingDospemService,
        protected PersyaratanMagangService $persyaratanMagangService,
        protected PengunduranAnggotaKelompokService $pengunduranAnggotaKelompokService,
    ) {}

    public function build(
        Perusahaan $perusahaan,
        Mahasiswa $mahasiswa,
        ?KelompokMagang $kelompok,
        string $title,
        string $activeBreadcrumb,
        bool $isKoordinatorReview = false,
        bool $isMagangMonitoring = false,
        bool $isPlottingDospem = false,
        bool $isKelompokMonitoring = false,
    ): array {
        $flags = compact(
            'isKoordinatorReview',
            'isMagangMonitoring',
            'isPlottingDospem',
            'isKelompokMonitoring'
        );

        $pembatalan = $this->resolvePembatalanContext($kelompok, $flags);
        $pemberkasan = $this->resolvePemberkasanContext($kelompok, $mahasiswa, $flags, $pembatalan);
        $anggota = $this->resolveAnggotaContext($kelompok, $mahasiswa, $flags, $pembatalan);
        $plotting = $this->resolvePlottingContext($kelompok, $flags);
        $pengunduran = $this->resolvePengunduranContext($kelompok, $mahasiswa, $flags);
        $dokumenAnggotaSections = $this->buildDokumenAnggotaSections(
            $kelompok,
            $mahasiswa,
            $flags,
            $pembatalan,
            $pemberkasan,
            $anggota
        );

        $docPendaftaran = JenisDokumen::dokumenTahap1Query()->get();
        if ($pemberkasan['faseTahap2Aktif']) {
            $docPendaftaran = $docPendaftaran->concat(JenisDokumen::dokumenTahap2Query()->get())->values();
        }

        $isPendaftaranDisetujui = $pemberkasan['isPendaftaranDisetujui'];
        $canEditDataKelompok = $anggota['canEditDataKelompok'];
        $canAjukanPendaftaran = ! $flags['isMagangMonitoring']
            && $canEditDataKelompok
            && $anggota['isKetua']
            && $anggota['isAnggotaLengkap']
            && $anggota['isMulaiMagangTersimpan'];

        return array_merge(
            [
                'title' => $title,
                'breadcrumbs' => $this->buildBreadcrumbs($flags['isMagangMonitoring'], $activeBreadcrumb),
                'perusahaan' => $perusahaan,
                'mahasiswa' => $mahasiswa,
                'kelompok' => $kelompok,
                'periode' => $kelompok?->periodeMagang ?? PeriodeMagang::where('is_active', 1)->first(),
                'docPendaftaran' => $docPendaftaran,
                'wajibProposal' => (bool) ($kelompok?->perusahaan?->wajib_proposal ?? $perusahaan?->wajib_proposal ?? false),
                'prodiKelompok' => $this->resolveProdiKelompok($kelompok, $mahasiswa),
                'isKoordinatorReview' => $flags['isKoordinatorReview'],
                'isMagangMonitoring' => $flags['isMagangMonitoring'],
                'isKelompokMonitoring' => $flags['isKelompokMonitoring'],
                'backUrl' => $flags['isMagangMonitoring']
                    ? route('apps.pendaftaran-magang-administrator')
                    : route('apps.pendaftaran-magang-mahasiswa'),
                'magangDurationDays' => KelompokMagangService::MAGANG_DURATION_DAYS,
                'minAnggotaKelompok' => $kelompok
                    ? $this->kelompokMagangService->minAnggotaKelompok($kelompok)
                    : KelompokMagangService::MIN_ANGGOTA_KELOMPOK,
                'maxAnggotaKelompok' => $kelompok
                    ? $this->kelompokMagangService->maxAnggotaKelompok($kelompok)
                    : KelompokMagangService::MAX_ANGGOTA_KELOMPOK,
                'canEditDataKelompok' => $canEditDataKelompok,
                'canAjukanPendaftaran' => $canAjukanPendaftaran,
                'showDokumenSection' => $isPendaftaranDisetujui,
                'showBatasPemberkasan' => (bool) ($kelompok?->slot_locked_until && $isPendaftaranDisetujui),
                'pemberkasanByDoc' => $mahasiswa->magang?->pemberkasans
                    ?->keyBy(fn ($pemberkasan) => (int) $pemberkasan->id_jenis_dokumen) ?? collect(),
                'dokumenAnggotaSections' => $dokumenAnggotaSections,
                'simpanMulaiMagangUrl' => $kelompok && ! $flags['isMagangMonitoring']
                    ? route('apps.pendaftaran-magang-mahasiswa.simpan-mulai-magang', $kelompok)
                    : null,
                'simpanRentangMagangUrl' => $kelompok && $flags['isMagangMonitoring'] && ! $flags['isPlottingDospem']
                    ? route('apps.pendaftaran-magang-administrator.simpan-rentang-magang', $kelompok)
                    : null,
                'mods' => $this->resolveMods(
                    $flags['isPlottingDospem'],
                    $flags['isMagangMonitoring'],
                    $flags['isKelompokMonitoring'],
                    (bool) $pengunduran['canAjukanPengunduran'] || $pengunduran['notifPengunduranUnread']->isNotEmpty(),
                ),
            ],
            $pemberkasan['view'],
            $anggota['view'],
            $plotting['view'],
            $pembatalan['view'],
            $pengunduran['view'],
        );
    }

    /**
     * @param  array{isKoordinatorReview: bool, isMagangMonitoring: bool, isPlottingDospem: bool, isKelompokMonitoring: bool}  $flags
     * @return array{isPembatalanMenunggu: bool, view: array<string, mixed>}
     */
    private function resolvePembatalanContext(?KelompokMagang $kelompok, array $flags): array
    {
        $pembatalanAktif = $kelompok?->pembatalanPendaftaranAktif;
        $isPembatalanMenunggu = ! $flags['isMagangMonitoring'] && (bool) $pembatalanAktif;

        return [
            'isPembatalanMenunggu' => $isPembatalanMenunggu,
            'view' => [
                'pembatalanAktif' => $pembatalanAktif,
                'isPembatalanMenunggu' => (bool) $isPembatalanMenunggu,
            ],
        ];
    }

    /**
     * @param  array{isKoordinatorReview: bool, isMagangMonitoring: bool, isPlottingDospem: bool, isKelompokMonitoring: bool}  $flags
     * @param  array{isPembatalanMenunggu: bool, view: array<string, mixed>}  $pembatalan
     * @return array{
     *     isPendaftaranDisetujui: bool,
     *     faseTahap2Aktif: bool,
     *     canEditPemberkasanTahap2: bool,
     *     pemberkasanLocked: bool,
     *     canVerifikasiPemberkasan: bool,
     *     view: array<string, mixed>
     * }
     */
    private function resolvePemberkasanContext(
        ?KelompokMagang $kelompok,
        Mahasiswa $mahasiswa,
        array $flags,
        array $pembatalan
    ): array {
        $isMagangMonitoring = $flags['isMagangMonitoring'];
        $isPembatalanMenunggu = $pembatalan['isPembatalanMenunggu'];

        $isPendaftaranDisetujui = $kelompok
            ? $this->kelompokMagangService->isPendaftaranDisetujui($kelompok)
            : false;

        $pemberkasanComplete = $kelompok
            ? $this->pemberkasanPendaftaranService->isPendaftaranPemberkasanComplete($kelompok)
            : false;

        $pemberkasanLocked = $kelompok
            ? $this->pemberkasanPendaftaranService->isPemberkasanPendaftaranLocked($kelompok)
            : false;

        $canEditPemberkasan = ! $isMagangMonitoring
            && ! $isPembatalanMenunggu
            && $kelompok
            && $isPendaftaranDisetujui
            && ! $pemberkasanLocked;

        $faseTahap2Aktif = $kelompok
            && ($kelompok->status_pemberkasan_pendaftaran ?? KelompokMagang::PEMBERKASAN_BELUM)
                === KelompokMagang::PEMBERKASAN_DISETUJUI;

        $statusPemberkasanTahap2 = $kelompok?->status_pemberkasan_tahap_2 ?? KelompokMagang::PEMBERKASAN_TAHAP_2_BELUM;
        $pemberkasanTahap2Locked = $kelompok
            ? $this->pemberkasanPendaftaranService->isPemberkasanTahap2Locked($kelompok)
            : false;

        $canEditPemberkasanTahap2 = ! $isMagangMonitoring
            && ! $isPembatalanMenunggu
            && $kelompok
            && $isPendaftaranDisetujui
            && $faseTahap2Aktif
            && ! $pemberkasanTahap2Locked;

        $canAjukanKelengkapanPemberkasan = ! $isMagangMonitoring && ! $isPembatalanMenunggu && $kelompok
            ? $this->pemberkasanPendaftaranService->canAjukanKelengkapanPemberkasan($kelompok, $mahasiswa)
            : false;

        $canAjukanKelengkapanPemberkasanTahap2 = ! $isMagangMonitoring && ! $isPembatalanMenunggu && $kelompok
            ? $this->pemberkasanPendaftaranService->canAjukanKelengkapanPemberkasanTahap2($kelompok, $mahasiswa)
            : false;

        $statusPemberkasan = $kelompok?->status_pemberkasan_pendaftaran ?? KelompokMagang::PEMBERKASAN_BELUM;
        $isKetua = $kelompok
            ? $this->kelompokMagangService->isKetua($kelompok, $mahasiswa)
            : true;

        $canShowAjukanKelengkapanPemberkasan = ! $isMagangMonitoring
            && ! $isPembatalanMenunggu
            && $kelompok
            && $isPendaftaranDisetujui
            && $isKetua
            && in_array($statusPemberkasan, [KelompokMagang::PEMBERKASAN_BELUM, KelompokMagang::PEMBERKASAN_REVISI], true);

        $canShowAjukanPemberkasanTahap2 = ! $isMagangMonitoring
            && ! $isPembatalanMenunggu
            && $kelompok
            && $isPendaftaranDisetujui
            && $faseTahap2Aktif
            && $isKetua
            && in_array($statusPemberkasanTahap2, [
                KelompokMagang::PEMBERKASAN_TAHAP_2_BELUM,
                KelompokMagang::PEMBERKASAN_TAHAP_2_REVISI,
            ], true);

        $canVerifikasiPemberkasan = $isMagangMonitoring
            && ! $flags['isKelompokMonitoring']
            && $kelompok
            && getInfoLogin()?->can('acc-pendaftaran-magang-mahasiswa')
            && $this->pemberkasanPendaftaranService->canVerifikasiPemberkasan($kelompok);

        $canVerifikasiDokumenTahap1 = $canVerifikasiPemberkasan
            && $this->pemberkasanPendaftaranService->canVerifikasiDokumenTahap1($kelompok);

        $canVerifikasiDokumenTahap2 = $canVerifikasiPemberkasan
            && $this->pemberkasanPendaftaranService->canVerifikasiDokumenTahap2($kelompok);

        $tahapVerifikasiAktif = ($canVerifikasiPemberkasan && $kelompok)
            ? $this->pemberkasanPendaftaranService->resolveTahapVerifikasiAktif($kelompok)
            : null;

        $canKoreksiVerifikasiTahap1 = $canVerifikasiPemberkasan
            && $tahapVerifikasiAktif === JenisDokumen::TAHAP_1;

        $canKoreksiVerifikasiTahap2 = $canVerifikasiPemberkasan
            && $tahapVerifikasiAktif === JenisDokumen::TAHAP_2;

        $canTampilkanVerifikasiSemuaBerkas = $canKoreksiVerifikasiTahap1 || $canKoreksiVerifikasiTahap2;

        $showSimpanTahap1 = $isMagangMonitoring
            && ! $flags['isPlottingDospem']
            && ! $flags['isKelompokMonitoring']
            && (bool) $kelompok
            && (bool) $canVerifikasiDokumenTahap1;

        $showSimpanTahap2 = $isMagangMonitoring
            && ! $flags['isPlottingDospem']
            && ! $flags['isKelompokMonitoring']
            && (bool) $kelompok
            && (bool) $canVerifikasiDokumenTahap2;

        return [
            'isPendaftaranDisetujui' => $isPendaftaranDisetujui,
            'faseTahap2Aktif' => (bool) $faseTahap2Aktif,
            'canEditPemberkasanTahap2' => (bool) $canEditPemberkasanTahap2,
            'pemberkasanLocked' => $pemberkasanLocked,
            'canVerifikasiPemberkasan' => (bool) $canVerifikasiPemberkasan,
            'view' => [
                'faseTahap2Aktif' => (bool) $faseTahap2Aktif,
                'canEditPemberkasanTahap2' => (bool) $canEditPemberkasanTahap2,
                'canEditPemberkasan' => $canEditPemberkasan,
                'pemberkasanComplete' => $pemberkasanComplete,
                'pemberkasanLocked' => $pemberkasanLocked,
                'pemberkasanTahap2Locked' => $pemberkasanTahap2Locked,
                'canAjukanKelengkapanPemberkasan' => $canAjukanKelengkapanPemberkasan,
                'canAjukanKelengkapanPemberkasanTahap2' => $canAjukanKelengkapanPemberkasanTahap2,
                'canShowAjukanKelengkapanPemberkasan' => $canShowAjukanKelengkapanPemberkasan,
                'canShowAjukanPemberkasanTahap2' => $canShowAjukanPemberkasanTahap2,
                'canVerifikasiPemberkasan' => $canVerifikasiPemberkasan,
                'canVerifikasiDokumenTahap1' => $canVerifikasiDokumenTahap1 ?? false,
                'canVerifikasiDokumenTahap2' => $canVerifikasiDokumenTahap2 ?? false,
                'canKoreksiVerifikasiTahap1' => $canKoreksiVerifikasiTahap1,
                'canKoreksiVerifikasiTahap2' => $canKoreksiVerifikasiTahap2,
                'canTampilkanVerifikasiSemuaBerkas' => $canTampilkanVerifikasiSemuaBerkas,
                'ajukanKelengkapanPemberkasanUrl' => $kelompok && ! $isMagangMonitoring
                    ? route('apps.pendaftaran-magang-mahasiswa.ajukan-pemberkasan', $kelompok)
                    : null,
                'simpanVerifikasiPemberkasanUrl' => $kelompok && $canVerifikasiPemberkasan
                    ? route('apps.pendaftaran-magang-administrator.simpan-verifikasi-pemberkasan', $kelompok)
                    : null,
                'showSimpanTahap1' => $showSimpanTahap1,
                'simpanTahap1Url' => $showSimpanTahap1 && $kelompok
                    ? route('apps.pendaftaran-magang-administrator.simpan-tahap-1', $kelompok)
                    : null,
                'showSimpanTahap2' => $showSimpanTahap2,
                'simpanTahap2Url' => $showSimpanTahap2 && $kelompok
                    ? route('apps.pendaftaran-magang-administrator.simpan-tahap-2', $kelompok)
                    : null,
            ],
        ];
    }

    /**
     * @param  array{isKoordinatorReview: bool, isMagangMonitoring: bool, isPlottingDospem: bool, isKelompokMonitoring: bool}  $flags
     * @param  array{isPembatalanMenunggu: bool, view: array<string, mixed>}  $pembatalan
     * @return array{
     *     canEditDataKelompok: bool,
     *     isKetua: bool,
     *     isAnggotaLengkap: bool,
     *     isMulaiMagangTersimpan: bool,
     *     view: array<string, mixed>
     * }
     */
    private function resolveAnggotaContext(
        ?KelompokMagang $kelompok,
        Mahasiswa $mahasiswa,
        array $flags,
        array $pembatalan
    ): array {
        $isMagangMonitoring = $flags['isMagangMonitoring'];
        $isPembatalanMenunggu = $pembatalan['isPembatalanMenunggu'];

        $canEditDataKelompok = ! $isMagangMonitoring && ! $isPembatalanMenunggu && $kelompok
            ? $this->kelompokMagangService->canEditDataKelompok($kelompok)
            : false;

        $jumlahAnggota = $kelompok
            ? $this->kelompokMagangService->countAnggotaAktif($kelompok)
            : 1;
        $isAnggotaLengkap = $kelompok
            ? $this->kelompokMagangService->isKelompokAnggotaLengkap($kelompok)
            : false;
        $isKetua = $kelompok
            ? $this->kelompokMagangService->isKetua($kelompok, $mahasiswa)
            : true;
        $jumlahUndanganMenunggu = $kelompok
            ? $this->kelompokMagangService->countUndanganMenunggu($kelompok)
            : 0;
        $jumlahSlotTerpakai = $kelompok
            ? $this->kelompokMagangService->countSlotKelompokTerpakai($kelompok)
            : 1;
        $isKuotaKelompokPenuh = $kelompok
            ? $this->kelompokMagangService->isKelompokKuotaPenuh($kelompok)
            : false;
        $isKelompokIndividu = $kelompok
            ? $this->kelompokMagangService->isKelompokIndividu($kelompok)
            : false;
        $showInviteAnggota = ! $isMagangMonitoring && $canEditDataKelompok && $isKetua && (bool) $kelompok
            && ! $isKelompokIndividu;
        $isMulaiMagangTersimpan = $kelompok
            ? $this->kelompokMagangService->hasMulaiMagangTersimpan($kelompok)
            : false;
        $canKirimUndanganAnggota = ! $isMagangMonitoring && $kelompok && $showInviteAnggota
            ? $this->kelompokMagangService->canKirimUndanganAnggota($kelompok)
            : false;
        $canEditMulaiMagang = ! $isMagangMonitoring && $canEditDataKelompok && $isKetua;

        $isPendaftaranDisetujui = $kelompok
            ? $this->kelompokMagangService->isPendaftaranDisetujui($kelompok)
            : false;

        $canEditRentangMagang = $isMagangMonitoring
            && ! $flags['isPlottingDospem']
            && ! $flags['isKelompokMonitoring']
            && $kelompok
            && $kelompok->status === 'pengajuan'
            && getInfoLogin()?->can('read-pendaftaran-magang-administrator')
            && ! $isPendaftaranDisetujui;

        return [
            'canEditDataKelompok' => $canEditDataKelompok,
            'isKetua' => $isKetua,
            'isAnggotaLengkap' => $isAnggotaLengkap,
            'isMulaiMagangTersimpan' => $isMulaiMagangTersimpan,
            'view' => [
                'isKelompokIndividu' => $isKelompokIndividu,
                'jumlahAnggota' => $jumlahAnggota,
                'jumlahUndanganMenunggu' => $jumlahUndanganMenunggu,
                'jumlahSlotTerpakai' => $jumlahSlotTerpakai,
                'isAnggotaLengkap' => $isAnggotaLengkap,
                'isKuotaKelompokPenuh' => $isKuotaKelompokPenuh,
                'isKetua' => $isKetua,
                'showInviteAnggota' => $showInviteAnggota,
                'canKirimUndanganAnggota' => $canKirimUndanganAnggota,
                'isMulaiMagangTersimpan' => $isMulaiMagangTersimpan,
                'canEditMulaiMagang' => $canEditMulaiMagang,
                'canEditRentangMagang' => $canEditRentangMagang,
            ],
        ];
    }

    /**
     * @param  array{isKoordinatorReview: bool, isMagangMonitoring: bool, isPlottingDospem: bool, isKelompokMonitoring: bool}  $flags
     * @return array{view: array<string, mixed>}
     */
    private function resolvePlottingContext(?KelompokMagang $kelompok, array $flags): array
    {
        $isPlottingDospem = $flags['isPlottingDospem'];

        $canPlotDosenPembimbing = $isPlottingDospem
            && $kelompok
            && getInfoLogin()?->can('update-plotting-dospem')
            && $this->plottingDospemService->canAssignDosenPembimbing($kelompok);

        $opsiDosenPembimbing = $canPlotDosenPembimbing
            ? $this->plottingDospemService->buildOpsiDosenPembimbing($kelompok)
            : [];

        $canPublikasikanPlotting = $isPlottingDospem
            && $kelompok
            && getInfoLogin()?->can('publish-plotting-dospem')
            && $this->plottingDospemService->canPublikasikanPlotting($kelompok);

        $isPlottingSudahTerplot = (bool) $kelompok?->id_dosen;
        $isPlottingDipublikasikan = (bool) $kelompok?->isPlottingDipublikasikan();

        return [
            'view' => [
                'canPlotDosenPembimbing' => $canPlotDosenPembimbing ?? false,
                'canPublikasikanPlotting' => $canPublikasikanPlotting ?? false,
                'isPlottingDospem' => $isPlottingDospem,
                'isPlottingSudahTerplot' => $isPlottingSudahTerplot,
                'isPlottingDipublikasikan' => $isPlottingDipublikasikan,
                'opsiDosenPembimbing' => $opsiDosenPembimbing,
                'plottingDosenUrl' => $kelompok && $canPlotDosenPembimbing
                    ? route('apps.plotting-dospem.plotting', $kelompok)
                    : null,
                'publikasikanPlottingUrl' => $kelompok && $canPublikasikanPlotting
                    ? route('apps.plotting-dospem.publikasikan', $kelompok)
                    : null,
                'plottingDosenButtonLabel' => $isPlottingSudahTerplot
                    ? 'Edit Plotting Dosen Pembimbing'
                    : 'Plotting Dosen Pembimbing',
            ],
        ];
    }

    /**
     * @param  array{isKoordinatorReview: bool, isMagangMonitoring: bool, isPlottingDospem: bool, isKelompokMonitoring: bool}  $flags
     * @return array{
     *     canAjukanPengunduran: bool,
     *     notifPengunduranUnread: Collection,
     *     view: array<string, mixed>
     * }
     */
    private function resolvePengunduranContext(
        ?KelompokMagang $kelompok,
        Mahasiswa $mahasiswa,
        array $flags
    ): array {
        $isMagangMonitoring = $flags['isMagangMonitoring'];
        $isKoordinatorReview = $flags['isKoordinatorReview'];

        $canAjukanPembatalan = ! $isMagangMonitoring
            && ! $isKoordinatorReview
            && $kelompok
            && getInfoLogin()?->can('create-pembatalan-pendaftaran')
            && $this->kelompokMagangService->canAjukanPembatalanPendaftaran($kelompok, $mahasiswa)
            && ! $this->pengunduranAnggotaKelompokService->pengajuanAktifUntukMahasiswa($mahasiswa->id);

        $pengunduranAktif = $kelompok
            ? $this->pengunduranAnggotaKelompokService->pengajuanAktifUntukMahasiswa($mahasiswa->id)
            : null;
        $isPengunduranMenunggu = ! $isMagangMonitoring && (bool) $pengunduranAktif;

        $canAjukanPengunduran = ! $isMagangMonitoring
            && ! $isKoordinatorReview
            && $kelompok
            && getInfoLogin()?->can('create-pengunduran-anggota')
            && $this->pengunduranAnggotaKelompokService->canAjukan($mahasiswa, $kelompok);

        $notifPengunduranUnread = ! $isMagangMonitoring && ! $isKoordinatorReview
            ? $this->pengunduranAnggotaKelompokService->unreadForMahasiswa($mahasiswa)
            : collect();

        return [
            'canAjukanPengunduran' => (bool) $canAjukanPengunduran,
            'notifPengunduranUnread' => $notifPengunduranUnread,
            'view' => [
                'canAjukanPembatalan' => (bool) $canAjukanPembatalan,
                'ajukanPembatalanUrl' => $kelompok && $canAjukanPembatalan
                    ? route('apps.pembatalan-pendaftaran.store', $kelompok)
                    : null,
                'canAjukanPengunduran' => (bool) $canAjukanPengunduran,
                'pengunduranAktif' => $pengunduranAktif,
                'isPengunduranMenunggu' => (bool) $isPengunduranMenunggu,
                'ajukanPengunduranUrl' => $kelompok && $canAjukanPengunduran
                    ? route('apps.pengunduran-anggota.ajukan', $kelompok)
                    : null,
                'unduhTemplatePengunduranUrl' => $kelompok && $canAjukanPengunduran
                    ? route('apps.pengunduran-anggota.unduh-template-frmg050', $kelompok)
                    : null,
                'notifPengunduranUnread' => $notifPengunduranUnread,
            ],
        ];
    }

    /**
     * @param  array{isKoordinatorReview: bool, isMagangMonitoring: bool, isPlottingDospem: bool, isKelompokMonitoring: bool}  $flags
     * @param  array{isPembatalanMenunggu: bool, view: array<string, mixed>}  $pembatalan
     * @param  array{isPendaftaranDisetujui: bool, faseTahap2Aktif: bool, canEditPemberkasanTahap2: bool, pemberkasanLocked: bool, canVerifikasiPemberkasan: bool, view: array<string, mixed>}  $pemberkasan
     * @param  array{canEditDataKelompok: bool, isKetua: bool, isAnggotaLengkap: bool, isMulaiMagangTersimpan: bool, view: array<string, mixed>}  $anggota
     */
    private function buildDokumenAnggotaSections(
        ?KelompokMagang $kelompok,
        Mahasiswa $mahasiswa,
        array $flags,
        array $pembatalan,
        array $pemberkasan,
        array $anggota
    ): Collection {
        if (! $kelompok || ! $pemberkasan['isPendaftaranDisetujui']) {
            return collect();
        }

        $kelompok->loadMissing([
            'mahasiswas.magang.pemberkasans',
            'mahasiswaKetua',
        ]);

        $isKetua = $anggota['isKetua'];
        $isMagangMonitoring = $flags['isMagangMonitoring'];
        $isPembatalanMenunggu = $pembatalan['isPembatalanMenunggu'];
        $isPendaftaranDisetujui = $pemberkasan['isPendaftaranDisetujui'];
        $pemberkasanLocked = $pemberkasan['pemberkasanLocked'];
        $faseTahap2Aktif = $pemberkasan['faseTahap2Aktif'];
        $canEditPemberkasanTahap2 = $pemberkasan['canEditPemberkasanTahap2'];

        $members = ($isKetua || $isMagangMonitoring)
            ? $kelompok->mahasiswas
                ->sortBy(fn (Mahasiswa $member) => (int) $member->id === (int) $kelompok->id_mahasiswa_ketua ? 0 : 1)
                ->values()
            : $kelompok->mahasiswas->where('id', $mahasiswa->id)->values();

        return $members->map(function (Mahasiswa $member) use (
            $kelompok,
            $mahasiswa,
            $isMagangMonitoring,
            $isPembatalanMenunggu,
            $isPendaftaranDisetujui,
            $pemberkasanLocked,
            $faseTahap2Aktif,
            $canEditPemberkasanTahap2,
        ) {
            $isOwn = (int) $member->id === (int) $mahasiswa->id;
            $progress = $this->pemberkasanPendaftaranService->getMemberPemberkasanPendaftaranProgress($member);
            $member->loadMissing('persyaratanMagangs');

            return [
                'mahasiswa' => $member,
                'nama' => $member->nama_mhs,
                'jabatan' => kelompokMagangKeanggotaanLabel($member->id, $kelompok, $kelompok->mahasiswaKetua),
                'pemberkasanByDoc' => $member->magang?->pemberkasans
                    ?->keyBy(fn ($item) => (int) $item->id_jenis_dokumen) ?? collect(),
                'canEditPemberkasan' => $isPendaftaranDisetujui
                    && ! $isMagangMonitoring
                    && ! $isPembatalanMenunggu
                    && $isOwn
                    && ! $pemberkasanLocked,
                'canEditPemberkasanTahap2' => $canEditPemberkasanTahap2 && $isOwn,
                'faseTahap2Aktif' => $faseTahap2Aktif,
                'isComplete' => $progress['is_complete'],
                'progress' => $progress,
                'adminProdiFrMg003Validated' => $this->persyaratanMagangService->isGroupValidated($member, 'fr_mg_003'),
                'adminProdiFrMg005Validated' => $this->persyaratanMagangService->isGroupValidated($member, 'fr_mg_005'),
            ];
        });
    }

    private function resolveProdiKelompok(?KelompokMagang $kelompok, Mahasiswa $mahasiswa): string
    {
        $prodiKelompok = $kelompok
            ? $kelompok->mahasiswas
                ->map(fn (Mahasiswa $member) => $member->programStudi?->nama)
                ->filter()
                ->unique()
                ->implode(', ')
            : ($mahasiswa->programStudi?->nama ?? '-');

        return $prodiKelompok ?: '-';
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildBreadcrumbs(bool $isMagangMonitoring, string $activeBreadcrumb): array
    {
        if ($isMagangMonitoring) {
            return [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Monitoring Magang', 'url' => 'javascript:void(0);'],
                ['title' => 'Pendaftaran Magang', 'url' => route('apps.pendaftaran-magang-administrator')],
                ['title' => $activeBreadcrumb, 'is_active' => true],
            ];
        }

        return [
            ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
            ['title' => 'Pendaftaran Magang', 'url' => route('apps.pendaftaran-magang-mahasiswa')],
            ['title' => $activeBreadcrumb, 'is_active' => true],
        ];
    }

    /**
     * @return string|array<int, string>
     */
    private function resolveMods(
        bool $isPlottingDospem,
        bool $isMagangMonitoring,
        bool $isKelompokMonitoring,
        bool $canAjukanPengunduran,
    ): string|array {
        if ($isPlottingDospem) {
            return 'plotting_dospem';
        }

        if ($isKelompokMonitoring) {
            return 'pendaftaran_magang_administrator';
        }

        if ($isMagangMonitoring) {
            return 'pendaftaran_magang_administrator';
        }

        return $canAjukanPengunduran
            ? ['pendaftaran_magang_mahasiswa', 'pengunduran_anggota']
            : 'pendaftaran_magang_mahasiswa';
    }
}

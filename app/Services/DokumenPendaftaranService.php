<?php

namespace App\Services;

use App\Models\JenisDokumen;
use App\Models\KelompokMagang;
use App\Models\Mahasiswa;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Response;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DokumenPendaftaranService
{
    public function __construct(
        private KelompokMagangService $kelompokMagangService,
        private PersyaratanMagangService $persyaratanMagangService,
    ) {
    }

    public function resolveKodeDokumen(JenisDokumen $jenisDokumen): ?string
    {
        if (preg_match('/FR-MG-003/i', $jenisDokumen->nama)) {
            return 'FR-MG-003';
        }

        if (preg_match('/FR-MG-004/i', $jenisDokumen->nama)) {
            return 'FR-MG-004';
        }

        if (preg_match('/FR-MG-005/i', $jenisDokumen->nama)) {
            return 'FR-MG-005';
        }

        return null;
    }

    public function supportsUnduhPdf(JenisDokumen $jenisDokumen): bool
    {
        return $this->resolveKodeDokumen($jenisDokumen) !== null;
    }

    public function ensureCanUnduhDokumen(KelompokMagang $kelompok, Mahasiswa $mahasiswa, User $user): void
    {
        if ((int) $mahasiswa->id_kelompok_magang !== (int) $kelompok->id) {
            abort(404);
        }

        if (! $this->kelompokMagangService->isPendaftaranDisetujui($kelompok)) {
            abort(403, 'Dokumen belum dapat diunduh. Tunggu persetujuan Koordinator Magang.');
        }

        $userable = $user->userable;

        if ($userable instanceof Mahasiswa) {
            if ((int) $userable->id === (int) $mahasiswa->id) {
                return;
            }

            if ($this->kelompokMagangService->isKetua($kelompok, $userable)) {
                return;
            }

            abort(403);
        }

        if ($user->can('read-pendaftaran-magang-mahasiswa')) {
            return;
        }

        abort(403);
    }

    public function ensureAdminProdiValidatedForUnduh(Mahasiswa $mahasiswa, JenisDokumen $jenisDokumen): void
    {
        $gate = $this->persyaratanMagangService->resolveAdminProdiGateForDokumen(
            $mahasiswa,
            (string) $jenisDokumen->nama
        );

        if ($gate && $gate['requires_admin_prodi'] && ! $gate['validated']) {
            abort(403, 'Silahkan menghadap ke Admin Prodi untuk memvalidasi persyaratan pendaftaran');
        }
    }

    public function unduhDokumenPendaftaran(
        KelompokMagang $kelompok,
        Mahasiswa $mahasiswa,
        JenisDokumen $jenisDokumen,
    ): Response {
        $kode = $this->resolveKodeDokumen($jenisDokumen);

        if (! $kode) {
            throw new RuntimeException('Template unduhan untuk jenis dokumen ini belum tersedia.');
        }

        $kelompok->loadMissing(['periodeMagang', 'perusahaan', 'dosen']);
        $mahasiswa->loadMissing(['programStudi']);

        return match ($kode) {
            'FR-MG-003' => $this->streamFrMg003($kelompok, $mahasiswa),
            'FR-MG-004' => $this->streamFrMg004($kelompok, $mahasiswa),
            'FR-MG-005' => $this->streamFrMg005($kelompok, $mahasiswa),
            default => throw new RuntimeException('Template unduhan untuk jenis dokumen ini belum tersedia.'),
        };
    }

    public function lihatDokumenPemberkasan(
        KelompokMagang $kelompok,
        Mahasiswa $mahasiswa,
        JenisDokumen $jenisDokumen,
    ): BinaryFileResponse {
        $mahasiswa->loadMissing('magang.pemberkasans');

        $pemberkasan = $mahasiswa->magang?->pemberkasans
            ?->firstWhere('id_jenis_dokumen', $jenisDokumen->id);

        if (! $pemberkasan) {
            abort(404, 'Dokumen belum diunggah.');
        }

        $path = public_path('storage/files/pemberkasan/'.$pemberkasan->nama_file);

        if (! is_file($path)) {
            abort(404, 'Berkas dokumen tidak ditemukan.');
        }

        return response()->file($path, [
            'Content-Disposition' => 'inline; filename="'.$pemberkasan->nama_file.'"',
        ]);
    }

    private function buildSemesterAkademik(KelompokMagang $kelompok, Mahasiswa $mahasiswa): string
    {
        $periode = $kelompok->periodeMagang;
        $tahunAkademik = null;

        if ($periode?->nama && preg_match('/(\d{4}\/\d{4})/', $periode->nama, $matches)) {
            $tahunAkademik = 'Tahun Akademik '.$matches[1];
        }

        return trim(collect([
            $mahasiswa->semester,
            $tahunAkademik ?: $periode?->nama,
        ])->filter()->implode(' / ')) ?: '-';
    }

    private function formatWaktuMagang(KelompokMagang $kelompok): string
    {
        if ($kelompok->mulai_magang && $kelompok->akhir_magang) {
            return $this->formatRentangTanggal($kelompok->mulai_magang, $kelompok->akhir_magang);
        }

        $periode = $kelompok->periodeMagang;

        if ($periode?->mulai_magang && $periode?->akhir_magang) {
            return $this->formatRentangTanggal($periode->mulai_magang, $periode->akhir_magang);
        }

        return '-';
    }

    private function formatRentangTanggal(mixed $mulai, mixed $akhir): string
    {
        $mulaiFormatted = Carbon::parse($mulai)->locale('id')->translatedFormat('d F Y');
        $akhirFormatted = Carbon::parse($akhir)->locale('id')->translatedFormat('d F Y');

        return "{$mulaiFormatted} - {$akhirFormatted}";
    }

    private function streamFrMg003(KelompokMagang $kelompok, Mahasiswa $mahasiswa): Response
    {
        $data = [
            'mahasiswa' => $mahasiswa,
            'programStudi' => $mahasiswa->programStudi?->nama ?? '-',
            'semesterAkademik' => $this->buildSemesterAkademik($kelompok, $mahasiswa),
            'alamat' => $mahasiswa->alamat ?: '-',
            'tanggalCetak' => Carbon::now()->locale('id')->translatedFormat('d F Y'),
            'koordinatorNama' => getSetting('app_koordinator_magang_nama') ?: 'Furiansyah Dipraja, S.T., M.Kom.',
            'koordinatorNip' => getSetting('app_koordinator_magang_nip') ?: '199408122024061002',
            'persyaratanValidated' => $mahasiswa->persyaratanMagangs()->pluck('kode')->all(),
        ];

        $pdf = Pdf::loadView('administrator.surat-template.fr-mg-003', $data);
        $pdf->setPaper('A4', 'portrait');

        $filename = 'FR-MG-003-'.$mahasiswa->nim.'.pdf';

        return $pdf->stream($filename);
    }

    private function streamFrMg004(KelompokMagang $kelompok, Mahasiswa $mahasiswa): Response
    {
        $alamat = $mahasiswa->alamat ?: '-';

        $data = [
            'mahasiswa' => $mahasiswa,
            'programStudi' => $mahasiswa->programStudi?->nama ?? '-',
            'semesterAkademik' => $this->buildSemesterAkademik($kelompok, $mahasiswa),
            'alamatBanyuwangi' => $alamat,
            'nomorPonsel' => $mahasiswa->telp ?: '-',
            'alamatAsal' => $alamat,
            'nomorPonselWali' => $mahasiswa->telp_dosen_wali ?: '-',
            'dosenPembimbing' => $mahasiswa->dosen_wali ?: '-',
            'lokasiMagang' => $kelompok->perusahaan?->nama_perusahaan ?? '-',
            'waktuMagang' => $this->formatWaktuMagang($kelompok),
            'tanggalCetak' => Carbon::now()->locale('id')->translatedFormat('d F Y'),
            'koordinatorNama' => getSetting('app_koordinator_magang_nama') ?: 'Furiansyah Dipraja, S.T., M.Kom.',
            'koordinatorNip' => getSetting('app_koordinator_magang_nip') ?: '199408122024061002',
        ];

        $pdf = Pdf::loadView('administrator.surat-template.fr-mg-004', $data);
        $pdf->setPaper('A4', 'portrait');

        $filename = 'FR-MG-004-'.$mahasiswa->nim.'.pdf';

        return $pdf->stream($filename);
    }

    private function streamFrMg005(KelompokMagang $kelompok, Mahasiswa $mahasiswa): Response
    {
        $data = [
            'mahasiswa' => $mahasiswa,
            'programStudi' => $mahasiswa->programStudi?->nama ?? '-',
            'semesterAkademik' => $this->buildSemesterAkademik($kelompok, $mahasiswa),
            'alamat' => $mahasiswa->alamat ?: '-',
            'tanggalCetak' => Carbon::now()->locale('id')->translatedFormat('d F Y'),
            'koordinatorNama' => getSetting('app_koordinator_magang_nama') ?: 'Furiansyah Dipraja, S.T., M.Kom.',
            'koordinatorNip' => getSetting('app_koordinator_magang_nip') ?: '199408122024061002',
            'persyaratanValidated' => $mahasiswa->persyaratanMagangs()->pluck('kode')->all(),
        ];

        $pdf = Pdf::loadView('administrator.surat-template.fr-mg-005', $data);
        $pdf->setPaper('A4', 'portrait');

        $filename = 'FR-MG-005-'.$mahasiswa->nim.'.pdf';

        return $pdf->stream($filename);
    }
}

<?php

namespace App\Services\Concerns;

use App\Models\BobotPenilaian;
use App\Models\Dosen;
use App\Models\KriteriaPenilaian;
use App\Models\Magang;
use App\Models\PenilaianDosenPembimbing;
use App\Models\PenilaianPembLap;
use App\Models\PenilaianUjian;
use App\Models\RekapitulasiPenilaian;
use App\Models\User;
use App\Services\PenilaianService;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Barryvdh\DomPDF\Facade\Pdf;
use RuntimeException;

trait BuildsPenilaianCetakAndKalkulasi
{
    public function cetakRekapitulasi(Magang $magang)
    {
        $this->assertCanCetak();
        $this->assertFullyApproved($magang, 'Dokumen belum bisa dicetak. Semua pihak harus menyetujui terlebih dahulu.');

        $magang->load([
            'mahasiswa.programStudi',
            'mahasiswa.kelompokMagang.dosen',
            'mahasiswa.kelompokMagang.perusahaan',
            'ujianMagangs',
            'penilaianPembLaps',
            'penilaianDosenPembimbings',
            'penilaianUjians',
            'rekapitulasiPenilaian',
        ]);

        $mahasiswa = $magang->mahasiswa;
        $ujian = $magang->ujianMagangs->sortByDesc('tanggal_ujian')->first();
        $kalkulasi = $this->kalkulasiNilai($magang->id);
        $hurufMutu = PenilaianService::getHurufMutu($kalkulasi['totalNilai']);

        $koordinatorMagang = User::whereHas('roles', fn ($q) => $q->where('name', 'Koordinator_Magang'))
            ->where('userable_type', Dosen::class)->with('userable')->first();
        $koordinatorProdi = User::whereHas('roles', fn ($q) => $q->where('name', 'Koordinator_Prodi'))
            ->whereHasMorph('userable', [Dosen::class], fn ($q) => $q->where('id_program_studi', $mahasiswa->id_program_studi))
            ->with('userable')->first();
        $dosenPembimbing = $mahasiswa->kelompokMagang->dosen;

        $data = array_merge($kalkulasi, compact(
            'magang',
            'mahasiswa',
            'ujian',
            'hurufMutu',
            'koordinatorMagang',
            'koordinatorProdi',
            'dosenPembimbing'
        ));
        $data['rekapitulasi'] = $magang->rekapitulasiPenilaian;

        $verifyUrl = route('verify', $magang->rekapitulasiPenilaian->document_token);
        $renderer = new ImageRenderer(
            new RendererStyle(90),
            new SvgImageBackEnd()
        );
        $svgContent = (new Writer($renderer))->writeString($verifyUrl);
        $tmpPath = storage_path('app/qr_tmp_'.$magang->id.'.svg');
        file_put_contents($tmpPath, $svgContent);
        $data['qrCodePath'] = $tmpPath;

        $pdf = Pdf::loadView('administrator.surat-template.rekapitulasi_nilai', $data);
        $pdf->setPaper('a4', 'portrait');
        $response = $pdf->stream('Rekapitulasi_Nilai_'.str_replace(' ', '_', $mahasiswa->nama_mhs).'.pdf');
        if (file_exists($tmpPath)) {
            @unlink($tmpPath);
        }

        return $response;
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function cetakPenilaianPembLap(Magang $magang)
    {
        $this->assertCanCetak();
        $this->assertFullyApproved($magang, 'Dokumen belum bisa dicetak. Pastikan semua pihak sudah menyetujui.');

        $magang->load(['mahasiswa.programStudi', 'mahasiswa.kelompokMagang.perusahaan.pembimbingLapang', 'penilaianPembLaps']);
        $mahasiswa = $magang->mahasiswa;
        $kriteria = KriteriaPenilaian::where('kategori', 'pembimbing_lapang')
            ->where('id_periode_magang', $magang->id_periode_magang)
            ->get();
        if ($kriteria->isEmpty()) {
            $kriteria = KriteriaPenilaian::where('kategori', 'pembimbing_lapang')
                ->whereNull('id_periode_magang')->get();
        }
        $existingNilai = PenilaianPembLap::where('id_magang', $magang->id)->get()->keyBy('id_kriteria');
        $rataRata = $existingNilai->avg('nilai') ?? 0;
        $totalNilai = $existingNilai->sum('nilai');
        $hurufMutu = $rataRata > 0 ? PenilaianService::getHurufMutu($rataRata) : '-';
        $pembimbingLapang = $mahasiswa->kelompokMagang->perusahaan->pembimbingLapang;
        $data = compact('magang', 'mahasiswa', 'kriteria', 'existingNilai', 'rataRata', 'totalNilai', 'hurufMutu', 'pembimbingLapang');
        $pdf = Pdf::loadView('administrator.surat-template.lembar_penilaian_industri', $data);
        $pdf->setPaper('a4', 'portrait');

        return $pdf->stream('Lembar_Penilaian_PembLap_'.str_replace(' ', '_', $mahasiswa->nama_mhs).'.pdf');
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function cetakPenilaianUjian(Magang $magang)
    {
        $this->assertCanCetak();
        $this->assertFullyApproved($magang, 'Dokumen belum bisa dicetak.');

        $magang->load(['mahasiswa.programStudi', 'penilaianUjians.dosen']);
        $mahasiswa = $magang->mahasiswa;
        $kriteria = KriteriaPenilaian::where('kategori', 'ujian')
            ->where('id_periode_magang', $magang->id_periode_magang)
            ->get();
        if ($kriteria->isEmpty()) {
            $kriteria = KriteriaPenilaian::where('kategori', 'ujian')
                ->whereNull('id_periode_magang')->get();
        }
        $existingNilai = PenilaianUjian::where('id_magang', $magang->id)->get()->keyBy('id_kriteria');
        $rataRata = $existingNilai->avg('nilai') ?? 0;
        $totalNilai = $existingNilai->sum('nilai');
        $hurufMutu = $rataRata > 0 ? PenilaianService::getHurufMutu($rataRata) : '-';
        $data = compact('magang', 'mahasiswa', 'kriteria', 'existingNilai', 'rataRata', 'totalNilai', 'hurufMutu');
        $data['rekapitulasi'] = $magang->rekapitulasiPenilaian;
        $pdf = Pdf::loadView('administrator.surat-template.lembar_penilaian_ujian', $data);
        $pdf->setPaper('a4', 'portrait');

        return $pdf->stream('Lembar_Penilaian_Ujian_'.str_replace(' ', '_', $mahasiswa->nama_mhs).'.pdf');
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function cetakPenilaianDosen(Magang $magang)
    {
        $this->assertCanCetak();
        $this->assertFullyApproved($magang, 'Dokumen belum bisa dicetak.');

        $magang->load(['mahasiswa.programStudi', 'mahasiswa.kelompokMagang.dosen', 'penilaianDosenPembimbings']);
        $mahasiswa = $magang->mahasiswa;
        $kriteria = KriteriaPenilaian::where('kategori', 'bimbingan')
            ->where('id_periode_magang', $magang->id_periode_magang)
            ->get();
        if ($kriteria->isEmpty()) {
            $kriteria = KriteriaPenilaian::where('kategori', 'bimbingan')
                ->whereNull('id_periode_magang')->get();
        }
        $existingNilai = PenilaianDosenPembimbing::where('id_magang', $magang->id)->get()->keyBy('id_kriteria');
        $rataRata = $existingNilai->avg('nilai') ?? 0;
        $totalNilai = $existingNilai->sum('nilai');
        $hurufMutu = $rataRata > 0 ? PenilaianService::getHurufMutu($rataRata) : '-';
        $dosenPembimbing = $mahasiswa->kelompokMagang->dosen;
        $data = compact('magang', 'mahasiswa', 'kriteria', 'existingNilai', 'rataRata', 'totalNilai', 'hurufMutu', 'dosenPembimbing');
        $data['rekapitulasi'] = $magang->rekapitulasiPenilaian;
        $pdf = Pdf::loadView('administrator.surat-template.lembar_penilaian_dosen', $data);
        $pdf->setPaper('a4', 'portrait');

        return $pdf->stream('Lembar_Penilaian_Dosen_'.str_replace(' ', '_', $mahasiswa->nama_mhs).'.pdf');
    }

    /**
     * @return array<string, mixed>
     */
    public function verifikasiByToken(string $token): array
    {
        $rekapitulasi = RekapitulasiPenilaian::where('document_token', $token)
            ->with([
                'magang.mahasiswa.programStudi',
                'magang.mahasiswa.kelompokMagang.dosen',
                'magang.mahasiswa.kelompokMagang.perusahaan',
            ])
            ->first();

        if (! $rekapitulasi) {
            return [
                'valid' => false,
                'token' => $token,
            ];
        }

        $magang = $rekapitulasi->magang;
        $mahasiswa = $magang->mahasiswa;

        $koordinatorMagang = User::whereHas('roles', fn ($q) => $q->where('name', 'Koordinator_Magang'))
            ->where('userable_type', Dosen::class)
            ->with('userable')
            ->first();

        $koordinatorProdi = User::whereHas('roles', fn ($q) => $q->where('name', 'Koordinator_Prodi'))
            ->whereHasMorph('userable', [Dosen::class], function ($q) use ($mahasiswa) {
                $q->where('id_program_studi', $mahasiswa->id_program_studi);
            })
            ->with('userable')
            ->first();

        return [
            'valid' => true,
            'rekapitulasi' => $rekapitulasi,
            'magang' => $magang,
            'mahasiswa' => $mahasiswa,
            'koordinatorMagang' => $koordinatorMagang,
            'koordinatorProdi' => $koordinatorProdi,
            'dosenPembimbing' => $mahasiswa->kelompokMagang?->dosen,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function kalkulasiNilai(int $idMagang): array
    {
        // Ambil id_periode_magang dari Magang agar bobot sesuai periodenya
        $idPeriode = Magang::find($idMagang)?->id_periode_magang;

        $bobots = BobotPenilaian::where('id_periode_magang', $idPeriode)
            ->get()
            ->keyBy('jenis_penilaian');

        // Fallback ke data tanpa periode jika belum ada bobot per periode
        if ($bobots->isEmpty()) {
            $bobots = BobotPenilaian::whereNull('id_periode_magang')
                ->get()
                ->keyBy('jenis_penilaian');
        }

        $rataPembLap = PenilaianPembLap::where('id_magang', $idMagang)->avg('nilai') ?? 0;
        $rataDosen = PenilaianDosenPembimbing::where('id_magang', $idMagang)->avg('nilai') ?? 0;
        $rataUjian = PenilaianUjian::where('id_magang', $idMagang)->avg('nilai') ?? 0;
        $bobotPembLap = $bobots->get('Pembimbing_Lapang')?->persentase ?? 40;
        $bobotBimbingan = $bobots->get('Bimbingan')?->persentase ?? 35;
        $bobotUjian = $bobots->get('Ujian')?->persentase ?? 25;

        $nilaiTertimbangPembLap = round($rataPembLap * $bobotPembLap / 100, 2);
        $nilaiTertimbangDosen = round($rataDosen * $bobotBimbingan / 100, 2);
        $nilaiTertimbangUjian = round($rataUjian * $bobotUjian / 100, 2);
        $totalNilai = $nilaiTertimbangPembLap + $nilaiTertimbangDosen + $nilaiTertimbangUjian;

        return compact(
            'bobots',
            'rataPembLap',
            'rataDosen',
            'rataUjian',
            'bobotPembLap',
            'bobotBimbingan',
            'bobotUjian',
            'nilaiTertimbangPembLap',
            'nilaiTertimbangDosen',
            'nilaiTertimbangUjian',
            'totalNilai'
        );
    }

    public function hitungRekapitulasi(int $idMagang): void
    {
        $data = $this->kalkulasiNilai($idMagang);

        RekapitulasiPenilaian::updateOrCreate(
            ['id_magang' => $idMagang],
            [
                'rata_rata_pemb_lap' => round($data['rataPembLap'], 2),
                'rata_rata_dospem' => round($data['rataDosen'], 2),
                'rata_rata_ujian' => round($data['rataUjian'], 2),
                'total_keseluruhan_nilai' => $data['totalNilai'],
            ]
        );
    }

    private function assertCanCetak(): void
    {
        if (! in_array(activeRole(), ['Mahasiswa', 'Koordinator_Magang', 'Super_Admin'])) {
            abort(403);
        }
    }

    private function assertFullyApproved(Magang $magang, string $message): void
    {
        if (! $magang->rekapitulasiPenilaian || ! $magang->rekapitulasiPenilaian->isFullyApproved()) {
            throw new RuntimeException($message);
        }
    }
}

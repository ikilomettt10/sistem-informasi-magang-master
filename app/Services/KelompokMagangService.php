<?php

namespace App\Services;

use App\Models\KelompokMagang;
use App\Models\Mahasiswa;
use App\Models\Magang;
use App\Models\PengunduranAnggotaKelompok;
use App\Models\PeriodeMagang;
use App\Models\Perusahaan;
use App\Models\PerusahaanProdi;
use App\Models\UndanganKelompokMagang;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class KelompokMagangService
{
    public const MAGANG_DURATION_DAYS = 165;

    public const MIN_ANGGOTA_KELOMPOK = 2;

    public const MAX_ANGGOTA_KELOMPOK = 4;

    public const PEMBERKASAN_DEADLINE_DAYS = 5;

    public function isPendaftaranDisetujui(KelompokMagang $kelompok): bool
    {
        return $kelompok->status_pendaftaran_magang === KelompokMagang::STATUS_DISETUJUI;
    }

    public function canEditDataKelompok(KelompokMagang $kelompok): bool
    {
        if ($kelompok->pembatalanPendaftaranAktif()->exists()) {
            return false;
        }

        return $kelompok->status === 'pengajuan'
            && $kelompok->status_pendaftaran_magang === KelompokMagang::STATUS_BELUM_PENGAJUAN;
    }

    public function assertTidakAdaPembatalanAktif(KelompokMagang $kelompok): void
    {
        if ($kelompok->pembatalanPendaftaranAktif()->exists()) {
            throw new RuntimeException(
                'Tidak dapat melakukan operasi karena pengajuan pembatalan sedang menunggu verifikasi.'
            );
        }
    }

    public function countAnggotaAktif(KelompokMagang $kelompok): int
    {
        return $kelompok->mahasiswas()->count();
    }

    public function isKelompokIndividu(KelompokMagang $kelompok): bool
    {
        return (bool) $kelompok->perusahaan?->hanya_individu;
    }

    public function minAnggotaKelompok(KelompokMagang $kelompok): int
    {
        return $this->isKelompokIndividu($kelompok) ? 1 : self::MIN_ANGGOTA_KELOMPOK;
    }

    public function maxAnggotaKelompok(KelompokMagang $kelompok): int
    {
        return $this->isKelompokIndividu($kelompok) ? 1 : self::MAX_ANGGOTA_KELOMPOK;
    }

    public function countUndanganMenunggu(KelompokMagang $kelompok): int
    {
        return $kelompok->undanganMenunggu()->count();
    }

    public function countSlotKelompokTerpakai(KelompokMagang $kelompok): int
    {
        return $this->countAnggotaAktif($kelompok)
            + $this->countUndanganMenunggu($kelompok)
            + $this->countSlotTerkunciPengunduran($kelompok);
    }

    /**
     * Slot anggota yang sudah keluar via pengunduran disetujui tetap terkunci —
     * tidak boleh diisi undangan anggota baru.
     */
    public function countSlotTerkunciPengunduran(KelompokMagang $kelompok): int
    {
        return PengunduranAnggotaKelompok::query()
            ->where('id_kelompok_magang', $kelompok->id)
            ->where('status', PengunduranAnggotaKelompok::STATUS_DISETUJUI)
            ->count();
    }

    public function isKelompokAnggotaLengkap(KelompokMagang $kelompok): bool
    {
        return $this->countAnggotaAktif($kelompok) >= $this->minAnggotaKelompok($kelompok);
    }

    public function isKelompokKuotaPenuh(KelompokMagang $kelompok): bool
    {
        return $this->countSlotKelompokTerpakai($kelompok) >= $this->maxAnggotaKelompok($kelompok);
    }

    public function canKirimUndanganAnggota(KelompokMagang $kelompok): bool
    {
        return $this->hasMulaiMagangTersimpan($kelompok)
            && ! $this->isKelompokKuotaPenuh($kelompok);
    }

    public function hasMulaiMagangTersimpan(KelompokMagang $kelompok): bool
    {
        return $kelompok->mulai_magang !== null;
    }

    public function isKetua(KelompokMagang $kelompok, Mahasiswa $mahasiswa): bool
    {
        return (int) $kelompok->id_mahasiswa_ketua === (int) $mahasiswa->id;
    }

    public function daftar(Perusahaan $perusahaan, Mahasiswa $mahasiswa): KelompokMagang
    {
        if (! $mahasiswa->id_program_studi) {
            throw new RuntimeException('Program studi mahasiswa belum diatur.');
        }

        return DB::transaction(function () use ($perusahaan, $mahasiswa) {
            app(PemberkasanPendaftaranService::class)->releaseExpiredSlots();

            $mahasiswa->refresh();

            if ($mahasiswa->id_kelompok_magang) {
                throw new RuntimeException('Anda sudah memiliki pendaftaran Magang aktif.');
            }

            $periode = PeriodeMagang::where('is_active', 1)->lockForUpdate()->first();

            if (! $periode) {
                throw new RuntimeException('Tidak ada periode Magang yang aktif.');
            }

            // Kuota level perusahaan saja (sisa = kuota − kelompok terdaftar)
            $perusahaan = Perusahaan::whereKey($perusahaan->id)->lockForUpdate()->first();

            if (! $perusahaan) {
                throw new RuntimeException('Perusahaan tidak ditemukan.');
            }

            $terpakai = KelompokMagang::where('id_perusahaan', $perusahaan->id)->lockForUpdate()->count();
            $sisaKuota = max(0, (int) $perusahaan->kuota_kelompok - $terpakai);

            if ($sisaKuota <= 0) {
                throw new RuntimeException('Kuota kelompok magang pada perusahaan ini sudah habis.');
            }

            $nomorKelompok = $terpakai + 1;
            $perusahaan->update([
                'sisa_kuota_kelompok' => $sisaKuota - 1,
            ]);

            $kelompok = KelompokMagang::create([
                'nama_kelompok' => 'Kelompok '.$nomorKelompok,
                'nomor_kelompok' => $nomorKelompok,
                'mulai_magang' => null,
                'akhir_magang' => null,
                'status' => 'pengajuan',
                'status_pendaftaran_magang' => KelompokMagang::STATUS_BELUM_PENGAJUAN,
                'catatan' => null,
                'slot_locked_until' => null,
                'id_periode_magang' => $periode->id,
                'id_perusahaan' => $perusahaan->id,
                'id_dosen' => null,
                'id_mahasiswa_ketua' => $mahasiswa->id,
            ]);

            $mahasiswa->update([
                'id_kelompok_magang' => $kelompok->id,
            ]);

            Magang::firstOrCreate(
                ['id_mahasiswa' => $mahasiswa->id],
                [
                    'id_periode_magang' => $periode->id,
                    'status_pemberkasan_awal' => 'belum',
                    'status_pemberkasan_akhir' => 'belum',
                    'is_completed' => false,
                ]
            );

            return $kelompok->load(['perusahaan', 'mahasiswas']);
        });
    }

    public function ajukanPendaftaran(KelompokMagang $kelompok, Mahasiswa $mahasiswa): void
    {
        if ($kelompok->status !== 'pengajuan') {
            throw new RuntimeException('Pendaftaran tidak dapat diajukan.');
        }

        if ($kelompok->status_pendaftaran_magang !== KelompokMagang::STATUS_BELUM_PENGAJUAN) {
            throw new RuntimeException('Pengajuan pendaftaran sudah dikirim.');
        }

        if (! $this->isKetua($kelompok, $mahasiswa)) {
            throw new RuntimeException('Hanya ketua kelompok yang dapat mengajukan pendaftaran.');
        }

        if (! $this->hasMulaiMagangTersimpan($kelompok)) {
            throw new RuntimeException('Simpan tanggal mulai magang terlebih dahulu.');
        }

        if (! $this->isKelompokAnggotaLengkap($kelompok)) {
            throw new RuntimeException(
                'Kelompok belum memenuhi jumlah anggota minimal ('.$this->minAnggotaKelompok($kelompok).' mahasiswa). Undang anggota terlebih dahulu.'
            );
        }

        $kelompok->update([
            'status_pendaftaran_magang' => KelompokMagang::STATUS_MENUNGGU_PERSETUJUAN,
        ]);
    }

    public function tolakPengajuanPendaftaran(KelompokMagang $kelompok, ?string $catatan = null): void
    {
        if ($kelompok->status_pendaftaran_magang !== KelompokMagang::STATUS_MENUNGGU_PERSETUJUAN) {
            throw new RuntimeException('Pengajuan pendaftaran tidak menunggu persetujuan.');
        }

        if ($catatan) {
            $kelompok->update(['catatan' => $catatan]);
        }

        $this->cancelKelompokAndRestoreKuota($kelompok);
    }

    public function setujuiPendaftaran(KelompokMagang $kelompok): void
    {
        if ($kelompok->status !== 'pengajuan') {
            throw new RuntimeException('Pengajuan tidak valid.');
        }

        if ($kelompok->status_pendaftaran_magang !== KelompokMagang::STATUS_MENUNGGU_PERSETUJUAN) {
            throw new RuntimeException('Pengajuan pendaftaran tidak menunggu persetujuan.');
        }

        $kelompok->update([
            'status_pendaftaran_magang' => KelompokMagang::STATUS_DISETUJUI,
            'slot_locked_until' => now()->addDays(self::PEMBERKASAN_DEADLINE_DAYS),
        ]);
    }

    public function restoreKuotaForKelompok(KelompokMagang $kelompok): void
    {
        $kelompok->loadMissing(['perusahaan']);

        $perusahaan = $kelompok->perusahaan;

        if (! $perusahaan) {
            return;
        }

        // Setelah kelompok ini dihapus, sisa = kuota − (terpakai tanpa kelompok ini)
        $terpakaiLain = KelompokMagang::where('id_perusahaan', $perusahaan->id)
            ->where('id', '!=', $kelompok->id)
            ->count();

        $perusahaan->update([
            'sisa_kuota_kelompok' => max(0, (int) $perusahaan->kuota_kelompok - $terpakaiLain),
        ]);
    }

    public function cancelKelompokAndRestoreKuota(KelompokMagang $kelompok): void
    {
        DB::transaction(function () use ($kelompok) {
            $kelompok = KelompokMagang::with(['mahasiswas', 'perusahaan', 'mahasiswaKetua'])
                ->whereKey($kelompok->id)
                ->lockForUpdate()
                ->first();

            if (! $kelompok) {
                return;
            }

            $this->restoreKuotaForKelompok($kelompok);

            foreach ($kelompok->mahasiswas as $mahasiswa) {
                $mahasiswa->update(['id_kelompok_magang' => null]);
            }

            UndanganKelompokMagang::where('id_kelompok_magang', $kelompok->id)
                ->where('status', 'menunggu')
                ->update(['status' => 'dibatalkan']);

            $kelompok->delete();
        });
    }

    public function normalizeKuotaKelompok(): void
    {
        PerusahaanProdi::whereColumn('sisa_kuota_kelompok', '>', 'kuota_kelompok')
            ->update(['sisa_kuota_kelompok' => DB::raw('kuota_kelompok')]);

        Perusahaan::whereColumn('sisa_kuota_kelompok', '>', 'kuota_kelompok')
            ->update(['sisa_kuota_kelompok' => DB::raw('kuota_kelompok')]);
    }

    public function resolveMahasiswa(): Mahasiswa
    {
        $mahasiswa = getInfoLogin()->userable;

        if (! $mahasiswa instanceof Mahasiswa) {
            abort(403);
        }

        $mahasiswa->loadMissing('programStudi');

        return $mahasiswa;
    }

    public function ensurePerusahaanAllowed(Perusahaan $perusahaan, Mahasiswa $mahasiswa): void
    {
        // Cek jurusan yang sama (atau perusahaan tanpa link prodi)
        $mahasiswa->loadMissing('programStudi');
        $idJurusan = $mahasiswa->programStudi?->jurusan_id;

        if (! $idJurusan) {
            return;
        }

        $hasLinks = $perusahaan->programStudis()->exists();
        $allowed = ! $hasLinks || $perusahaan->programStudis()
            ->where('jurusan_id', $idJurusan)
            ->exists();

        if (! $allowed) {
            abort(404);
        }
    }

    public function canAjukanPembatalanPendaftaran(KelompokMagang $kelompok, Mahasiswa $mahasiswa): bool
    {
        if (! $this->isKetua($kelompok, $mahasiswa)) {
            return false;
        }

        if (! in_array($kelompok->status, ['pengajuan', 'berjalan'], true)) {
            return false;
        }

        if ($kelompok->status_pendaftaran_magang === KelompokMagang::STATUS_DITOLAK) {
            return false;
        }

        if ($kelompok->pembatalanPendaftaranAktif()->exists()) {
            return false;
        }

        if ($this->isLoaDiverifikasi($kelompok)) {
            return false;
        }

        $tahapDuaSelesai = ($kelompok->status_pemberkasan_tahap_2 ?? KelompokMagang::PEMBERKASAN_TAHAP_2_BELUM)
            === KelompokMagang::PEMBERKASAN_TAHAP_2_DISETUJUI;

        if ($tahapDuaSelesai && $kelompok->id_dosen !== null) {
            return false;
        }

        return true;
    }

    public function isLoaDiverifikasi(KelompokMagang $kelompok): bool
    {
        $kelompok->loadMissing('mahasiswas.magang');

        $loaIds = \App\Models\JenisDokumen::query()
            ->where('nama', 'like', '%LOA%')
            ->pluck('id');

        if ($loaIds->isEmpty()) {
            return false;
        }

        $magangIds = $kelompok->mahasiswas
            ->map(fn (Mahasiswa $m) => $m->magang?->id)
            ->filter()
            ->values();

        if ($magangIds->isEmpty()) {
            return false;
        }

        return \App\Models\Pemberkasan::query()
            ->whereIn('id_magang', $magangIds)
            ->whereIn('id_jenis_dokumen', $loaIds)
            ->where('status_verifikasi', \App\Models\Pemberkasan::VERIFIKASI_DIVERIFIKASI)
            ->exists();
    }
}

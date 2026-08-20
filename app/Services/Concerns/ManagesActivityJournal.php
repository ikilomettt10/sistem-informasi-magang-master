<?php

namespace App\Services\Concerns;

use App\Models\Mahasiswa;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use RuntimeException;

/**
 * Shared approve / publish / approval-status helpers for Logbook & Pembimbingan.
 *
 * Each consumer supplies the Eloquent model class and publish column name.
 */
trait ManagesActivityJournal
{
    /**
     * @return class-string<Model>
     */
    abstract protected function activityJournalModelClass(): string;

    abstract protected function activityJournalPublishColumn(): string;

    protected function approveAllJournalEntries(Mahasiswa $mahasiswa): void
    {
        $this->activityJournalModelClass()::where('id_mahasiswa', $mahasiswa->id)
            ->whereRaw('LOWER(status_validasi) != ?', ['disetujui'])
            ->update(['status_validasi' => 'disetujui']);
    }

    protected function publishJournalEntries(Mahasiswa $mahasiswa): void
    {
        $this->activityJournalModelClass()::where('id_mahasiswa', $mahasiswa->id)
            ->update([$this->activityJournalPublishColumn() => now()]);
    }

    protected function unpublishJournalEntries(Mahasiswa $mahasiswa): void
    {
        $this->activityJournalModelClass()::where('id_mahasiswa', $mahasiswa->id)
            ->update([$this->activityJournalPublishColumn() => null]);
    }

    protected function isJournalPublishedForMahasiswa(int $mahasiswaId): bool
    {
        return $this->activityJournalModelClass()::where('id_mahasiswa', $mahasiswaId)
            ->whereNotNull($this->activityJournalPublishColumn())
            ->exists();
    }

    protected function isAllJournalApprovedForMahasiswa(int $mahasiswaId): bool
    {
        return ! $this->activityJournalModelClass()::where('id_mahasiswa', $mahasiswaId)
            ->whereRaw('LOWER(status_validasi) != ?', ['disetujui'])
            ->exists();
    }

    /**
     * @return array{0: bool, 1: bool} [punyaEntries, isSemuaDisetujui]
     */
    protected function checkJournalApprovalStatus(string $role, User $user, ?int $targetMahasiswaId = null): array
    {
        $mahasiswaId = $role === 'Mahasiswa'
            ? $user->userable->id
            : $targetMahasiswaId;

        $query = $this->activityJournalModelClass()::query();
        if ($mahasiswaId) {
            $query->where('id_mahasiswa', $mahasiswaId);
        }

        $total = $query->count();
        if ($total === 0) {
            return [false, false];
        }

        $pendingCount = (clone $query)
            ->whereRaw('LOWER(status_validasi) != ?', ['disetujui'])
            ->count();

        return [true, $pendingCount === 0];
    }

    /**
     * Sync kelompok Magang status then return [mulai_magang Y-m-d|null, akhir_magang Y-m-d|null].
     *
     * @return array{0: string|null, 1: string|null}
     */
    protected function syncMahasiswaMagangDateWindow(Mahasiswa $mahasiswa): array
    {
        $mahasiswa->loadMissing('kelompokMagang');
        $mahasiswa->kelompokMagang?->syncStatusSelesai();
        $mahasiswa->kelompokMagang?->refresh();

        return [
            $mahasiswa->kelompokMagang?->mulai_magang?->format('Y-m-d') ?? null,
            $mahasiswa->kelompokMagang?->akhir_magang?->format('Y-m-d') ?? null,
        ];
    }

    protected function assertKelompokMagangBerjalan(?Mahasiswa $mahasiswa, string $message = 'Magang mahasiswa ini belum aktif.'): void
    {
        if ($mahasiswa?->kelompokMagang?->status !== 'berjalan') {
            throw new RuntimeException($message);
        }
    }

    /**
     * Resolve mahasiswa id for create: self for Mahasiswa, request for admin roles.
     */
    protected function resolveActivityMahasiswaId(string $resourceLabel): int
    {
        $role = activeRole();
        $user = getInfoLogin();
        abort_unless($user, 401);

        if ($role === 'Mahasiswa') {
            $mahasiswa = $user->userable;
            abort_unless(
                $mahasiswa instanceof Mahasiswa,
                403,
                'Data mahasiswa untuk akun ini tidak ditemukan. Hubungi administrator.'
            );

            return $mahasiswa->id;
        }

        if (in_array($role, ['Koordinator_Magang', 'Super_Admin'])) {
            $idMahasiswa = request('id_mahasiswa');

            if (! $idMahasiswa) {
                abort(422, "ID Mahasiswa wajib diisi untuk menambah {$resourceLabel}.");
            }

            return (int) $idMahasiswa;
        }

        abort(403, "Anda tidak memiliki akses untuk menambah {$resourceLabel}.");
    }

    /**
     * Abort/throw when non-admin roles try to cetak before publish.
     */
    protected function assertJournalPublishedForCetak(
        string $role,
        ?int $targetMahasiswaId,
        string $unpublishedMessage
    ): void {
        if (in_array($role, ['Super_Admin', 'Koordinator_Magang'], true) || ! $targetMahasiswaId) {
            return;
        }

        if (! $this->isJournalPublishedForMahasiswa($targetMahasiswaId)) {
            throw new RuntimeException($unpublishedMessage);
        }
    }

    protected function groupJournalEntriesByMode(Collection $entries, string $mode): Collection
    {
        return match ($mode) {
            'harian' => $entries->groupBy('tanggal'),
            'mingguan' => $entries->groupBy(
                fn ($item) => Carbon::parse($item->tanggal)->startOfWeek(Carbon::MONDAY)->format('Y-m-d')
            ),
            'bulanan' => $entries->groupBy(fn ($item) => Carbon::parse($item->tanggal)->format('Y-m')),
            default => $entries->groupBy('tanggal'),
        };
    }
}

<?php

namespace App\Services;

use App\Exports\LogbookExport;
use App\Models\Logbook;
use App\Models\Mahasiswa;
use App\Models\User;
use App\Services\Concerns\ManagesActivityJournal;
use App\Services\Concerns\ScopesMonitoringMahasiswaList;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\UploadedFile;
use Maatwebsite\Excel\Facades\Excel;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LogbookService
{
    use ManagesActivityJournal;
    use ScopesMonitoringMahasiswaList;

    protected function activityJournalModelClass(): string
    {
        return Logbook::class;
    }

    protected function activityJournalPublishColumn(): string
    {
        return 'publish_logbook';
    }

    /**
     * @return array{isMahasiswa: bool, view: string, data: array}
     */
    public function indexPayload(): array
    {
        $role = activeRole();
        $user = getInfoLogin();
        abort_unless($user, 401);

        if ($role !== 'Mahasiswa') {
            return [
                'isMahasiswa' => false,
                'view' => 'administrator.logbook.mahasiswa-logbook',
                'data' => $this->listMahasiswaPayload($role, $user),
            ];
        }

        return [
            'isMahasiswa' => true,
            'view' => 'administrator.logbook.index',
            'data' => $this->mahasiswaIndexPayload($user),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function detailMahasiswaPayload(Mahasiswa $mahasiswa): array
    {
        $logbooks = $mahasiswa->logbooks()
            ->orderBy('tanggal', 'desc')
            ->get();

        $totalLogbooks = $logbooks->count();
        $totalDisetujui = $logbooks->filter(fn ($log) => strtolower($log->status_validasi) === 'disetujui')->count();
        $punyaLogbook = $totalLogbooks > 0;
        $isSemuaDisetujui = $punyaLogbook && $this->isAllJournalApprovedForMahasiswa($mahasiswa->id);
        $isLogbookDipublikasikan = $punyaLogbook && $this->isJournalPublishedForMahasiswa($mahasiswa->id);

        [$mulaiMagang, $akhirMagang] = $this->syncMahasiswaMagangDateWindow($mahasiswa);

        return [
            'title' => 'Logbook - '.$mahasiswa->nama_mhs,
            'mods' => ['logbook', 'logbook_calendar'],
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Logbook', 'url' => route('apps.logbook')],
                ['title' => $mahasiswa->nama_mhs, 'is_active' => true],
            ],
            'mahasiswa' => $mahasiswa,
            'logbooks' => $logbooks,
            'punyaLogbook' => $punyaLogbook,
            'isSemuaDisetujui' => $isSemuaDisetujui,
            'isLogbookDipublikasikan' => $isLogbookDipublikasikan,
            'totalLogbooks' => $totalLogbooks,
            'totalDisetujui' => $totalDisetujui,
            'mulaiMagang' => $mulaiMagang,
            'akhirMagang' => $akhirMagang,
        ];
    }

    public function prepareShow(Logbook $logbook): Logbook
    {
        $logbook->load(['mahasiswa.kelompokMagang', 'mahasiswa.programStudi']);
        $logbook->dokumentasi_url = $logbook->dokumentasi_kegiatan
            ? asset('storage/'.$logbook->dokumentasi_kegiatan)
            : null;
        $logbook->role = activeRole();

        return $logbook;
    }

    public function create(array $data, ?UploadedFile $dokumentasi = null): Logbook
    {
        if (activeRole() === 'Mahasiswa' && ! $this->mahasiswaTerdaftarPerusahaan()) {
            throw new RuntimeException('Magang Anda belum aktif. Tunggu hingga proses pendaftaran selesai.');
        }

        $idMahasiswa = $this->resolveMahasiswaId();

        if (in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin'])) {
            $this->assertKelompokMagangBerjalan(Mahasiswa::with('kelompokMagang')->find($idMahasiswa));
        }

        return Logbook::create([
            'id_mahasiswa' => $idMahasiswa,
            'tanggal' => $data['tanggal'],
            'kegiatan' => $data['kegiatan'],
            'dokumentasi_kegiatan' => $dokumentasi?->store('logbook', 'public'),
            'status_validasi' => 'menunggu',
        ]);
    }

    public function update(Logbook $logbook, array $data, ?UploadedFile $dokumentasi = null): void
    {
        if (in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin'])) {
            $logbook->load('mahasiswa.kelompokMagang');
            $this->assertKelompokMagangBerjalan($logbook->mahasiswa);
        }

        $logbook->update([
            'tanggal' => $data['tanggal'],
            'kegiatan' => $data['kegiatan'],
            'dokumentasi_kegiatan' => $dokumentasi?->store('logbook', 'public') ?? $logbook->dokumentasi_kegiatan,
        ]);
    }

    public function toggleValidate(Logbook $logbook): string
    {
        $isPending = Logbook::whereId($logbook->id)
            ->whereRaw('LOWER(status_validasi) = ?', ['menunggu'])
            ->exists();

        $newStatus = $isPending ? 'disetujui' : 'menunggu';
        $logbook->forceFill(['status_validasi' => $newStatus])->save();

        return $newStatus === 'disetujui'
            ? 'Logbook berhasil disetujui!'
            : 'Status logbook dikembalikan menjadi Menunggu.';
    }

    public function delete(Logbook $logbook): void
    {
        if (in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin'])) {
            $logbook->load('mahasiswa.kelompokMagang');
            $this->assertKelompokMagangBerjalan($logbook->mahasiswa);
        }

        $logbook->delete();
    }

    public function approveAll(Mahasiswa $mahasiswa): void
    {
        $this->approveAllJournalEntries($mahasiswa);
    }

    public function publishLogbook(Mahasiswa $mahasiswa): void
    {
        $this->publishJournalEntries($mahasiswa);
    }

    public function unpublishLogbook(Mahasiswa $mahasiswa): void
    {
        $this->unpublishJournalEntries($mahasiswa);
    }

    /**
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function cetakPdf(?int $idMahasiswa)
    {
        $role = activeRole();
        $user = getInfoLogin();
        abort_unless($user, 401);

        $query = Logbook::with([
            'mahasiswa.programStudi',
            'mahasiswa.kelompokMagang.perusahaan.pembimbingLapang',
            'mahasiswa.kelompokMagang.dosen',
        ]);

        if ($idMahasiswa) {
            if ($role === 'Mahasiswa' && $idMahasiswa != $user->userable->id) {
                abort(403, 'Anda hanya bisa mencetak logbook milik sendiri.');
            }
            $query->where('id_mahasiswa', $idMahasiswa);
        } elseif ($role === 'Mahasiswa') {
            $query->where('id_mahasiswa', $user->userable->id);
        }

        // Super_Admin & Koordinator_Magang: bisa cetak tanpa syarat publish
        // Role lain (Mahasiswa, dll): hanya bisa cetak jika sudah dipublikasikan
        $targetMahasiswaId = $idMahasiswa ?? ($role === 'Mahasiswa' ? $user->userable->id : null);
        $this->assertJournalPublishedForCetak(
            $role,
            $targetMahasiswaId,
            'Logbook belum dipublikasikan oleh Pembimbing Lapangan.'
        );

        $logbooks = $query->orderBy('tanggal', 'asc')->get();

        if ($logbooks->isEmpty()) {
            throw new RuntimeException('Data logbook tidak ditemukan.');
        }

        $mode = 'mingguan';
        $grouped = $this->groupJournalEntriesByMode($logbooks, $mode);
        $mahasiswa = $logbooks->first()->mahasiswa;

        $pdf = Pdf::loadView('administrator.surat-template.surat_logbook', compact('grouped', 'mode', 'mahasiswa'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->stream('FR-PRS-068_Mingguan_'.str_replace(' ', '_', $mahasiswa->nama_mhs).'.pdf');
    }

    public function exportExcel(array $filters): BinaryFileResponse
    {
        $filename = 'logbook_export_excel_'.now()->format('Y-m-d').'.xlsx';

        return Excel::download(new LogbookExport($filters), $filename);
    }

    /**
     * @return array<string, mixed>
     */
    private function mahasiswaIndexPayload(User $user): array
    {
        $mahasiswaLogin = $user->userable;
        abort_unless(
            $mahasiswaLogin instanceof Mahasiswa,
            403,
            'Data mahasiswa untuk akun ini tidak ditemukan. Hubungi administrator.'
        );

        [$mulaiMagang, $akhirMagang] = $this->syncMahasiswaMagangDateWindow($mahasiswaLogin);
        $terdaftarPerusahaan = filled($mahasiswaLogin->kelompokMagang?->id_perusahaan)
            && $mahasiswaLogin->kelompokMagang?->status === 'berjalan';

        $data = [
            'title' => 'Logbook',
            'mods' => ['logbook', 'logbook_calendar'],
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Logbook', 'is_active' => true],
            ],
            'terdaftarPerusahaan' => $terdaftarPerusahaan,
        ];

        if (! $terdaftarPerusahaan) {
            return array_merge($data, [
                'logbooks' => collect(),
                'punyaLogbook' => false,
                'isSemuaDisetujui' => false,
                'mulaiMagang' => null,
                'akhirMagang' => null,
            ]);
        }

        $logbooks = Logbook::with('mahasiswa')
            ->where('id_mahasiswa', $mahasiswaLogin->id)
            ->orderBy('tanggal', 'desc')->get();

        [$punyaLogbook, $isSemuaDisetujui] = $this->checkJournalApprovalStatus(activeRole(), $user);
        $isLogbookDipublikasikan = $punyaLogbook && $this->isJournalPublishedForMahasiswa($mahasiswaLogin->id);

        return array_merge($data, compact('logbooks', 'punyaLogbook', 'isSemuaDisetujui', 'isLogbookDipublikasikan', 'mulaiMagang', 'akhirMagang'));
    }

    /**
     * @return array<string, mixed>
     */
    private function listMahasiswaPayload(string $role, User $user): array
    {
        [$idPeriode, $filterPeriode] = $this->resolveMonitoringPeriode($role);

        $mahasiswas = $this->scopeMahasiswaMonitoringList(
            Mahasiswa::with(['programStudi', 'kelompokMagang.perusahaan', 'kelompokMagang.dosen'])
                ->withCount([
                    'logbooks',
                    'logbooks as logbooks_disetujui_count' => function ($q) {
                        $q->where('status_validasi', 'disetujui');
                    },
                ]),
            $role,
            $user,
            $idPeriode
        )->orderBy('nama_mhs', 'asc')->get();

        return array_merge([
            'title' => 'Logbook Mahasiswa',
            'mods' => 'logbook',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Logbook Mahasiswa', 'is_active' => true],
            ],
            'mahasiswas' => $mahasiswas,
            'filterPeriode' => $filterPeriode,
            'selectedPeriode' => $idPeriode,
        ], $this->monitoringListSidebarFilters($role, $idPeriode));
    }

    private function resolveMahasiswaId(): int
    {
        return $this->resolveActivityMahasiswaId('logbook');
    }

    private function mahasiswaTerdaftarPerusahaan(): bool
    {
        $mahasiswa = getInfoLogin()?->userable;

        if (! $mahasiswa instanceof Mahasiswa) {
            return false;
        }

        $this->syncMahasiswaMagangDateWindow($mahasiswa);

        return filled($mahasiswa->kelompokMagang?->id_perusahaan)
            && $mahasiswa->kelompokMagang?->status === 'berjalan';
    }
}

<?php

namespace App\Services;

use App\Exports\PembimbinganExport;
use App\Models\Mahasiswa;
use App\Models\Pembimbingan;
use App\Models\User;
use App\Services\Concerns\ManagesActivityJournal;
use App\Services\Concerns\ScopesMonitoringMahasiswaList;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PembimbinganService
{
    use ManagesActivityJournal;
    use ScopesMonitoringMahasiswaList;

    protected function activityJournalModelClass(): string
    {
        return Pembimbingan::class;
    }

    protected function activityJournalPublishColumn(): string
    {
        return 'publish_pembimbingan';
    }

    /**
     * @return array{view: string, data: array}
     */
    public function indexPayload(): array
    {
        $role = activeRole();
        $user = getInfoLogin();
        abort_unless($user, 401);

        if ($role !== 'Mahasiswa') {
            return [
                'view' => 'administrator.pembimbingan.mahasiswa-pembimbingan',
                'data' => $this->listMahasiswaPayload($role, $user),
            ];
        }

        return [
            'view' => 'administrator.pembimbingan.index',
            'data' => $this->mahasiswaIndexPayload($user),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function detailMahasiswaPayload(Mahasiswa $mahasiswa): array
    {
        $pembimbingans = $mahasiswa->pembimbingans()
            ->orderBy('tanggal', 'desc')
            ->get();

        $totalPembimbingans = $pembimbingans->count();
        $totalDisetujui = $pembimbingans->filter(fn ($p) => strtolower($p->status_validasi) === 'disetujui')->count();
        $punyaPembimbingan = $totalPembimbingans > 0;
        $isSemuaDisetujui = $punyaPembimbingan && $this->isAllJournalApprovedForMahasiswa($mahasiswa->id);
        $isPembimbinganDipublikasikan = $punyaPembimbingan && $this->isJournalPublishedForMahasiswa($mahasiswa->id);

        [$mulaiMagang, $akhirMagang] = $this->syncMahasiswaMagangDateWindow($mahasiswa);

        return [
            'title' => 'Pembimbingan - '.$mahasiswa->nama_mhs,
            'mods' => 'pembimbingan',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Pembimbingan', 'url' => route('apps.pembimbingan')],
                ['title' => $mahasiswa->nama_mhs, 'is_active' => true],
            ],
            'mahasiswa' => $mahasiswa,
            'pembimbingans' => $pembimbingans,
            'punyaPembimbingan' => $punyaPembimbingan,
            'isSemuaDisetujui' => $isSemuaDisetujui,
            'isPembimbinganDipublikasikan' => $isPembimbinganDipublikasikan,
            'totalPembimbingans' => $totalPembimbingans,
            'totalDisetujui' => $totalDisetujui,
            'mulaiMagang' => $mulaiMagang,
            'akhirMagang' => $akhirMagang,
        ];
    }

    public function prepareShow(Pembimbingan $pembimbingan): Pembimbingan
    {
        $pembimbingan->load(['mahasiswa.kelompokMagang', 'mahasiswa.programStudi']);
        $pembimbingan->dokumentasi_url = $pembimbingan->dokumentasi
            ? asset('storage/'.$pembimbingan->dokumentasi)
            : null;
        $pembimbingan->role = activeRole();

        return $pembimbingan;
    }

    public function create(array $data, ?UploadedFile $dokumentasi = null): Pembimbingan
    {
        if (activeRole() === 'Mahasiswa' && ! $this->mahasiswaTerdaftarDosen()) {
            throw new RuntimeException('Pembimbingan belum bisa ditambahkan. Pastikan Anda sudah terdaftar di kelompok Magang yang aktif.');
        }

        $idMahasiswa = $this->resolveMahasiswaId();

        if (in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin'])) {
            $this->assertKelompokMagangBerjalan(Mahasiswa::with('kelompokMagang')->find($idMahasiswa));
        }

        return Pembimbingan::create([
            'id_mahasiswa' => $idMahasiswa,
            'tanggal' => $data['tanggal'],
            'catatan_mahasiswa' => $data['catatan_mahasiswa'],
            'dokumentasi' => $dokumentasi?->store('pembimbingan', 'public'),
            'status_validasi' => 'menunggu',
        ]);
    }

    public function update(Pembimbingan $pembimbingan, array $data, ?UploadedFile $dokumentasi = null): void
    {
        if (in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin'])) {
            $pembimbingan->load('mahasiswa.kelompokMagang');
            $this->assertKelompokMagangBerjalan($pembimbingan->mahasiswa);
        }

        $pembimbingan->update([
            'tanggal' => $data['tanggal'],
            'catatan_mahasiswa' => $data['catatan_mahasiswa'],
            'dokumentasi' => $dokumentasi?->store('pembimbingan', 'public') ?? $pembimbingan->dokumentasi,
        ]);
    }

    /**
     * @return array{message: string, status_validasi: string, catatan_dosen: ?string}
     */
    public function toggleValidate(Pembimbingan $pembimbingan, ?string $catatanDosen = null): array
    {
        $isPending = Pembimbingan::whereId($pembimbingan->id)
            ->whereRaw('LOWER(status_validasi) = ?', ['menunggu'])
            ->exists();

        $newStatus = $isPending ? 'disetujui' : 'menunggu';
        $updateData = ['status_validasi' => $newStatus];

        $catatan = is_string($catatanDosen) ? trim($catatanDosen) : '';
        if ($newStatus === 'disetujui' && $catatan !== '') {
            $updateData['catatan_dosen'] = $catatan;
        }

        // Pastikan tersimpan meski atribut sempat di luar fillable di branch lama.
        $pembimbingan->forceFill($updateData)->save();
        $pembimbingan->refresh();

        return [
            'message' => $newStatus === 'disetujui'
                ? 'Pembimbingan berhasil disetujui!'
                : 'Status pembimbingan dikembalikan menjadi Menunggu.',
            'status_validasi' => $pembimbingan->status_validasi,
            'catatan_dosen' => $pembimbingan->catatan_dosen,
        ];
    }

    public function delete(Pembimbingan $pembimbingan): void
    {
        if (in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin'])) {
            $pembimbingan->load('mahasiswa.kelompokMagang');
            $this->assertKelompokMagangBerjalan($pembimbingan->mahasiswa);
        }

        $pembimbingan->delete();
    }

    public function approveAll(Mahasiswa $mahasiswa): void
    {
        $this->approveAllJournalEntries($mahasiswa);
    }

    public function publishPembimbingan(Mahasiswa $mahasiswa): void
    {
        $this->publishJournalEntries($mahasiswa);
    }

    public function unpublishPembimbingan(Mahasiswa $mahasiswa): void
    {
        $this->unpublishJournalEntries($mahasiswa);
    }

    public function cetakPdf(?int $idMahasiswa)
    {
        $role = activeRole();
        $user = getInfoLogin();
        abort_unless($user, 401);

        $query = Pembimbingan::with([
            'mahasiswa.programStudi',
            'mahasiswa.kelompokMagang.dosen',
        ]);

        if ($idMahasiswa) {
            if ($role === 'Mahasiswa' && $idMahasiswa != $user->userable->id) {
                abort(403, 'Anda hanya bisa mencetak pembimbingan milik sendiri.');
            }
            $query->where('id_mahasiswa', $idMahasiswa);
        } elseif ($role === 'Mahasiswa') {
            $query->where('id_mahasiswa', $user->userable->id);
        }

        // Super_Admin & Koordinator_Magang: bisa cetak tanpa syarat publish
        // Role lain: hanya bisa cetak jika sudah dipublikasikan
        $targetMahasiswaId = $idMahasiswa ?? ($role === 'Mahasiswa' ? $user->userable->id : null);
        $this->assertJournalPublishedForCetak(
            $role,
            $targetMahasiswaId,
            'Pembimbingan belum dipublikasikan oleh Dosen Pembimbing.'
        );

        $pembimbingans = $query->orderBy('tanggal', 'asc')->get();

        if ($pembimbingans->isEmpty()) {
            throw new RuntimeException('Data pembimbingan tidak ditemukan.');
        }

        $grouped = $this->groupPembimbingansByCharWeight($pembimbingans, 1500);
        $mahasiswa = $pembimbingans->first()->mahasiswa;

        $pdf = Pdf::loadView('administrator.surat-template.surat_pembimbingan', compact('grouped', 'mahasiswa'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->stream('Pembimbingan_'.str_replace(' ', '_', $mahasiswa->nama_mhs).'.pdf');
    }

    public function exportExcel(array $filters): BinaryFileResponse
    {
        $filename = 'pembimbingan_export_excel_'.now()->format('Y-m-d').'.xlsx';

        return Excel::download(new PembimbinganExport($filters), $filename);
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
        $terdaftarPerusahaan = filled($mahasiswaLogin->kelompokMagang?->id_dosen)
            && $mahasiswaLogin->kelompokMagang?->status === 'berjalan';

        $data = [
            'title' => 'Pembimbingan',
            'mods' => 'pembimbingan',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Pembimbingan', 'is_active' => true],
            ],
            'mahasiswa' => null,
            'terdaftarPerusahaan' => $terdaftarPerusahaan,
        ];

        if (! $terdaftarPerusahaan) {
            return array_merge($data, [
                'pembimbingans' => collect(),
                'punyaPembimbingan' => false,
                'isSemuaDisetujui' => false,
                'mulaiMagang' => null,
                'akhirMagang' => null,
            ]);
        }

        $pembimbingans = Pembimbingan::with('mahasiswa')
            ->where('id_mahasiswa', $mahasiswaLogin->id)
            ->orderBy('tanggal', 'desc')->get();

        [$punyaPembimbingan, $isSemuaDisetujui] = $this->checkJournalApprovalStatus(activeRole(), $user);
        $isPembimbinganDipublikasikan = $punyaPembimbingan && $this->isJournalPublishedForMahasiswa($mahasiswaLogin->id);

        return array_merge($data, compact('pembimbingans', 'punyaPembimbingan', 'isSemuaDisetujui', 'isPembimbinganDipublikasikan', 'mulaiMagang', 'akhirMagang'));
    }

    /**
     * @return array<string, mixed>
     */
    private function listMahasiswaPayload(string $role, User $user): array
    {
        [$idPeriode, $filterPeriode] = $this->resolveMonitoringPeriode($role);

        $mahasiswas = $this->scopeMahasiswaMonitoringList(
            Mahasiswa::with(['programStudi', 'kelompokMagang.dosen'])
                ->withCount([
                    'pembimbingans',
                    'pembimbingans as pembimbingans_disetujui_count' => function ($q) {
                        $q->where('status_validasi', 'disetujui');
                    },
                ]),
            $role,
            $user,
            $idPeriode
        )->orderBy('nama_mhs', 'asc')->get();

        return array_merge([
            'title' => 'Pembimbingan Mahasiswa',
            'mods' => 'pembimbingan',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Pembimbingan Mahasiswa', 'is_active' => true],
            ],
            'mahasiswas' => $mahasiswas,
            'filterPeriode' => $filterPeriode,
            'selectedPeriode' => $idPeriode,
        ], $this->monitoringListSidebarFilters($role, $idPeriode));
    }

    private function resolveMahasiswaId(): int
    {
        return $this->resolveActivityMahasiswaId('pembimbingan');
    }

    /**
     * Group pembimbingans by estimated character weight per page.
     * Each entry's weight = overhead (80) + length of catatan_mahasiswa.
     * A new page starts when adding an entry would exceed the threshold,
     * ensuring no entry is cut across pages.
     */
    private function groupPembimbingansByCharWeight(Collection $pembimbingans, int $threshold = 1500): Collection
    {
        $pages = collect();
        $currentPage = collect();
        $currentWeight = 0;

        foreach ($pembimbingans as $p) {
            $weight = max(80, mb_strlen($p->catatan_mahasiswa ?? '') + 80);

            if ($currentWeight + $weight > $threshold && $currentPage->isNotEmpty()) {
                $pages->push($currentPage);
                $currentPage = collect();
                $currentWeight = 0;
            }

            $currentPage->push($p);
            $currentWeight += $weight;
        }

        if ($currentPage->isNotEmpty()) {
            $pages->push($currentPage);
        }

        return $pages;
    }

    private function mahasiswaTerdaftarDosen(): bool
    {
        $mahasiswa = getInfoLogin()?->userable;

        if (! $mahasiswa instanceof Mahasiswa) {
            return false;
        }

        $this->syncMahasiswaMagangDateWindow($mahasiswa);

        return filled($mahasiswa->kelompokMagang?->id_dosen)
            && $mahasiswa->kelompokMagang?->status === 'berjalan';
    }
}

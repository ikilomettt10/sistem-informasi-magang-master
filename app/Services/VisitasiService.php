<?php

namespace App\Services;

use App\Exports\VisitasiExport;
use App\Models\Dosen;
use App\Models\KelompokMagang;
use App\Models\ProgramStudi;
use App\Models\Perusahaan;
use App\Models\User;
use App\Models\Visitasi;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class VisitasiService
{
    /**
     * @return array{view: string, data: array}
     */
    public function indexPayload(): array
    {
        $role = activeRole();
        $user = getInfoLogin();
        abort_unless($user instanceof User, 401);
        $data = $this->baseData('Visitasi');

        if ($role === 'Koordinator_Magang' || $role === 'Super_Admin') {
            return $this->indexPayloadForKoorMagang($role, $data);
        }

        if ($role === 'Koordinator_Jurusan') {
            return $this->indexPayloadForKoorJurusan($role, $user, $data);
        }

        if ($role === 'Koordinator_Prodi') {
            return $this->indexPayloadForKoorProdi($role, $user, $data);
        }

        return $this->indexPayloadForDosen($role, $user, $data);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{view: string, data: array}
     */
    private function indexPayloadForKoorMagang(string $role, array $data): array
    {
        $filterPeriode = \App\Models\PeriodeMagang::orderByDesc('id')->get();
        $periodeAktif = $filterPeriode->firstWhere('is_active', true);
        $selectedPeriode = request('periode')
            ? (int) request('periode')
            : $periodeAktif?->id;

        // Ambil IDs visitasi untuk periode yang dipilih (aman, tidak withCount bertingkat)
        // Kelompok lama tanpa id_periode_magang ikut saat filter = periode aktif.
        $visitasiIdsPeriode = $selectedPeriode
            ? Visitasi::whereHas('kelompokMagang', function ($q) use ($selectedPeriode, $periodeAktif) {
                $q->where(function ($w) use ($selectedPeriode, $periodeAktif) {
                    $w->where('id_periode_magang', $selectedPeriode);
                    if ($periodeAktif && (int) $selectedPeriode === (int) $periodeAktif->id) {
                        $w->orWhereNull('id_periode_magang');
                    }
                });
            })->pluck('id')
            : collect();

        $dosens = $this->dosensWithVisitasiCounts($visitasiIdsPeriode);
        $allDosens = Dosen::orderBy('nama_dosen')->get();

        // allPerusahaans dan antrianPublish selalu pakai periode aktif (bukan filter pilihan)
        $idPeriodeAktif = $periodeAktif?->id;

        $allPerusahaans = Perusahaan::with([
            'kelompokMagangs' => fn ($q) => $q->whereDoesntHave('visitasi')
                ->where('status', 'berjalan')
                ->tap(fn ($sq) => $this->constrainKelompokPeriodeOnKelompok($sq, $idPeriodeAktif))
                ->with('dosen'),
        ])->whereHas('kelompokMagangs', fn ($q) => $q->whereDoesntHave('visitasi')
            ->where('status', 'berjalan')
            ->tap(fn ($sq) => $this->constrainKelompokPeriodeOnKelompok($sq, $idPeriodeAktif))
        )
            ->orderBy('nama_perusahaan')
            ->get();

        $antrianPublish = Visitasi::with(['dosen', 'perusahaan', 'kelompokMagang'])
            ->whereNull('published_at')
            ->tap(fn ($q) => $this->constrainKelompokPeriode($q, $idPeriodeAktif))
            ->orderBy('tanggal_penugasan', 'asc')
            ->get();

        $filterProdi = ProgramStudi::orderBy('nama')->get();

        return [
            'view' => 'administrator.visitasi.index',
            'data' => array_merge($data, compact(
                'role', 'dosens', 'allDosens', 'allPerusahaans', 'antrianPublish',
                'filterProdi', 'filterPeriode', 'selectedPeriode'
            )),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{view: string, data: array}
     */
    private function indexPayloadForKoorJurusan(string $role, User $user, array $data): array
    {
        $jurusanId = $user->userable?->programStudi?->jurusan_id;
        [$filterPeriode, $selectedPeriode] = $this->resolvePeriodeFilter();

        $visitasiIdsPeriode = $selectedPeriode
            ? Visitasi::whereHas('kelompokMagang', fn ($q) => $q->where('id_periode_magang', $selectedPeriode))
                ->whereHas('kelompokMagang.mahasiswas.programStudi', fn ($q) => $q->where('jurusan_id', $jurusanId))
                ->whereNotNull('published_at')
                ->pluck('id')
            : collect();

        $dosens = $this->dosensWithVisitasiCounts($visitasiIdsPeriode, onlyWithVisitasi: true);
        $antrianPublish = collect();
        $filterProdi = ProgramStudi::orderBy('nama')->get();

        return [
            'view' => 'administrator.visitasi.index',
            'data' => array_merge($data, compact('role', 'dosens', 'antrianPublish', 'filterPeriode', 'selectedPeriode', 'filterProdi')),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{view: string, data: array}
     */
    private function indexPayloadForKoorProdi(string $role, User $user, array $data): array
    {
        $prodiId = $user->userable?->id_program_studi;
        [$filterPeriode, $selectedPeriode] = $this->resolvePeriodeFilter();

        $visitasiIdsPeriode = $selectedPeriode
            ? Visitasi::whereHas('kelompokMagang', fn ($q) => $q->where('id_periode_magang', $selectedPeriode))
                ->whereHas('kelompokMagang.mahasiswas', fn ($q) => $q->where('id_program_studi', $prodiId))
                ->whereNotNull('published_at')
                ->pluck('id')
            : collect();

        $dosens = $this->dosensWithVisitasiCounts($visitasiIdsPeriode, onlyWithVisitasi: true);
        $antrianPublish = collect();
        $filterProdi = ProgramStudi::orderBy('nama')->get();

        return [
            'view' => 'administrator.visitasi.index',
            'data' => array_merge($data, compact('role', 'dosens', 'antrianPublish', 'filterPeriode', 'selectedPeriode', 'filterProdi')),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{view: string, data: array}
     */
    private function indexPayloadForDosen(string $role, User $user, array $data): array
    {
        // Dosen: tampilkan semua penugasan published milik dosen (seperti sebelum filter periode Rouf-2).
        // Filter periode ketat membuat data hilang jika id_periode_magang kelompok null / beda periode.
        $dosenId = $user->userable?->id;
        abort_unless($dosenId, 403, 'Akun dosen tidak terhubung ke data dosen.');

        $visitasis = Visitasi::with(['perusahaan', 'kelompokMagang'])
            ->where('id_dosen', $dosenId)
            ->whereNotNull('published_at')
            ->orderBy('tanggal_penugasan', 'desc')
            ->get();

        return [
            'view' => 'administrator.visitasi.index',
            'data' => array_merge($data, compact('role', 'visitasis')),
        ];
    }

    /**
     * @return array{0: \Illuminate\Support\Collection, 1: int|null}
     */
    private function resolvePeriodeFilter(): array
    {
        $filterPeriode = \App\Models\PeriodeMagang::orderByDesc('id')->get();
        $periodeAktif = $filterPeriode->firstWhere('is_active', true);
        $selectedPeriode = request('periode')
            ? (int) request('periode')
            : $periodeAktif?->id;

        return [$filterPeriode, $selectedPeriode];
    }

    private function dosensWithVisitasiCounts(Collection $visitasiIdsPeriode, bool $onlyWithVisitasi = false): Collection
    {
        $query = Dosen::withCount([
            'visitasis as total_lokasi' => fn ($q) => $q->whereIn('id', $visitasiIdsPeriode),
            'visitasis as selesai_count' => fn ($q) => $q->whereIn('id', $visitasiIdsPeriode)->where('status_visitasi', 'selesai'),
            'visitasis as belum_publish_count' => fn ($q) => $q->whereIn('id', $visitasiIdsPeriode)->whereNull('published_at'),
        ]);

        if ($onlyWithVisitasi) {
            $query->whereHas('visitasis', fn ($q) => $q->whereIn('id', $visitasiIdsPeriode));
        }

        return $query->orderBy('nama_dosen')->get();
    }

    public function exportExcel(array $filters): BinaryFileResponse
    {
        $filename = 'visitasi_export_excel_'.now()->format('Y-m-d').'.xlsx';

        return Excel::download(new VisitasiExport($filters), $filename);
    }

    public function kelompokByPerusahaan(int $idPerusahaan): Collection
    {
        $perusahaan = Perusahaan::findOrFail($idPerusahaan);
        $idPeriodeAktif = \App\Models\PeriodeMagang::where('is_active', true)->value('id');

        return KelompokMagang::with('dosen')
            ->where('id_perusahaan', $perusahaan->id)
            ->where('status', 'berjalan')
            ->tap(fn ($q) => $this->constrainKelompokPeriodeOnKelompok($q, $idPeriodeAktif))
            ->whereDoesntHave('visitasi')
            ->get()
            ->map(fn ($k) => [
                'id' => $k->id,
                'nama_kelompok' => $k->nama_kelompok,
                'dosen_pembimbing' => $k->dosen?->nama_dosen ?? '-',
            ]);
    }

    /**
     * @param  array{tanggal_penugasan: string, kelompoks: array<int, array{id_kelompok: int, id_dosen: int}>}  $data
     */
    public function assign(array $data): void
    {
        DB::beginTransaction();

        try {
            foreach ($data['kelompoks'] as $item) {
                $kelompok = KelompokMagang::with('perusahaan')->findOrFail($item['id_kelompok']);

                $duplicate = Visitasi::where('id_kelompok_magang', $kelompok->id)->exists();
                if ($duplicate) {
                    throw new RuntimeException("Kelompok {$kelompok->nama_kelompok} sudah memiliki assignment visitasi.");
                }

                Visitasi::create([
                    'id_kelompok_magang' => $kelompok->id,
                    'id_perusahaan' => $kelompok->id_perusahaan,
                    'id_dosen' => $item['id_dosen'],
                    'tanggal_penugasan' => $data['tanggal_penugasan'],
                    'status_visitasi' => 'ditugaskan',
                ]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e instanceof RuntimeException ? $e : new RuntimeException($e->getMessage());
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function detailDosenPayload(Dosen $dosen): array
    {
        $idPeriode = request('periode')
            ? (int) request('periode')
            : \App\Models\PeriodeMagang::where('is_active', true)->value('id');

        $dosen->load([
            'visitasis' => fn ($q) => $q
                ->tap(fn ($sq) => $this->constrainKelompokPeriode($sq, $idPeriode))
                ->with(['perusahaan.pembimbingLapang', 'kelompokMagang.mahasiswas', 'dosen']),
        ]);

        return array_merge($this->baseData('Visitasi - '.$dosen->nama_dosen, [
            ['title' => 'Visitasi', 'url' => route('apps.visitasi')],
            ['title' => $dosen->nama_dosen, 'is_active' => true],
        ]), compact('dosen', 'idPeriode'));
    }

    /**
     * @return array<string, mixed>
     */
    public function detailPerusahaanPayload(Visitasi $visitasi): array
    {
        $visitasi->load(['perusahaan.pembimbingLapang', 'dosen', 'kelompokMagang.mahasiswas']);

        $role = activeRole();

        // Authorization: Dosen hanya bisa lihat visitasi yang di-publish dan miliknya
        if ($role === 'Dosen_Pembimbing') {
            $dosenId = getInfoLogin()?->userable?->id;
            abort_unless($dosenId, 401);
            abort_unless(
                $visitasi->id_dosen === $dosenId && $visitasi->published_at !== null,
                403,
                'Anda tidak memiliki akses ke visitasi ini.'
            );
        }

        // Koordinator Jurusan/Prodi hanya bisa lihat visitasi yang sudah dipublish
        if (in_array($role, ['Koordinator_Jurusan', 'Koordinator_Prodi'])) {
            abort_unless(
                $visitasi->published_at !== null,
                403,
                'Visitasi ini belum dipublish.'
            );
        }

        return array_merge($this->baseData('Visitasi - '.$visitasi->perusahaan->nama_perusahaan, [
            ['title' => 'Visitasi', 'url' => route('apps.visitasi')],
            ['title' => $visitasi->perusahaan->nama_perusahaan, 'is_active' => true],
        ]), compact('visitasi'));
    }

    public function prepareShow(Visitasi $visitasi): Visitasi
    {
        return $visitasi->load(['perusahaan', 'dosen', 'kelompokMagang']);
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<int, UploadedFile>  $files
     */
    public function update(Visitasi $visitasi, array $data, array $files = []): Visitasi
    {
        $paths = json_decode($visitasi->dokumentasi_visitasi ?: '[]', true);
        if (! is_array($paths)) {
            $paths = [];
        }

        $directory = public_path('storage/images/visitasi');
        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        foreach ($files as $file) {
            if (! $file instanceof UploadedFile || ! $file->isValid()) {
                continue;
            }

            $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move($directory, $filename);
            $paths[] = 'images/visitasi/'.$filename;
        }

        $update = [
            'tanggal_visitasi' => $data['tanggal_visitasi'] ?? null,
            'catatan' => $data['catatan'] ?? null,
            'dokumentasi_visitasi' => $paths ? json_encode(array_values($paths)) : null,
        ];

        if (activeRole() === 'Dosen_Pembimbing') {
            if (! empty($data['tanggal_visitasi']) && ! empty($data['catatan']) && $paths) {
                $update['status_visitasi'] = 'selesai';
            }
        } else {
            $update['tanggal_penugasan'] = $data['tanggal_penugasan'] ?? $visitasi->tanggal_penugasan;
            $update['id_dosen'] = $data['id_dosen'] ?? $visitasi->id_dosen;
            $update['status_visitasi'] = $data['status_visitasi'] ?? $visitasi->status_visitasi;
        }

        $visitasi->update($update);

        return $visitasi->fresh();
    }

    /**
     * @return array{message: string, published_at: string}
     */
    public function publish(Visitasi $visitasi): array
    {
        if ($visitasi->published_at) {
            throw new RuntimeException('Penugasan ini sudah dipublish.');
        }

        $visitasi->forceFill(['published_at' => now()])->save();

        return [
            'message' => 'Penugasan berhasil dipublish.',
            'published_at' => $visitasi->fresh()->published_at->format('d/m/Y H:i'),
        ];
    }

    public function unpublish(Visitasi $visitasi): void
    {
        if (! $visitasi->published_at) {
            throw new RuntimeException('Penugasan ini belum dipublish.');
        }

        if ($visitasi->status_visitasi === 'selesai') {
            throw new RuntimeException('Penugasan yang sudah selesai tidak bisa di-unpublish.');
        }

        $visitasi->forceFill(['published_at' => null])->save();
    }

    public function publishSemua(): int
    {
        $idPeriodeAktif = \App\Models\PeriodeMagang::where('is_active', true)->value('id');

        $query = Visitasi::whereNull('published_at')
            ->tap(fn ($q) => $this->constrainKelompokPeriode($q, $idPeriodeAktif));

        $count = $query->count();

        if ($count === 0) {
            throw new RuntimeException('Tidak ada penugasan yang perlu dipublish.');
        }

        $query->update(['published_at' => now()]);

        return $count;
    }

    public function delete(Visitasi $visitasi): void
    {
        if ($visitasi->status_visitasi !== 'ditugaskan') {
            throw new RuntimeException('Visitasi yang sudah selesai tidak dapat dihapus.');
        }

        $visitasi->delete();
    }

    public function deleteImage(Visitasi $visitasi, int $key): void
    {
        $role = activeRole();

        // Koordinator dan Super Admin boleh hapus foto kapanpun
        if (! in_array($role, ['Koordinator_Magang', 'Super_Admin'])) {
            // Role lain (Dosen, dll): tidak boleh hapus foto visitasi yang sudah selesai
            if ($visitasi->status_visitasi === 'selesai') {
                abort(403, 'Foto visitasi yang sudah selesai tidak dapat dihapus.');
            }

            // Dosen hanya boleh hapus foto visitasi miliknya
            if ($role === 'Dosen_Pembimbing') {
                $dosenId = getInfoLogin()?->userable?->id;
                abort_unless(
                    $dosenId && $visitasi->id_dosen === $dosenId,
                    403,
                    'Anda tidak memiliki akses untuk menghapus foto ini.'
                );
            }
        }

        $paths = json_decode($visitasi->dokumentasi_visitasi ?: '[]', true);
        if (! is_array($paths) || ! isset($paths[$key])) {
            abort(404, 'Foto tidak ditemukan.');
        }

        $relative = ltrim(str_replace('\\', '/', (string) $paths[$key]), '/');
        $publicFile = public_path('storage/'.$relative);
        $legacyFile = storage_path('app/public/'.$relative);

        if (is_file($publicFile)) {
            File::delete($publicFile);
        } elseif (is_file($legacyFile)) {
            File::delete($legacyFile);
        }

        unset($paths[$key]);
        $visitasi->update(['dokumentasi_visitasi' => $paths ? json_encode(array_values($paths)) : null]);
    }

    /**
     * Filter visitasi lewat relasi kelompok ke periode aktif,
     * tetap menyertakan kelompok lama yang id_periode_magang-nya masih null.
     *
     * @param  \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Relations\Relation  $query
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Relations\Relation
     */
    private function constrainKelompokPeriode($query, ?int $idPeriode)
    {
        if (! $idPeriode) {
            return $query;
        }

        return $query->whereHas('kelompokMagang', function ($sq) use ($idPeriode) {
            $sq->where(function ($w) use ($idPeriode) {
                $w->where('id_periode_magang', $idPeriode)
                    ->orWhereNull('id_periode_magang');
            });
        });
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Relations\Relation  $query
     * @return \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Relations\Relation
     */
    private function constrainKelompokPeriodeOnKelompok($query, ?int $idPeriode)
    {
        if (! $idPeriode) {
            return $query;
        }

        return $query->where(function ($w) use ($idPeriode) {
            $w->where('id_periode_magang', $idPeriode)
                ->orWhereNull('id_periode_magang');
        });
    }

    /**
     * @param  array<int, array{title: string, url?: string, is_active?: bool}>  $extraBreadcrumbs
     * @return array{title: string, mods: string, breadcrumbs: array}
     */
    private function baseData(string $title, array $extraBreadcrumbs = []): array
    {
        return [
            'title' => $title,
            'mods' => ['visitasi', 'visitasi_input'],
            'breadcrumbs' => array_merge([
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
            ], $extraBreadcrumbs ?: [['title' => 'Visitasi', 'is_active' => true]]),
        ];
    }
}

<?php

namespace App\Services;

use App\Exports\PerusahaanExport;
use App\Http\Requests\Perusahaan\PerusahaanRequest;
use App\Imports\PerusahaanImport;
use App\Models\KelompokMagang;
use App\Models\Perusahaan;
use App\Models\PerusahaanGaleri;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PerusahaanService
{
    private string $logoPath;

    private string $galeriPath;

    public function __construct()
    {
        $this->logoPath = public_path('storage/images/perusahaan/logo');
        $this->galeriPath = public_path('storage/images/perusahaan/galeri');
    }

    /**
     * @return array{perusahaan: Collection}
     */
    public function listForIndex(): array
    {
        return [
            'perusahaan' => Perusahaan::with(['kelompokMagangs.mahasiswaKetua.programStudi'])
                ->withCount('galeris')
                ->get(),
        ];
    }

    /**
     * @return array{perusahaan: Collection, idProdiMahasiswa: ?int}
     */
    public function listForMahasiswa(?object $mahasiswa): array
    {
        $query = Perusahaan::query();

        // Visibility berdasarkan jurusan yang sama
        $idJurusan = null;
        if ($mahasiswa && method_exists($mahasiswa, 'loadMissing')) {
            $mahasiswa->loadMissing('programStudi');
            $idJurusan = $mahasiswa->programStudi?->jurusan_id;
        } elseif ($mahasiswa && isset($mahasiswa->programStudi)) {
            $idJurusan = $mahasiswa->programStudi->jurusan_id ?? null;
        }

        if ($idJurusan) {
            // Perusahaan tanpa link prodi (data baru) terlihat semua;
            // yang masih punya link legacy difilter via jurusan_id prodi.
            $query->where(function ($q) use ($idJurusan) {
                $q->whereDoesntHave('programStudis')
                    ->orWhereHas('programStudis', fn ($p) => $p->where('jurusan_id', $idJurusan));
            });
        }

        return [
            'perusahaan' => $query->withCount('kelompokMagangs')->get(),
            'idProdiMahasiswa' => $mahasiswa?->id_program_studi,
        ];
    }

    /**
     * @return array{perusahaan: Perusahaan, idProdiMahasiswa: ?int, sisaKuota: int, totalKuota: int}
     */
    public function detailForMahasiswa(Perusahaan $perusahaan, ?object $mahasiswa): array
    {
        // Cek jurusan yang sama (atau perusahaan tanpa link prodi)
        if ($mahasiswa && method_exists($mahasiswa, 'loadMissing')) {
            $mahasiswa->loadMissing('programStudi');
            $idJurusan = $mahasiswa->programStudi?->jurusan_id;

            if ($idJurusan) {
                $hasLinks = $perusahaan->programStudis()->exists();
                $allowed = ! $hasLinks || $perusahaan->programStudis()
                    ->where('jurusan_id', $idJurusan)
                    ->exists();

                if (! $allowed) {
                    abort(404);
                }
            }
        }

        $perusahaan->load(['galeris']);

        $terpakai = KelompokMagang::where('id_perusahaan', $perusahaan->id)->count();
        $totalKuota = (int) $perusahaan->kuota_kelompok;
        $sisaKuota = max(0, $totalKuota - $terpakai);

        return [
            'perusahaan' => $perusahaan,
            'idProdiMahasiswa' => $mahasiswa?->id_program_studi,
            'sisaKuota' => $sisaKuota,
            'totalKuota' => $totalKuota,
        ];
    }

    public function create(PerusahaanRequest $request): Perusahaan
    {
        $payload = $this->perusahaanPayload($request);
        $payload['sisa_kuota_kelompok'] = $request->kuota_kelompok;

        if ($request->hasFile('logo')) {
            $payload['logo'] = $this->storeImage($request->file('logo'), $this->logoPath);
        }

        $perusahaan = Perusahaan::create($payload);

        $this->syncUserForPerusahaan($perusahaan);
        $this->storeGaleriFiles($request, $perusahaan);

        return $perusahaan;
    }

    public function show(Perusahaan $perusahaan): array
    {
        $perusahaan->load(['galeris', 'perusahaanProdis.programStudi']);

        return array_merge($perusahaan->toArray(), [
            'kelompok_terdaftar' => $this->kelompokTerdaftarByProdi($perusahaan),
        ]);
    }

    public function update(Perusahaan $perusahaan, PerusahaanRequest $request): void
    {
        $terpakai = KelompokMagang::where('id_perusahaan', $perusahaan->id)->count();

        if ($request->kuota_kelompok < $terpakai) {
            throw new \RuntimeException(
                "Kuota kelompok tidak boleh kurang dari jumlah kelompok terpakai ({$terpakai})"
            );
        }

        $payload = $this->perusahaanPayload($request);
        // sisa = kuota − total kelompok terdaftar
        $payload['sisa_kuota_kelompok'] = max(0, (int) $request->kuota_kelompok - $terpakai);

        if ($request->hasFile('logo')) {
            $this->deleteFile($this->logoPath, $perusahaan->logo);
            $payload['logo'] = $this->storeImage($request->file('logo'), $this->logoPath);
        }

        $perusahaan->update($payload);

        $this->syncUserForPerusahaan($perusahaan);
        $this->storeGaleriFiles($request, $perusahaan);
    }

    public function delete(Perusahaan $perusahaan): void
    {
        $user = $perusahaan->user;
        $this->deleteFile($this->logoPath, $perusahaan->logo);

        foreach ($perusahaan->galeris as $galeri) {
            $this->deleteFile($this->galeriPath, $galeri->file);
        }

        $perusahaan->delete();
        $user?->delete();
    }

    public function destroyGaleri(PerusahaanGaleri $galeri): void
    {
        $this->deleteFile($this->galeriPath, $galeri->file);
        $galeri->delete();
    }

    public function import(UploadedFile $file): void
    {
        Excel::import(new PerusahaanImport, $file);
    }

    public function exportExcel(): BinaryFileResponse
    {
        return Excel::download(new PerusahaanExport, 'Data Perusahaan.xlsx');
    }

    private function perusahaanPayload(PerusahaanRequest $request): array
    {
        return [
            'nama_perusahaan' => $request->nama_perusahaan,
            'alamat' => $request->alamat,
            'email' => $request->email,
            'telp' => $request->telp,
            'deskripsi_perusahaan' => $request->deskripsi_perusahaan,
            'kuota_kelompok' => $request->kuota_kelompok,
            'hanya_individu' => $request->boolean('hanya_individu'),
            'wajib_proposal' => $request->boolean('wajib_proposal'),
        ];
    }

    private function syncUserForPerusahaan(Perusahaan $perusahaan): void
    {
        $user = $perusahaan->user;
        $username = $this->uniqueUsername($perusahaan, $user?->id);
        $email = $perusahaan->email;

        if ($email && User::where('email', $email)->when($user, fn ($query) => $query->where('id', '!=', $user->id))->exists()) {
            $email = null;
        }

        $payload = [
            'name' => $perusahaan->nama_perusahaan,
            'username' => $username,
            'email' => $email,
            'userable_type' => Perusahaan::class,
            'userable_id' => $perusahaan->id,
        ];

        if (! $user) {
            $user = User::create($payload + [
                'password' => Hash::make('Poliwangi@1234'),
            ]);
        } else {
            $user->update($payload);
        }

        $user->assignRole('Pembimbing_Lapang');
        $perusahaan->syncPembimbingLapangAccount();
    }

    /**
     * Jumlah kelompok terdaftar per prodi (berdasarkan prodi ketua kelompok).
     *
     * @return array<int, array{id_program_studi: int, nama_program_studi: string, jumlah_kelompok: int}>
     */
    private function kelompokTerdaftarByProdi(Perusahaan $perusahaan): array
    {
        return KelompokMagang::query()
            ->where('id_perusahaan', $perusahaan->id)
            ->with(['mahasiswaKetua.programStudi'])
            ->get()
            ->groupBy(fn (KelompokMagang $kelompok) => $kelompok->mahasiswaKetua?->id_program_studi)
            ->filter(fn ($group, $prodiId) => filled($prodiId))
            ->map(function ($kelompoks, $prodiId) {
                $prodi = $kelompoks->first()->mahasiswaKetua?->programStudi;

                return [
                    'id_program_studi' => (int) $prodiId,
                    'nama_program_studi' => $prodi?->nama ?? '-',
                    'jumlah_kelompok' => $kelompoks->count(),
                ];
            })
            ->sortBy('nama_program_studi')
            ->values()
            ->all();
    }

    private function uniqueUsername(Perusahaan $perusahaan, ?int $userId = null): string
    {
        $base = Str::slug($perusahaan->nama_perusahaan);
        $base = $base !== '' ? $base : 'perusahaan-'.$perusahaan->id;
        $username = $base;
        $suffix = 2;

        while (User::where('username', $username)->when($userId, fn ($query) => $query->where('id', '!=', $userId))->exists()) {
            $username = $base.'-'.$suffix;
            $suffix++;
        }

        return $username;
    }

    private function storeGaleriFiles(PerusahaanRequest $request, Perusahaan $perusahaan): void
    {
        if (! $request->hasFile('galeri')) {
            return;
        }

        foreach ($request->file('galeri') as $file) {
            $filename = $this->storeImage($file, $this->galeriPath);

            PerusahaanGaleri::create([
                'id_perusahaan' => $perusahaan->id,
                'file' => $filename,
            ]);
        }
    }

    private function storeImage(UploadedFile $file, string $directory): string
    {
        if (! is_dir($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $filename = time().'_'.rand(100000, 999999).'.'.$file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return $filename;
    }

    private function deleteFile(string $directory, ?string $filename): void
    {
        if (! $filename) {
            return;
        }

        $path = $directory.DIRECTORY_SEPARATOR.$filename;

        if (file_exists($path)) {
            File::delete($path);
        }
    }
}

<?php

namespace App\Services;

use App\Exports\MahasiswaExport;
use App\Imports\MahasiswaImport;
use App\Models\Mahasiswa;
use App\Models\PeriodeMagang;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MahasiswaService
{
    /**
     * @param  array{program_studi?: string, tahun_akademik?: string}  $filters
     * @return array{mhs: Collection, prodi: Collection, tahunOptions: Collection, filterTahun: string, filterProdi: string}
     */
    public function listForIndex(array $filters): array
    {
        $filterProdi = $filters['program_studi'] ?? 'semua';
        $filterTahun = $filters['tahun_akademik'] ?? 'semua';

        $query = Mahasiswa::with(['programStudi', 'kelompokMagang']);

        if (filled($filterProdi) && $filterProdi !== 'semua') {
            $query->where('id_program_studi', $filterProdi);
        }

        if (filled($filterTahun) && $filterTahun !== 'semua') {
            $query->where('tahun_akademik', $filterTahun);
        }

        $tahunOptions = Mahasiswa::query()
            ->select('tahun_akademik')
            ->whereNotNull('tahun_akademik')
            ->distinct()
            ->orderByDesc('tahun_akademik')
            ->pluck('tahun_akademik');

        return [
            'mhs' => $query->get(),
            'prodi' => ProgramStudi::all(),
            'tahunOptions' => $tahunOptions,
            'filterTahun' => $filterTahun,
            'filterProdi' => $filterProdi,
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Mahasiswa
    {
        if (Mahasiswa::where('nim', $data['nim'])->exists()) {
            throw new \RuntimeException('NIM sudah digunakan');
        }

        $mhs = Mahasiswa::create($this->mahasiswaPayload($data));
        $this->syncUserForMahasiswa($mhs);

        return $mhs;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Mahasiswa $mahasiswa, array $data): void
    {
        $mahasiswa->update($this->mahasiswaPayload($data));
        $this->updateUserForMahasiswa($mahasiswa);
    }

    public function delete(Mahasiswa $mahasiswa): void
    {
        $mahasiswa->user()?->delete();
        $mahasiswa->delete();
    }

    public function import(UploadedFile $file): int
    {
        // Import besar + bcrypt per baris mudah lewat default 30s.
        if (function_exists('set_time_limit')) {
            set_time_limit(300);
        }

        $path = $file->getRealPath();
        if ($path === false || $path === '') {
            throw ValidationException::withMessages([
                'file' => 'File upload tidak dapat dibaca. Unggah ulang file Excel.',
            ]);
        }

        $sheetIndex = $this->resolveMahasiswaSheetIndex($path);

        $import = (new MahasiswaImport)->onlySheetIndex($sheetIndex);
        Excel::import($import, $file);

        return $import->imported;
    }

    public function exportExcel(): BinaryFileResponse
    {
        return Excel::download(new MahasiswaExport, 'Data Mahasiswa.xlsx');
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function mahasiswaPayload(array $data): array
    {
        $prodi = ProgramStudi::findOrFail($data['id_program_studi']);
        $periodeAktif = PeriodeMagang::where('id_jurusan', $prodi->jurusan_id)
            ->where('is_active', true)
            ->first();

        return [
            'kelas' => $data['kelas'] ?: null,
            'nim' => $data['nim'],
            'nama_mhs' => $data['nama_mhs'],
            'jenis_kelamin' => ($data['jenis_kelamin'] ?? null) ?: null,
            'email' => ($data['email'] ?? null) ?: null,
            'telp' => ($data['telp'] ?? null) ?: null,
            'semester' => ($data['semester'] ?? null) ?: null,
            'tahun_akademik' => $periodeAktif?->tahun_akademik,
            'alamat' => ($data['alamat'] ?? null) ?: null,
            'id_program_studi' => $data['id_program_studi'],
        ];
    }

    private function syncUserForMahasiswa(Mahasiswa $mahasiswa): void
    {
        $existingUser = User::where('username', $mahasiswa->nim)->first();

        if (! $existingUser && $mahasiswa->email) {
            $existingUser = User::where('email', $mahasiswa->email)->first();
        }

        if (! $existingUser) {
            $user = User::create([
                'name' => $mahasiswa->nama_mhs,
                'username' => $mahasiswa->nim,
                'email' => $mahasiswa->email,
                'password' => Hash::make($mahasiswa->nim),
                'userable_type' => Mahasiswa::class,
                'userable_id' => $mahasiswa->id,
            ]);
            $user->assignRole('Mahasiswa');

            return;
        }

        if (is_null($existingUser->userable_id) && is_null($existingUser->userable_type)) {
            $existingUser->update([
                'name' => $mahasiswa->nama_mhs,
                'username' => $mahasiswa->nim,
                'email' => $mahasiswa->email,
                'password' => Hash::make($mahasiswa->nim),
                'userable_id' => $mahasiswa->id,
                'userable_type' => Mahasiswa::class,
            ]);
            $existingUser->assignRole('Mahasiswa');
        }
    }

    private function updateUserForMahasiswa(Mahasiswa $mahasiswa): void
    {
        $user = $mahasiswa->user;

        if (is_null($user)) {
            $this->syncUserForMahasiswa($mahasiswa);

            return;
        }

        $existingUser = User::where('username', $mahasiswa->nim)
            ->where('id', '!=', $user->id)
            ->first();

        if ($existingUser) {
            return;
        }

        $updateData = [
            'name' => $mahasiswa->nama_mhs,
            'username' => $mahasiswa->nim,
            'email' => $mahasiswa->email,
        ];

        if ($user->username !== $mahasiswa->nim) {
            $updateData['password'] = Hash::make($mahasiswa->nim);
        }

        $user->update($updateData);
    }

    private function resolveMahasiswaSheetIndex(string $path): int
    {
        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($path);
        $names = $reader->listWorksheetNames($path);

        foreach ($names as $index => $name) {
            if (strcasecmp(trim($name), 'Mahasiswa') === 0) {
                return (int) $index;
            }
        }

        return 0;
    }
}

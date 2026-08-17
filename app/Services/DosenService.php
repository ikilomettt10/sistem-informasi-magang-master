<?php

namespace App\Services;

use App\Exports\DosenExport;
use App\Http\Requests\Dosen\DosenRequest;
use App\Imports\DosenImport;
use App\Models\Dosen;
use App\Models\Jurusan;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DosenService
{
    /**
     * @return array{dataDosen: Collection, jurusans: Collection}
     */
    public function listForIndex(): array
    {
        $scopedJurusanId = $this->resolveScopedJurusanId();

        $query = Dosen::with(['jurusan', 'user']);
        if ($scopedJurusanId !== null) {
            $query->where('id_jurusan', $scopedJurusanId);
        }

        $jurusansQuery = Jurusan::query()->orderBy('kode');
        if ($scopedJurusanId !== null) {
            $jurusansQuery->where('id', $scopedJurusanId);
        }

        return [
            'dataDosen' => $query->get(),
            'jurusans' => $jurusansQuery->get(),
        ];
    }

    public function create(DosenRequest $request): Dosen
    {
        $this->assertJurusanAllowed((int) $request->id_jurusan);

        $username = dosenAccountUsername(null, $request->nip);
        if ($username && User::where('username', $username)->exists()) {
            throw new \RuntimeException('Username telah terpakai');
        }

        $dosen = Dosen::create($this->dosenPayload($request));
        $this->syncUserForDosen($dosen);

        return $dosen;
    }

    public function update(Dosen $dosen, DosenRequest $request): void
    {
        $this->assertJurusanAllowed((int) $request->id_jurusan);

        $dosen->update($this->dosenPayload($request));
        $this->updateUserForDosen($dosen);
    }

    public function delete(Dosen $dosen): void
    {
        $dosen->user()?->delete();
        $dosen->delete();
    }

    public function import(UploadedFile $file): int
    {
        $scopedJurusanId = $this->requireScopedJurusanIdForWrite();

        $sheetIndex = $this->resolveDosenSheetIndex($file->getRealPath());

        $import = (new DosenImport)->onlySheetIndex($sheetIndex);
        if ($scopedJurusanId !== null) {
            $import->onlyJurusanId($scopedJurusanId);
        }

        Excel::import($import, $file);

        return $import->imported;
    }

    public function exportExcel(): BinaryFileResponse
    {
        return Excel::download(new DosenExport, 'Data Dosen.xlsx');
    }

    public function resolveScopedJurusanId(): ?int
    {
        if (! isActiveRole('Koordinator_Magang')) {
            return null;
        }

        return resolveUserJurusanId();
    }

    public function assertDosenAccessible(Dosen $dosen): void
    {
        $scopedId = $this->resolveScopedJurusanId();
        if ($scopedId === null) {
            return;
        }

        if ((int) $dosen->id_jurusan !== $scopedId) {
            abort(403, 'Anda tidak dapat mengelola dosen dari jurusan lain.');
        }
    }

    private function dosenPayload(DosenRequest $request): array
    {
        return [
            'nip' => $request->nip,
            'jenis_nomor' => normalizeJenisNomorDosen($request->jenis_nomor),
            'nidn' => filled($request->nidn) ? $request->nidn : null,
            'nama_dosen' => $request->nama_dosen,
            'email' => $request->email,
            'jenis_kelamin' => $request->jenis_kelamin,
            'telp' => $request->telp ?? '',
            'alamat' => $request->alamat ?? '',
            'bidang_keahlian' => $request->bidang_keahlian ?? '',
            'id_jurusan' => $request->id_jurusan,
        ];
    }

    private function requireScopedJurusanIdForWrite(): ?int
    {
        $scopedId = $this->resolveScopedJurusanId();
        if ($scopedId === null && isActiveRole('Koordinator_Magang')) {
            throw ValidationException::withMessages([
                'file' => 'Akun Koordinator Magang belum tertaut ke jurusan. Tidak dapat menambah atau mengimport dosen.',
            ]);
        }

        return $scopedId;
    }

    private function assertJurusanAllowed(int $jurusanId): void
    {
        $scopedId = $this->requireScopedJurusanIdForWrite();
        if ($scopedId === null) {
            return;
        }

        if ($jurusanId !== $scopedId) {
            throw ValidationException::withMessages([
                'id_jurusan' => 'Anda hanya dapat menambahkan atau mengubah dosen untuk jurusan Anda.',
            ]);
        }
    }

    private function syncUserForDosen(Dosen $dosen): void
    {
        $username = dosenAccountUsername($dosen);
        if (! $username) {
            return;
        }

        $existingUser = User::where('username', $username)
            ->orWhere('email', $dosen->email)
            ->first();

        if (! $existingUser) {
            $user = User::create([
                'name' => $dosen->nama_dosen,
                'username' => $username,
                'email' => $dosen->email,
                'password' => Hash::make($username),
                'userable_type' => Dosen::class,
                'userable_id' => $dosen->id,
            ]);
            $user->assignRole('Dosen_Pembimbing');

            return;
        }

        $canLink = is_null($existingUser->userable_type)
            || (
                $existingUser->userable_type === Dosen::class
                && (int) $existingUser->userable_id === (int) $dosen->id
            );

        if ($canLink) {
            $existingUser->update([
                'name' => $dosen->nama_dosen,
                'username' => $username,
                'email' => $dosen->email,
                'userable_id' => $dosen->id,
                'userable_type' => Dosen::class,
            ]);
            $existingUser->assignRole('Dosen_Pembimbing');
        }
    }

    private function updateUserForDosen(Dosen $dosen): void
    {
        $user = $dosen->user;

        if (is_null($user)) {
            $this->syncUserForDosen($dosen);

            return;
        }

        $username = dosenAccountUsername($dosen);
        if (! $username) {
            return;
        }

        $existingUser = User::where('username', $username)
            ->where('id', '!=', $user->id)
            ->first();

        if ($existingUser) {
            return;
        }

        $user->update([
            'name' => $dosen->nama_dosen,
            'username' => $username,
            'email' => $dosen->email,
        ]);
        $user->assignRole('Dosen_Pembimbing');
    }

    private function resolveDosenSheetIndex(string $path): int
    {
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($path);
        foreach ($spreadsheet->getSheetNames() as $index => $name) {
            if (strcasecmp(trim($name), 'Dosen') === 0) {
                return (int) $index;
            }
        }

        return 0;
    }
}

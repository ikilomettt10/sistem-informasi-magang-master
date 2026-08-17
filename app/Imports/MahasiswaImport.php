<?php

namespace App\Imports;

use App\Models\Mahasiswa;
use App\Models\PeriodeMagang;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class MahasiswaImport implements ToModel, WithHeadingRow, WithMultipleSheets
{
    public int $imported = 0;

    private int $sheetIndex = 0;

    private bool $headerValidated = false;

    public function onlySheetIndex(int $index): self
    {
        $this->sheetIndex = $index;

        return $this;
    }

    public function sheets(): array
    {
        return [
            $this->sheetIndex => $this,
        ];
    }

    public function model(array $row)
    {
        $this->assertMahasiswaHeaders($row);

        $nim = $this->normalizeNim($this->cell($row, ['nim_wajib', 'nim']));
        if ($nim === '') {
            return null;
        }

        $nama = $this->cell($row, ['nama_wajib', 'nama', 'nama_mahasiswa']);
        $prodiRef = $this->cell($row, ['prodi_wajib', 'prodi', 'kode_prodi', 'program_studi', 'kode_program_studi']);
        $kelas = $this->cell($row, ['kelas_opsional', 'kelas']);
        $alamat = $this->cell($row, ['alamat_opsional', 'alamat']);
        $semester = $this->cell($row, ['semester_opsional', 'semester']);
        $email = $this->cell($row, ['email_opsional', 'email']);
        $telp = $this->cell($row, ['nomor_telepon_opsional', 'nomor_telepon', 'telp']);
        $jkRaw = $this->cell($row, ['jenis_kelamin_opsional', 'jenis_kelamin']);

        if ($nama === '' || $prodiRef === '') {
            throw ValidationException::withMessages([
                'file' => "Baris NIM {$nim}: data wajib belum lengkap (NIM, Nama, Prodi).",
            ]);
        }

        $programStudi = ProgramStudi::query()
            ->where(function ($q) use ($prodiRef) {
                $q->where('kode', $prodiRef)
                    ->orWhereRaw('LOWER(nama) = ?', [mb_strtolower($prodiRef)]);
            })
            ->first();

        if (! $programStudi) {
            throw ValidationException::withMessages([
                'file' => "Baris NIM {$nim}: prodi \"{$prodiRef}\" tidak ditemukan. Gunakan kode dari sheet Program Studi (contoh: TRPL).",
            ]);
        }

        $periodeAktif = PeriodeMagang::where('id_jurusan', $programStudi->jurusan_id)
            ->where('is_active', true)
            ->first();

        if (! $periodeAktif?->tahun_akademik) {
            throw ValidationException::withMessages([
                'file' => "Baris NIM {$nim}: belum ada periode Magang aktif untuk jurusan prodi tersebut.",
            ]);
        }

        $jenisKelamin = null;
        if ($jkRaw !== '') {
            $jenisKelamin = strtoupper($jkRaw) === 'P' ? 'P' : 'L';
        }

        if ($semester !== '' && ! in_array($semester, Mahasiswa::SEMESTER_OPTIONS, true)) {
            throw ValidationException::withMessages([
                'file' => "Baris NIM {$nim}: semester tidak valid.",
            ]);
        }

        $payload = [
            'kelas' => $kelas !== '' ? $kelas : null,
            'nim' => $nim,
            'nama_mhs' => $nama,
            'email' => $email !== '' ? $email : null,
            'jenis_kelamin' => $jenisKelamin,
            'telp' => $telp !== '' ? $telp : null,
            'semester' => $semester !== '' ? $semester : null,
            'tahun_akademik' => $periodeAktif->tahun_akademik,
            'alamat' => $alamat !== '' ? $alamat : null,
            'id_program_studi' => $programStudi->id,
        ];

        $mahasiswa = Mahasiswa::where('nim', $nim)->first();

        if ($mahasiswa) {
            $mahasiswa->update($payload);
        } else {
            $mahasiswa = Mahasiswa::create($payload);
        }

        $this->syncUser($mahasiswa);
        $this->imported++;

        return null;
    }

    private function assertMahasiswaHeaders(array $row): void
    {
        if ($this->headerValidated) {
            return;
        }

        $this->headerValidated = true;

        $keys = array_map('strval', array_keys($row));
        $hasNim = collect($keys)->contains(function (string $key) {
            return $key === 'nim' || str_starts_with($key, 'nim_');
        });

        if (! $hasNim) {
            $preview = collect($keys)->filter()->take(8)->implode(', ');

            throw ValidationException::withMessages([
                'file' => 'Sheet yang dibaca bukan template Mahasiswa (kolom NIM tidak ada). Header terbaca: '
                    .($preview !== '' ? $preview : '(kosong)')
                    .'. Isi data di sheet "Mahasiswa", bukan "Program Studi".',
            ]);
        }
    }

    private function cell(array $row, array $keys): string
    {
        foreach ($keys as $key) {
            if (array_key_exists($key, $row) && $row[$key] !== null && trim((string) $row[$key]) !== '') {
                return trim((string) $row[$key]);
            }
        }

        $prefix = explode('_', $keys[0])[0];
        foreach ($row as $key => $value) {
            if (! is_string($key) && ! is_int($key)) {
                continue;
            }
            $key = (string) $key;
            if (($key === $prefix || str_starts_with($key, $prefix.'_'))
                && $value !== null
                && trim((string) $value) !== '') {
                return trim((string) $value);
            }
        }

        return '';
    }

    private function normalizeNim(string $nim): string
    {
        if ($nim === '') {
            return '';
        }

        if (preg_match('/^\d+\.?\d*E[+\-]?\d+$/i', $nim)) {
            throw ValidationException::withMessages([
                'file' => "NIM \"{$nim}\" terbaca sebagai angka ilmiah. Format kolom NIM sebagai Teks di Excel.",
            ]);
        }

        if (preg_match('/^\d+\.0+$/', $nim)) {
            return preg_replace('/\.0+$/', '', $nim);
        }

        return $nim;
    }

    private function syncUser(Mahasiswa $mahasiswa): void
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
                'password' => $this->hashImportPassword($mahasiswa->nim),
                'userable_type' => Mahasiswa::class,
                'userable_id' => $mahasiswa->id,
            ]);
            $user->assignRole('Mahasiswa');

            return;
        }

        if ($existingUser->username !== $mahasiswa->nim
            && ! is_null($existingUser->userable_type)
            && ! is_null($existingUser->userable_id)) {
            throw ValidationException::withMessages([
                'file' => "Baris NIM {$mahasiswa->nim}: email \"{$mahasiswa->email}\" sudah dipakai akun lain.",
            ]);
        }

        if (is_null($existingUser->userable_type) && is_null($existingUser->userable_id)) {
            $existingUser->update([
                'name' => $mahasiswa->nama_mhs,
                'username' => $mahasiswa->nim,
                'email' => $mahasiswa->email,
                'password' => $this->hashImportPassword($mahasiswa->nim),
                'userable_type' => Mahasiswa::class,
                'userable_id' => $mahasiswa->id,
            ]);
            $existingUser->assignRole('Mahasiswa');

            return;
        }

        if ($existingUser->userable_type === Mahasiswa::class
            && (int) $existingUser->userable_id === (int) $mahasiswa->id) {
            $existingUser->update([
                'name' => $mahasiswa->nama_mhs,
                'email' => $mahasiswa->email,
            ]);
        }
    }

    /**
     * Bcrypt cost lebih rendah khusus bulk import (password awal = NIM).
     * Default cost 12 sering membuat import timeout di 30 detik.
     */
    private function hashImportPassword(string $password): string
    {
        return Hash::make($password, ['rounds' => 8]);
    }
}

<?php

namespace App\Imports;

use App\Models\Dosen;
use App\Models\Jurusan;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class DosenImport implements ToModel, WithHeadingRow, WithMultipleSheets
{
    public int $imported = 0;

    private int $sheetIndex = 0;

    private bool $headerValidated = false;

    private ?int $allowedJurusanId = null;

    public function onlyJurusanId(?int $jurusanId): self
    {
        $this->allowedJurusanId = $jurusanId;

        return $this;
    }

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
        $this->assertDosenHeaders($row);

        $nomor = $this->normalizeNomor($this->cell($row, ['nomor_wajib', 'nomor', 'nip']));
        if ($nomor === '') {
            return null;
        }

        $nidnRaw = $this->normalizeNomor($this->cell($row, ['nidn_opsional', 'nidn_wajib', 'nidn']));
        $nidn = $nidnRaw !== '' ? $nidnRaw : null;
        $rowRef = $nidn ?? $nomor;

        $nama = $this->cell($row, ['nama_wajib', 'nama', 'nama_dosen']);
        $email = $this->cell($row, ['email_wajib', 'email']);
        $jkRaw = $this->cell($row, ['jenis_kelamin_wajib', 'jenis_kelamin']);
        $bidangKeahlian = $this->cell($row, ['bidang_keahlian_opsional', 'bidang_keahlian_wajib', 'bidang_keahlian']);
        $jurusanRef = $this->cell($row, ['jurusan_wajib', 'jurusan', 'kode_jurusan']);
        $jenisNomorRaw = $this->cell($row, ['jenis_nomor_opsional', 'jenis_nomor']);
        $telp = $this->cell($row, ['nomor_telepon_opsional', 'nomor_telepon', 'telp']);
        $alamat = $this->cell($row, ['alamat_opsional', 'alamat']);

        if ($nama === '' || $email === '' || $jkRaw === '' || $jurusanRef === '') {
            throw ValidationException::withMessages([
                'file' => "Baris {$rowRef}: data wajib belum lengkap (Nomor, Nama, Jenis Kelamin, Email, Jurusan).",
            ]);
        }

        $jurusan = Jurusan::query()
            ->where(function ($q) use ($jurusanRef) {
                $q->where('kode', $jurusanRef)
                    ->orWhereRaw('LOWER(nama) = ?', [mb_strtolower($jurusanRef)]);
            })
            ->first();

        if (! $jurusan) {
            throw ValidationException::withMessages([
                'file' => "Baris {$rowRef}: jurusan \"{$jurusanRef}\" tidak ditemukan. Gunakan kode dari sheet Jurusan (contoh: J01).",
            ]);
        }

        if ($this->allowedJurusanId !== null && (int) $jurusan->id !== $this->allowedJurusanId) {
            throw ValidationException::withMessages([
                'file' => "Baris {$rowRef}: jurusan \"{$jurusanRef}\" di luar jurusan Anda. Koordinator Magang hanya dapat mengimport dosen jurusannya sendiri.",
            ]);
        }

        $jenisKelamin = strtoupper($jkRaw) === 'P' ? 'P' : 'L';

        $payload = [
            'nip' => $nomor,
            'jenis_nomor' => normalizeJenisNomorDosen($jenisNomorRaw !== '' ? $jenisNomorRaw : Dosen::JENIS_NOMOR_NIP),
            'nidn' => $nidn,
            'nama_dosen' => $nama,
            'email' => $email,
            'jenis_kelamin' => $jenisKelamin,
            'telp' => $telp !== '' ? $telp : '',
            'alamat' => $alamat !== '' ? $alamat : '',
            'bidang_keahlian' => $bidangKeahlian !== '' ? $bidangKeahlian : '',
            'id_jurusan' => $jurusan->id,
        ];

        $dosen = $this->findExistingDosen($nidn, $nomor);

        if ($dosen) {
            $dosen->update($payload);
        } else {
            $dosen = Dosen::create($payload);
        }

        $this->syncUserAccount($dosen);
        $this->imported++;

        return null;
    }

    private function findExistingDosen(?string $nidn, string $nomor): ?Dosen
    {
        if ($nidn !== null) {
            $byNidn = Dosen::where('nidn', $nidn)->first();
            if ($byNidn) {
                return $byNidn;
            }
        }

        return Dosen::where('nip', $nomor)->first();
    }

    private function assertDosenHeaders(array $row): void
    {
        if ($this->headerValidated) {
            return;
        }

        $this->headerValidated = true;

        $keys = array_map('strval', array_keys($row));
        $hasTemplate = collect($keys)->contains(function (string $key) {
            return $key === 'nomor'
                || str_starts_with($key, 'nomor_')
                || $key === 'nip'
                || $key === 'nidn'
                || str_starts_with($key, 'nidn_')
                || $key === 'nama'
                || str_starts_with($key, 'nama_');
        });

        if (! $hasTemplate) {
            $preview = collect($keys)->filter()->take(8)->implode(', ');

            throw ValidationException::withMessages([
                'file' => 'Sheet yang dibaca bukan template Dosen (kolom Nomor/Nama tidak ada). Header terbaca: '
                    .($preview !== '' ? $preview : '(kosong)')
                    .'. Isi data di sheet "Dosen", bukan "Jurusan".',
            ]);
        }
    }

    private function cell(array $row, array $keys): string
    {
        foreach ($keys as $key) {
            if (! array_key_exists($key, $row) || $row[$key] === null) {
                continue;
            }

            $raw = $row[$key];
            if (is_int($raw)) {
                return (string) $raw;
            }
            if (is_float($raw)) {
                return $this->floatToDigitString($raw);
            }

            $text = trim((string) $raw);
            if ($text !== '') {
                return $text;
            }
        }

        $prefix = explode('_', $keys[0])[0];
        foreach ($row as $key => $value) {
            if (! is_string($key) && ! is_int($key)) {
                continue;
            }
            $key = (string) $key;
            if (! ($key === $prefix || str_starts_with($key, $prefix.'_'))) {
                continue;
            }
            if ($value === null) {
                continue;
            }
            if (is_int($value)) {
                return (string) $value;
            }
            if (is_float($value)) {
                return $this->floatToDigitString($value);
            }
            $text = trim((string) $value);
            if ($text !== '') {
                return $text;
            }
        }

        return '';
    }

    private function normalizeNomor(string $nomor): string
    {
        if ($nomor === '') {
            return '';
        }

        $nomor = trim($nomor);

        if (preg_match('/^\d+\.0+$/', $nomor)) {
            return preg_replace('/\.0+$/', '', $nomor);
        }

        if (preg_match('/^[+-]?\d+\.?\d*E[+-]?\d+$/i', $nomor)) {
            $converted = $this->scientificToDigitString($nomor);
            if ($converted === null || $converted === '' || ! preg_match('/^\d+$/', $converted)) {
                throw ValidationException::withMessages([
                    'file' => "Nomor \"{$nomor}\" tidak dapat dikonversi dari format angka ilmiah. Format kolom Nomor/NIDN sebagai Teks di Excel, lalu ketik ulang nomornya.",
                ]);
            }

            return $converted;
        }

        // Hapus spasi / pemisah ribuan yang kadang ikut terbawa.
        $digits = preg_replace('/[^\d]/', '', $nomor);

        return is_string($digits) ? $digits : '';
    }

    private function scientificToDigitString(string $value): ?string
    {
        if (! preg_match('/^([+-]?)(\d+)(?:\.(\d+))?[eE]([+-]?\d+)$/', $value, $m)) {
            return null;
        }

        if ($m[1] === '-') {
            return null;
        }

        $intPart = $m[2];
        $fracPart = $m[3] ?? '';
        $exp = (int) $m[4];
        $digits = $intPart.$fracPart;
        $shift = $exp - strlen($fracPart);

        if ($shift >= 0) {
            $digits .= str_repeat('0', $shift);
        } else {
            $cut = strlen($digits) + $shift;
            if ($cut <= 0) {
                return null;
            }
            $digits = substr($digits, 0, $cut);
        }

        $digits = ltrim($digits, '0');

        return $digits === '' ? '0' : $digits;
    }

    private function floatToDigitString(float $value): string
    {
        if (! is_finite($value) || $value < 0) {
            return '';
        }

        // Hindari cast (string) yang menghasilkan notasi ilmiah.
        return number_format($value, 0, '', '');
    }

    private function syncUserAccount(Dosen $dosen): void
    {
        $username = dosenAccountUsername($dosen);
        if (! $username) {
            return;
        }

        $existingUser = User::where('username', $username)->first()
            ?? User::where('email', $dosen->email)->first();

        if ($existingUser) {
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
                    'userable_type' => Dosen::class,
                    'userable_id' => $dosen->id,
                ]);
                $existingUser->assignRole('Dosen_Pembimbing');
            }

            return;
        }

        $user = User::create([
            'name' => $dosen->nama_dosen,
            'username' => $username,
            'email' => $dosen->email,
            'password' => Hash::make($username),
            'userable_type' => Dosen::class,
            'userable_id' => $dosen->id,
        ]);
        $user->assignRole('Dosen_Pembimbing');
    }
}

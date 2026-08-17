<?php

namespace App\Imports;

use App\Models\Perusahaan;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class PerusahaanImport implements ToModel, WithHeadingRow, WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            0 => $this,
        ];
    }

    public function model(array $row)
    {
        $nama = $this->cell($row, ['nama_perusahaan_wajib', 'nama_perusahaan', 'nama']);
        $email = $this->cell($row, ['email_perusahaan_opsional', 'email_perusahaan', 'email']);

        if ($nama === '') {
            return null;
        }

        $alamat = $this->cell($row, ['alamat_perusahaan_opsional', 'alamat_perusahaan', 'alamat']);
        $telp = $this->cell($row, ['telepon_perusahaan_opsional', 'telepon_perusahaan', 'telp']);

        $payload = [
            'nama_perusahaan' => $nama,
            'alamat' => $alamat !== '' ? $alamat : '-',
            'email' => $email !== '' ? $email : null,
            'telp' => $telp !== '' ? $telp : '-',
        ];

        $perusahaan = ($email !== '' ? Perusahaan::where('email', $email)->first() : null)
            ?? Perusahaan::where('nama_perusahaan', $nama)->first();

        if ($perusahaan) {
            $perusahaan->update($payload);
        } else {
            $perusahaan = Perusahaan::create(array_merge($payload, [
                'kuota_kelompok' => 1,
                'sisa_kuota_kelompok' => 1,
                'deskripsi_perusahaan' => '-',
                'hanya_individu' => false,
            ]));
        }

        $this->syncUserAccount($perusahaan);

        return $perusahaan;
    }

    private function syncUserAccount(Perusahaan $perusahaan): void
    {
        $user = $perusahaan->user;
        $base = Str::slug($perusahaan->nama_perusahaan);
        $base = $base !== '' ? $base : 'perusahaan-' . $perusahaan->id;
        $username = $base;
        $suffix = 2;

        while (User::where('username', $username)->when($user, fn ($query) => $query->where('id', '!=', $user->id))->exists()) {
            $username = $base . '-' . $suffix;
            $suffix++;
        }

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

    private function cell(array $row, array $keys): string
    {
        foreach ($keys as $key) {
            if (array_key_exists($key, $row) && $row[$key] !== null && trim((string) $row[$key]) !== '') {
                return trim((string) $row[$key]);
            }
        }

        return '';
    }
}

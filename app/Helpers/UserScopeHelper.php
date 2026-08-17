<?php

use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Auth;

if (! function_exists('isProfileMahasiswaComplete')) {
    function isProfileMahasiswaComplete(?Mahasiswa $mahasiswa = null): bool
    {
        $mahasiswa ??= getInfoLogin()?->userable;

        if (! $mahasiswa instanceof Mahasiswa) {
            return true;
        }

        $requiredFields = [
            'nama_mhs',
            'email',
            'telp',
            'jenis_kelamin',
            'kelas',
            'semester',
            'alamat',
            'dosen_wali',
            'telp_dosen_wali',
        ];

        foreach ($requiredFields as $field) {
            if (blank($mahasiswa->{$field})) {
                return false;
            }
        }

        return true;
    }
}

if (! function_exists('resolveUserProdiId')) {
    function resolveUserProdiId($user = null): ?int
    {
        $user ??= Auth::user();
        $userable = $user?->userable;

        if (! $userable instanceof \App\Models\Dosen) {
            return null;
        }

        return $userable->id_program_studi ? (int) $userable->id_program_studi : null;
    }
}

if (! function_exists('resolveUserJurusanId')) {
    function resolveUserJurusanId($user = null): ?int
    {
        $user ??= Auth::user();
        $userable = $user?->userable;

        if (! $userable instanceof \App\Models\Dosen) {
            return null;
        }

        if ($userable->id_jurusan) {
            return (int) $userable->id_jurusan;
        }

        $userable->loadMissing('programStudi');

        return $userable->programStudi?->jurusan_id
            ? (int) $userable->programStudi->jurusan_id
            : null;
    }
}

if (! function_exists('resolvePerusahaanIdFromUser')) {
    function resolvePerusahaanIdFromUser($user = null): ?int
    {
        $user ??= Auth::user();
        $userable = $user?->userable;

        if ($userable instanceof \App\Models\Perusahaan) {
            return (int) $userable->id;
        }

        if ($userable instanceof \App\Models\PembimbingLapang) {
            return (int) $userable->id_perusahaan;
        }

        return null;
    }
}

if (! function_exists('resolvePembimbingLapangFromUser')) {
    function resolvePembimbingLapangFromUser($user = null): ?\App\Models\PembimbingLapang
    {
        $user ??= Auth::user();
        $userable = $user?->userable;

        if ($userable instanceof \App\Models\PembimbingLapang) {
            return $userable;
        }

        if ($userable instanceof \App\Models\Perusahaan) {
            return \App\Models\PembimbingLapang::query()
                ->where('id_perusahaan', $userable->id)
                ->first();
        }

        return null;
    }
}

if (! function_exists('resolvePembimbingLapangFromKelompok')) {
    function resolvePembimbingLapangFromKelompok(?\App\Models\KelompokMagang $kelompok): ?\App\Models\PembimbingLapang
    {
        if (! $kelompok) {
            return null;
        }

        $kelompok->loadMissing(['pembimbingLapang', 'perusahaan.pembimbingLapang']);

        return $kelompok->pembimbingLapang ?? $kelompok->perusahaan?->pembimbingLapang;
    }
}

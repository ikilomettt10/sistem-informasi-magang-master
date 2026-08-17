<?php

namespace App\Services\Concerns;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use Illuminate\Support\Collection;

trait ScopesPemberkasanAdmin
{
    public function assertCanViewMahasiswa(Mahasiswa $mahasiswa): void
    {
        $userable = getInfoLogin()->userable;

        if ($userable instanceof Mahasiswa && $userable->isNot($mahasiswa)) {
            abort(403);
        }

        if ($jurusanScope = $this->adminProdiJurusanId()) {
            $mahasiswa->loadMissing('programStudi');
            if ((int) $mahasiswa->programStudi?->jurusan_id !== (int) $jurusanScope) {
                abort(403);
            }
        }
    }

    public function assertMahasiswaOwner(Mahasiswa $mahasiswa): void
    {
        $userable = getInfoLogin()->userable;
        if (! $userable instanceof Mahasiswa || $userable->isNot($mahasiswa)) {
            abort(403);
        }
    }

    public function adminProdiJurusanId(): ?int
    {
        if (session('switchRoles') !== 'Admin_prodi') {
            return null;
        }

        if ($jurusanId = resolveUserJurusanId()) {
            return $jurusanId;
        }

        $userable = getInfoLogin()?->userable;
        if (! $userable instanceof Dosen) {
            return null;
        }

        $userable->loadMissing('programStudi');

        return $userable->programStudi?->jurusan_id
            ? (int) $userable->programStudi->jurusan_id
            : null;
    }

    /**
     * Semua program studi dalam jurusan Admin Prodi (bukan hanya prodi dosen tersebut).
     */
    public function adminProdiProdiIds(): Collection
    {
        $jurusanId = $this->adminProdiJurusanId();
        if (! $jurusanId) {
            return collect();
        }

        return ProgramStudi::query()
            ->where('jurusan_id', $jurusanId)
            ->pluck('id')
            ->map(fn ($id) => (int) $id);
    }

    /** @deprecated Gunakan adminProdiJurusanId() / adminProdiProdiIds() — scope sekarang per jurusan. */
    public function adminProdiId(): ?int
    {
        return $this->adminProdiJurusanId();
    }

    public function resolveVerifierRole(): ?string
    {
        $role = session('switchRoles');

        if ($role === 'Admin_prodi') {
            return 'admin';
        }

        if (in_array($role, ['Koordinator_Magang', 'Super_Admin'], true)) {
            return 'koordinator';
        }

        return null;
    }

    public function assertCanVerify(Mahasiswa $mahasiswa): string
    {
        $role = $this->resolveVerifierRole();
        if (! $role) {
            abort(403);
        }

        if ($role === 'admin' && ($jurusanScope = $this->adminProdiJurusanId())) {
            $mahasiswa->loadMissing('programStudi');
            if ((int) $mahasiswa->programStudi?->jurusan_id !== (int) $jurusanScope) {
                abort(403);
            }
        }

        return $role;
    }
}

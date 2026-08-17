<?php

namespace App\Providers;

use App\Models\BobotPenilaian;
use App\Models\Dosen;
use App\Models\JenisDokumen;
use App\Models\Jurusan;
use App\Models\KelompokMagang;
use App\Models\KriteriaPenilaian;
use App\Models\KuotaDosen;
use App\Models\Logbook;
use App\Models\Mahasiswa;
use App\Models\Magang;
use App\Models\PembatalanPendaftaran;
use App\Models\Pembimbingan;
use App\Models\PengunduranAnggotaKelompok;
use App\Models\PeriodeMagang;
use App\Models\PersyaratanMagang;
use App\Models\Perusahaan;
use App\Models\ProgramStudi;
use App\Models\Role;
use App\Models\Setting;
use App\Models\SuratIzinProdi;
use App\Models\UjianMagang;
use App\Models\User;
use App\Models\Visitasi;
use App\Policies\BobotPenilaianPolicy;
use App\Policies\DosenPolicy;
use App\Policies\JenisDokumenPolicy;
use App\Policies\JurusanPolicy;
use App\Policies\KelompokMagangPolicy;
use App\Policies\KriteriaPenilaianPolicy;
use App\Policies\KuotaDosenPolicy;
use App\Policies\LogbookPolicy;
use App\Policies\MahasiswaPolicy;
use App\Policies\MagangPolicy;
use App\Policies\PembatalanPendaftaranPolicy;
use App\Policies\PembimbinganPolicy;
use App\Policies\PengunduranAnggotaKelompokPolicy;
use App\Policies\PeriodeMagangPolicy;
use App\Policies\PersyaratanMagangPolicy;
use App\Policies\PerusahaanPolicy;
use App\Policies\ProgramStudiPolicy;
use App\Policies\RolePolicy;
use App\Policies\SettingPolicy;
use App\Policies\SuratIzinProdiPolicy;
use App\Policies\UjianMagangPolicy;
use App\Policies\UserPolicy;
use App\Policies\VisitasiPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        BobotPenilaian::class => BobotPenilaianPolicy::class,
        KriteriaPenilaian::class => KriteriaPenilaianPolicy::class,
        Logbook::class => LogbookPolicy::class,
        Pembimbingan::class => PembimbinganPolicy::class,
        Magang::class => MagangPolicy::class,
        UjianMagang::class => UjianMagangPolicy::class,
        Visitasi::class => VisitasiPolicy::class,
        PeriodeMagang::class => PeriodeMagangPolicy::class,
        KelompokMagang::class => KelompokMagangPolicy::class,
        PembatalanPendaftaran::class => PembatalanPendaftaranPolicy::class,
        PengunduranAnggotaKelompok::class => PengunduranAnggotaKelompokPolicy::class,
        SuratIzinProdi::class => SuratIzinProdiPolicy::class,
        PersyaratanMagang::class => PersyaratanMagangPolicy::class,
        User::class => UserPolicy::class,
        Role::class => RolePolicy::class,
        Mahasiswa::class => MahasiswaPolicy::class,
        Dosen::class => DosenPolicy::class,
        KuotaDosen::class => KuotaDosenPolicy::class,
        Perusahaan::class => PerusahaanPolicy::class,
        Jurusan::class => JurusanPolicy::class,
        ProgramStudi::class => ProgramStudiPolicy::class,
        JenisDokumen::class => JenisDokumenPolicy::class,
        Setting::class => SettingPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        Gate::define('export-excel', function ($user) {
            $role = activeRole();

            return in_array($role, ['Koordinator_Magang', 'Super_Admin', 'Koordinator_Jurusan', 'Koordinator_Prodi']);
        });

        Gate::define('cetak-logbook-pdf', function ($user) {
            $role = session('switchRoles');

            return in_array($role, ['Mahasiswa', 'Koordinator_Magang', 'Super_Admin']);
        });

        Gate::define('view-mahasiswa-logbook', function ($user, Mahasiswa $mahasiswa) {
            $role = session('switchRoles');

            if ($role === 'Dosen_Pembimbing') {
                return $this->validateDosenAccess($user, $mahasiswa);
            }

            if ($role === 'Pembimbing_Lapang') {
                return $this->validatePembimbingLapangAccess($user, $mahasiswa);
            }

            if ($role === 'Koordinator_Prodi') {
                return $this->validateKoordinatorProdiAccess($user, $mahasiswa);
            }

            if ($role === 'Koordinator_Jurusan') {
                return $this->validateKoordinatorJurusanAccess($user, $mahasiswa);
            }

            return $this->isDeveloperOrKoordinator($role);
        });

        Gate::define('approve-all-logbook', function ($user, Mahasiswa $mahasiswa) {
            $role = session('switchRoles');

            if (! in_array($role, ['Pembimbing_Lapang', 'Koordinator_Magang', 'Super_Admin'])) {
                return false;
            }

            if ($role === 'Pembimbing_Lapang') {
                return $this->validatePembimbingLapangAccess($user, $mahasiswa);
            }

            return true;
        });

        Gate::define('cetak-pembimbingan-pdf', function ($user) {
            $role = session('switchRoles');

            return in_array($role, ['Mahasiswa', 'Koordinator_Magang', 'Super_Admin']);
        });

        Gate::define('view-mahasiswa-pembimbingan', function ($user, Mahasiswa $mahasiswa) {
            $role = session('switchRoles');

            if ($role === 'Dosen_Pembimbing') {
                return $this->validateDosenAccess($user, $mahasiswa);
            }

            if ($role === 'Koordinator_Prodi') {
                return $this->validateKoordinatorProdiAccess($user, $mahasiswa);
            }

            if ($role === 'Koordinator_Jurusan') {
                return $this->validateKoordinatorJurusanAccess($user, $mahasiswa);
            }

            return in_array($role, ['Koordinator_Magang', 'Super_Admin']);
        });

        Gate::define('approve-all-pembimbingan', function ($user, Mahasiswa $mahasiswa) {
            $role = session('switchRoles');

            if (! in_array($role, ['Dosen_Pembimbing', 'Koordinator_Magang', 'Super_Admin'])) {
                return false;
            }

            if ($role === 'Dosen_Pembimbing') {
                $dosenId = $user->userable->id;

                return $mahasiswa->kelompokMagang?->id_dosen === $dosenId;
            }

            return true;
        });
    }

    private function isDeveloperOrKoordinator(string $role): bool
    {
        return in_array($role, ['Koordinator_Magang', 'Super_Admin']);
    }

    private function validateDosenAccess(User $user, Mahasiswa $mahasiswa): bool
    {
        $dosenId = $user->userable->id;

        return $mahasiswa->kelompokMagang?->id_dosen === $dosenId;
    }

    private function validatePembimbingLapangAccess(User $user, Mahasiswa $mahasiswa): bool
    {
        $perusahaanId = resolvePerusahaanIdFromUser($user);

        return $perusahaanId && $mahasiswa->kelompokMagang?->id_perusahaan === $perusahaanId;
    }

    private function validateKoordinatorProdiAccess(User $user, Mahasiswa $mahasiswa): bool
    {
        $prodiId = $user->userable->id_program_studi;

        return $mahasiswa->id_program_studi === $prodiId;
    }

    private function validateKoordinatorJurusanAccess(User $user, Mahasiswa $mahasiswa): bool
    {
        $jurusanId = $user->userable->programStudi?->jurusan_id;

        return $mahasiswa->programStudi?->jurusan_id === $jurusanId;
    }
}

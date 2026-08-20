<?php

namespace App\Services;

use App\Exports\PenggunaExport;
use App\Models\Dosen;
use App\Models\Jurusan;
use App\Models\Mahasiswa;
use App\Models\PembimbingLapang;
use App\Models\PeriodeMagang;
use App\Models\Perusahaan;
use App\Models\ProgramStudi;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class UserService
{
    public const DOSEN_ROLES = [
        'Koordinator_Magang',
        'Koordinator_Jurusan',
        'Koordinator_Prodi',
        'Admin_prodi',
        'Dosen_Pembimbing',
    ];

    public const EXPORT_SHEETS = [
        'Koordinator_Magang' => 'Koordinator Magang',
        'Admin_prodi' => 'Admin Prodi',
        'Mahasiswa' => 'Mahasiswa',
        'Dosen_Pembimbing' => 'Dosen Pembimbing',
        'Pembimbing_Lapang' => 'Pembimbing Lapangan',
        'Koordinator_Prodi' => 'Koordinator Program Studi',
        'Koordinator_Jurusan' => 'Ketua Jurusan',
    ];

    /**
     * @return array<string, mixed>
     */
    public function listForIndex(): array
    {
        $assignableRoles = assignableUserRoleNames();
        $actorJurusanId = isActiveRole('Koordinator_Magang') ? resolveUserJurusanId() : null;
        $jurusanMissing = $this->koordinatorMagangMissingJurusan();

        $users = $jurusanMissing
            ? collect()
            : User::with(['roles', 'userable'])
                ->whereHas('roles', function ($q) {
                    $q->whereNotIn('name', ['Super_Admin']);
                })
                ->when($actorJurusanId, fn (Builder $query) => $this->applyKoordinatorMagangScope($query, $actorJurusanId))
                ->get();

        $jurusanQuery = Jurusan::query()->orderBy('nama');
        if ($actorJurusanId) {
            $jurusanQuery->where('id', $actorJurusanId);
        }

        $programStudiQuery = ProgramStudi::query()->orderBy('nama');
        if ($actorJurusanId) {
            $programStudiQuery->where('jurusan_id', $actorJurusanId);
        }

        $perusahaanQuery = Perusahaan::query()->orderBy('nama_perusahaan');
        if ($actorJurusanId) {
            $perusahaanQuery->whereHas(
                'perusahaanProdis.programStudi',
                fn ($q) => $q->where('jurusan_id', $actorJurusanId)
            );
        }

        $programStudis = $programStudiQuery->get(['id', 'nama', 'display', 'jurusan_id']);
        $hideJurusanForm = isActiveRole('Koordinator_Magang') && $actorJurusanId !== null;

        return [
            'users' => $users,
            'roles' => Role::whereIn('name', $assignableRoles)->get(),
            'jurusans' => $jurusanQuery->get(),
            'programStudis' => $programStudis,
            'perusahaans' => $perusahaanQuery->get(['id', 'nama_perusahaan']),
            'actorJurusanId' => $actorJurusanId,
            'hideJurusanForm' => $hideJurusanForm,
            'jurusanMissing' => $jurusanMissing,
            'userFormConfig' => [
                'hideJurusan' => $hideJurusanForm,
                'actorJurusanId' => $actorJurusanId,
                'programStudis' => $programStudis
                    ->map(fn ($item) => [
                        'id' => $item->id,
                        'nama' => $item->nama,
                        'display' => $item->display,
                        'jurusan_id' => $item->jurusan_id,
                    ])
                    ->values(),
                'dosenRoles' => self::DOSEN_ROLES,
            ],
        ];
    }

    public function exportExcel(): BinaryFileResponse
    {
        $data = $this->listForIndex();
        /** @var Collection<int, User> $users */
        $users = $data['users'];

        $sheetDefs = self::EXPORT_SHEETS;
        if (isActiveRole('Koordinator_Magang')) {
            unset($sheetDefs['Koordinator_Magang']);
        }

        $sheets = [];
        foreach ($sheetDefs as $roleName => $title) {
            $sheets[] = [
                'title' => $title,
                'users' => $users->filter(fn (User $user) => $user->hasRole($roleName))->values(),
            ];
        }

        return Excel::download(new PenggunaExport($sheets), $this->exportFilename());
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  list<string>|string|null  $roles
     * @param  array<string, mixed>  $context
     */
    public function create(array $data, mixed $roles, ?UploadedFile $picture = null, array $context = []): User
    {
        return DB::transaction(function () use ($data, $roles, $picture, $context) {
            $normalizedRoles = $this->normalizeRequestedRoles($roles);
            $this->assertRolesAssignable($normalizedRoles);
            $this->assertRoleGroupsCompatible($normalizedRoles);
            $context = $this->normalizeContext($normalizedRoles, $context);

            if ($picture) {
                $filename = 'Users_'.rand(0, 999999999).'_'.rand(0, 999999999).'.'.$picture->getClientOriginalExtension();
                $picture->move(public_path('storage/images/users'), $filename);
            } else {
                $filename = 'default.png';
            }

            $user = User::create([
                'name' => $data['name'],
                'username' => $data['username'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'image' => $filename,
            ]);

            $this->syncUserable($user, $normalizedRoles, $context);
            $this->assertJabatanKuota($normalizedRoles, $user);
            $user->syncRoles($normalizedRoles);
            $this->syncPejabatSurat($user->fresh(), $normalizedRoles);

            return $user;
        });
    }

    public function toShowArray(User $user): array
    {
        $user->loadMissing(['roles', 'userable']);

        $idJurusan = null;
        $idProdi = null;
        $idPerusahaan = null;
        $userable = $user->userable;

        if ($userable instanceof Dosen) {
            $idJurusan = $userable->id_jurusan ? (int) $userable->id_jurusan : null;
            $idProdi = $userable->id_program_studi ? (int) $userable->id_program_studi : null;
        } elseif ($userable instanceof Mahasiswa) {
            $userable->loadMissing('programStudi');
            $idProdi = $userable->id_program_studi ? (int) $userable->id_program_studi : null;
            $idJurusan = $userable->programStudi?->jurusan_id ? (int) $userable->programStudi->jurusan_id : null;
        } elseif ($userable instanceof PembimbingLapang) {
            $idPerusahaan = $userable->id_perusahaan ? (int) $userable->id_perusahaan : null;
        } elseif ($userable instanceof Perusahaan) {
            $idPerusahaan = (int) $userable->id;
        }

        return [
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'roles' => $user->roles
                ->pluck('name')
                ->filter(fn ($role) => in_array($role, assignableUserRoleNames(), true))
                ->values(),
            'id_jurusan' => $idJurusan,
            'id_program_studi' => $idProdi,
            'id_perusahaan' => $idPerusahaan,
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  list<string>|string|null  $roles
     * @param  array<string, mixed>  $context
     */
    public function update(User $user, array $data, mixed $roles, ?UploadedFile $picture = null, bool $hasPassword = false, array $context = []): void
    {
        DB::transaction(function () use ($user, $data, $roles, $picture, $hasPassword, $context) {
            $normalizedRoles = $this->normalizeRequestedRoles($roles);
            $this->assertRolesAssignable($normalizedRoles);
            $finalRoles = $this->mergePreservedRoles($user, $normalizedRoles);
            $this->assertRoleGroupsCompatible($finalRoles);
            $context = $this->normalizeContext($finalRoles, $context);

            if ($picture) {
                $filename = 'Users_'.rand(0, 999999999).'_'.rand(0, 999999999).'.'.$picture->getClientOriginalExtension();
                $picture->move(public_path('storage/images/users'), $filename);
                if ($user->image !== 'default.png') {
                    File::delete(public_path('storage/images/users/'.$user->image));
                }
            } else {
                $filename = $user->image;
            }

            $payload = [
                'name' => $data['name'],
                'username' => $data['username'],
                'email' => $data['email'],
                'image' => $filename,
            ];

            if ($hasPassword && filled($data['password'] ?? null)) {
                $payload['password'] = Hash::make($data['password']);
            }

            $user->update($payload);
            $this->syncUserable($user->fresh(), $finalRoles, $context);
            $this->assertJabatanKuota($finalRoles, $user->fresh());
            $user->syncRoles($finalRoles);
            $user->refresh();
            $this->syncPejabatSurat($user, $finalRoles);
        });
    }

    public function delete(User $user): void
    {
        if ($user->userable_type === Mahasiswa::class) {
            $mahasiswa = $user->userable;
            $mahasiswa?->delete();
        }
        $user->delete();
    }

    public function loginAsUser(User $user): void
    {
        session()->forget('switchRoles');
        Auth::login($user);
    }

    public function assertCanManageUser(User $user): void
    {
        if ($user->hasRole('Super_Admin')) {
            abort(403, 'Pengguna Super Admin tidak dapat dikelola dari menu ini.');
        }

        if (! isActiveRole('Koordinator_Magang')) {
            return;
        }

        $actorJurusanId = resolveUserJurusanId();
        if (! $actorJurusanId) {
            if ($this->actorHasSuperAdminRole()) {
                return;
            }

            abort(403, 'Akun Koordinator Magang belum tertaut ke data dosen/jurusan.');
        }

        abort_unless(
            $this->isUserInKoordinatorMagangScope($user, $actorJurusanId),
            403,
            'Anda hanya dapat mengelola pengguna dari jurusan Anda.'
        );
    }

    private function exportFilename(): string
    {
        $jurusanId = isActiveRole('Koordinator_Magang') ? resolveUserJurusanId() : null;
        if (! $jurusanId) {
            return 'Pengguna-Magang-Periode-Semua-Jurusan.xlsx';
        }

        $periode = PeriodeMagang::query()
            ->where('id_jurusan', $jurusanId)
            ->where('is_active', true)
            ->orderByDesc('id')
            ->first();

        if (! $periode) {
            return 'Pengguna-Magang-Periode-Tidak-Aktif.xlsx';
        }

        $label = preg_replace('/[\\\\\/:*?"<>|\s]+/', '-', (string) ($periode->nama ?: $periode->label));
        $label = trim((string) $label, '-');

        return 'Pengguna-Magang-Periode-'.($label !== '' ? $label : 'Tidak-Aktif').'.xlsx';
    }

    private function actorHasSuperAdminRole(): bool
    {
        return (bool) getInfoLogin()?->hasRole('Super_Admin');
    }

    private function koordinatorMagangMissingJurusan(): bool
    {
        return isActiveRole('Koordinator_Magang')
            && ! resolveUserJurusanId()
            && ! $this->actorHasSuperAdminRole();
    }

    private function applyKoordinatorMagangScope(Builder $query, int $jurusanId): Builder
    {
        return $query->where(function (Builder $scopeQuery) use ($jurusanId) {
            $scopeQuery
                ->where(function (Builder $dosenQuery) use ($jurusanId) {
                    $dosenQuery->where('userable_type', Dosen::class)
                        ->whereHasMorph('userable', [Dosen::class], function ($q) use ($jurusanId) {
                            $q->where('id_jurusan', $jurusanId)
                                ->orWhereHas('programStudi', fn ($pq) => $pq->where('jurusan_id', $jurusanId));
                        });
                })
                ->orWhere(function (Builder $mahasiswaQuery) use ($jurusanId) {
                    $mahasiswaQuery->where('userable_type', Mahasiswa::class)
                        ->whereHasMorph('userable', [Mahasiswa::class], function ($q) use ($jurusanId) {
                            $q->whereHas('programStudi', fn ($pq) => $pq->where('jurusan_id', $jurusanId));
                        });
                })
                ->orWhere(function (Builder $perusahaanQuery) use ($jurusanId) {
                    $perusahaanQuery->where('userable_type', Perusahaan::class)
                        ->whereHasMorph('userable', [Perusahaan::class], function ($q) use ($jurusanId) {
                            $q->whereHas('perusahaanProdis.programStudi', fn ($pq) => $pq->where('jurusan_id', $jurusanId));
                        });
                })
                ->orWhere(function (Builder $plQuery) use ($jurusanId) {
                    $plQuery->where('userable_type', PembimbingLapang::class)
                        ->whereHasMorph('userable', [PembimbingLapang::class], function ($q) use ($jurusanId) {
                            $q->whereHas('perusahaan.perusahaanProdis.programStudi', fn ($pq) => $pq->where('jurusan_id', $jurusanId));
                        });
                });
        });
    }

    private function normalizeRequestedRoles(mixed $roles): array
    {
        return collect(is_array($roles) ? $roles : [$roles])
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function assertRolesAssignable(array $roles): void
    {
        $allowed = assignableUserRoleNames();
        $forbidden = collect($roles)->diff($allowed)->values();

        if ($forbidden->isNotEmpty()) {
            throw new \Exception('Role tidak diizinkan: '.$forbidden->map(fn ($role) => formatRoleName($role))->implode(', '));
        }
    }

    private function assertRoleGroupsCompatible(array $roles): void
    {
        $hasDosen = collect($roles)->intersect(self::DOSEN_ROLES)->isNotEmpty();
        $hasMahasiswa = in_array('Mahasiswa', $roles, true);
        $hasPembimbing = in_array('Pembimbing_Lapang', $roles, true);

        $groups = (int) $hasDosen + (int) $hasMahasiswa + (int) $hasPembimbing;
        if ($groups > 1) {
            throw new \Exception('Role dosen, mahasiswa, dan pembimbing lapangan tidak dapat digabung pada satu akun.');
        }
    }

    /**
     * @param  array<string, mixed>  $context
     * @return array{id_jurusan: ?int, id_program_studi: ?int, id_perusahaan: ?int}
     */
    private function normalizeContext(array $roles, array $context): array
    {
        $idJurusan = isset($context['id_jurusan']) && filled($context['id_jurusan'])
            ? (int) $context['id_jurusan']
            : null;
        $idProdi = isset($context['id_program_studi']) && filled($context['id_program_studi'])
            ? (int) $context['id_program_studi']
            : null;
        $idPerusahaan = isset($context['id_perusahaan']) && filled($context['id_perusahaan'])
            ? (int) $context['id_perusahaan']
            : null;

        if (isActiveRole('Koordinator_Magang')) {
            $actorJurusanId = resolveUserJurusanId();
            if ($actorJurusanId) {
                $idJurusan = $actorJurusanId;
            } elseif (! $this->actorHasSuperAdminRole()) {
                throw new \Exception('Akun Koordinator Magang belum tertaut ke data dosen/jurusan.');
            }
        }

        $needsJurusan = collect($roles)->intersect([...self::DOSEN_ROLES, 'Mahasiswa'])->isNotEmpty();
        $needsProdi = in_array('Mahasiswa', $roles, true) || in_array('Koordinator_Prodi', $roles, true);
        $needsPerusahaan = in_array('Pembimbing_Lapang', $roles, true);

        if ($needsPerusahaan && ! $idPerusahaan) {
            throw new \Exception('Perusahaan wajib dipilih untuk role Pembimbing Lapangan.');
        }

        if ($needsJurusan && ! $idJurusan) {
            throw new \Exception('Jurusan wajib dipilih untuk role yang dipilih.');
        }

        if ($needsProdi && ! $idProdi) {
            throw new \Exception('Program studi wajib dipilih untuk Mahasiswa atau Koordinator Program Studi.');
        }

        if ($idProdi) {
            $prodi = ProgramStudi::find($idProdi);
            if (! $prodi) {
                throw new \Exception('Program studi tidak ditemukan.');
            }
            if ($idJurusan && (int) $prodi->jurusan_id !== $idJurusan) {
                throw new \Exception('Program studi tidak termasuk jurusan yang dipilih.');
            }
            if (! $idJurusan) {
                $idJurusan = (int) $prodi->jurusan_id;
            }
        }

        if ($idPerusahaan && isActiveRole('Koordinator_Magang') && $idJurusan) {
            $inScope = Perusahaan::query()
                ->where('id', $idPerusahaan)
                ->whereHas('perusahaanProdis.programStudi', fn ($q) => $q->where('jurusan_id', $idJurusan))
                ->exists();
            if (! $inScope) {
                throw new \Exception('Perusahaan tidak termasuk jurusan Anda.');
            }
        }

        return [
            'id_jurusan' => $idJurusan,
            'id_program_studi' => $idProdi,
            'id_perusahaan' => $idPerusahaan,
        ];
    }

    /**
     * @param  array{id_jurusan: ?int, id_program_studi: ?int, id_perusahaan: ?int}  $context
     */
    private function syncUserable(User $user, array $roles, array $context): void
    {
        if (in_array('Pembimbing_Lapang', $roles, true)) {
            $this->syncPembimbingLapangUserable($user, (int) $context['id_perusahaan']);

            return;
        }

        if (in_array('Mahasiswa', $roles, true)) {
            $this->syncMahasiswaUserable($user, (int) $context['id_program_studi']);

            return;
        }

        if (collect($roles)->intersect(self::DOSEN_ROLES)->isNotEmpty()) {
            $this->syncDosenUserable(
                $user,
                (int) $context['id_jurusan'],
                $context['id_program_studi'],
                in_array('Koordinator_Prodi', $roles, true)
            );
        }
    }

    private function syncDosenUserable(User $user, int $jurusanId, ?int $prodiId, bool $hasKoorProdi): void
    {
        $dosen = $user->userable instanceof Dosen
            ? $user->userable
            : Dosen::query()
                ->where(function ($query) use ($user) {
                    $query->where('nip', $user->username)->orWhere('email', $user->email);
                })
                ->first();

        if ($dosen && $dosen->user && (int) $dosen->user->id !== (int) $user->id) {
            throw new \Exception('Username/email sudah tertaut ke data dosen lain.');
        }

        $nipTaken = Dosen::query()
            ->where('nip', $user->username)
            ->when($dosen, fn ($query) => $query->where('id', '!=', $dosen->id))
            ->exists();
        if ($nipTaken) {
            throw new \Exception('Username sudah dipakai sebagai NIP dosen lain.');
        }

        $emailTaken = Dosen::query()
            ->where('email', $user->email)
            ->when($dosen, fn ($query) => $query->where('id', '!=', $dosen->id))
            ->exists();
        if ($emailTaken) {
            throw new \Exception('Email sudah dipakai data dosen lain.');
        }

        $payload = [
            'nip' => $user->username,
            'nama_dosen' => $user->name,
            'email' => $user->email,
            'id_jurusan' => $jurusanId,
            'id_program_studi' => $hasKoorProdi ? $prodiId : $dosen?->id_program_studi,
        ];

        if ($dosen) {
            $dosen->update($payload);
        } else {
            $dosen = Dosen::create(array_merge($payload, [
                'jenis_nomor' => Dosen::JENIS_NOMOR_NIP,
                'jenis_kelamin' => 'L',
                'telp' => '-',
                'alamat' => '-',
                'bidang_keahlian' => '-',
            ]));
        }

        $user->update([
            'userable_type' => Dosen::class,
            'userable_id' => $dosen->id,
        ]);
        $user->setRelation('userable', $dosen->fresh());
    }

    private function syncMahasiswaUserable(User $user, int $prodiId): void
    {
        $mahasiswa = $user->userable instanceof Mahasiswa
            ? $user->userable
            : Mahasiswa::query()
                ->where(function ($query) use ($user) {
                    $query->where('nim', $user->username)->orWhere('email', $user->email);
                })
                ->first();

        if ($mahasiswa && $mahasiswa->user && (int) $mahasiswa->user->id !== (int) $user->id) {
            throw new \Exception('Username/email sudah tertaut ke data mahasiswa lain.');
        }

        $nimTaken = Mahasiswa::query()
            ->where('nim', $user->username)
            ->when($mahasiswa, fn ($query) => $query->where('id', '!=', $mahasiswa->id))
            ->exists();
        if ($nimTaken) {
            throw new \Exception('Username sudah dipakai sebagai NIM mahasiswa lain.');
        }

        $prodi = ProgramStudi::find($prodiId);
        $tahun = $mahasiswa?->tahun_akademik
            ?: (PeriodeMagang::query()
                ->where('id_jurusan', $prodi?->jurusan_id)
                ->where('is_active', true)
                ->orderByDesc('id')
                ->value('tahun_akademik') ?: (date('Y').'/'.(date('Y') + 1)));

        $payload = [
            'nim' => $user->username,
            'nama_mhs' => $user->name,
            'email' => $user->email,
            'id_program_studi' => $prodiId,
            'tahun_akademik' => $tahun,
        ];

        if ($mahasiswa) {
            $mahasiswa->update($payload);
        } else {
            $mahasiswa = Mahasiswa::create($payload);
        }

        $user->update([
            'userable_type' => Mahasiswa::class,
            'userable_id' => $mahasiswa->id,
        ]);
        $user->setRelation('userable', $mahasiswa->fresh());
    }

    private function syncPembimbingLapangUserable(User $user, int $perusahaanId): void
    {
        $perusahaan = Perusahaan::find($perusahaanId);
        if (! $perusahaan) {
            throw new \Exception('Perusahaan tidak ditemukan.');
        }

        if (strlen((string) $user->username) > 50) {
            throw new \Exception('Username terlalu panjang untuk NIK pembimbing lapangan (maksimal 50 karakter).');
        }

        $pembimbing = $user->userable instanceof PembimbingLapang
            ? $user->userable
            : PembimbingLapang::where('id_perusahaan', $perusahaanId)->first();

        if ($pembimbing && $pembimbing->user && (int) $pembimbing->user->id !== (int) $user->id) {
            throw new \Exception('Perusahaan ini sudah memiliki akun pembimbing lapangan.');
        }

        $nikTaken = PembimbingLapang::query()
            ->where('nik', $user->username)
            ->when($pembimbing, fn ($query) => $query->where('id', '!=', $pembimbing->id))
            ->exists();
        if ($nikTaken) {
            throw new \Exception('Username sudah dipakai sebagai NIK pembimbing lapangan lain.');
        }

        $payload = [
            'id_perusahaan' => $perusahaanId,
            'nama_pl' => $user->name,
            'email' => $user->email,
            'nik' => $user->username,
            'telp' => $pembimbing?->telp ?: '-',
            'alamat' => $pembimbing?->alamat ?: '-',
            'jenis_kelamin' => $pembimbing?->jenis_kelamin ?: 'L',
        ];

        if ($pembimbing) {
            $pembimbing->update($payload);
        } else {
            $pembimbing = PembimbingLapang::create($payload);
        }

        $user->update([
            'userable_type' => PembimbingLapang::class,
            'userable_id' => $pembimbing->id,
        ]);
        $user->setRelation('userable', $pembimbing->fresh());
    }

    private function mergePreservedRoles(User $user, array $requestedRoles): array
    {
        $assignable = assignableUserRoleNames();
        $preserved = $user->getRoleNames()
            ->reject(fn ($role) => in_array($role, $assignable, true))
            ->values();

        return collect($requestedRoles)
            ->merge($preserved)
            ->unique()
            ->values()
            ->all();
    }

    private function isUserInKoordinatorMagangScope(User $user, int $jurusanId): bool
    {
        if ($user->userable_type === Dosen::class) {
            return resolveUserJurusanId($user) === $jurusanId;
        }

        if ($user->userable_type === Mahasiswa::class) {
            $user->loadMissing('userable.programStudi');

            return (int) $user->userable?->programStudi?->jurusan_id === $jurusanId;
        }

        if ($user->userable_type === Perusahaan::class) {
            $perusahaan = $user->userable;
            if (! $perusahaan instanceof Perusahaan) {
                return false;
            }

            return $perusahaan->perusahaanProdis()
                ->whereHas('programStudi', fn ($q) => $q->where('jurusan_id', $jurusanId))
                ->exists();
        }

        if ($user->userable_type === PembimbingLapang::class) {
            $pembimbing = $user->userable;
            if (! $pembimbing instanceof PembimbingLapang) {
                return false;
            }

            return $pembimbing->perusahaan()
                ->whereHas('perusahaanProdis.programStudi', fn ($q) => $q->where('jurusan_id', $jurusanId))
                ->exists();
        }

        return false;
    }

    private function assertJabatanKuota(array $roles, User $target): void
    {
        $exclusive = [
            'Koordinator_Magang' => 'jurusan',
            'Koordinator_Jurusan' => 'jurusan',
            'Koordinator_Prodi' => 'prodi',
        ];

        foreach ($exclusive as $roleName => $scope) {
            if (! in_array($roleName, $roles, true)) {
                continue;
            }

            if ($target->hasRole($roleName)) {
                continue;
            }

            $dosen = $this->requireDosenForRole($target, $roleName);

            if ($scope === 'jurusan') {
                $jurusanId = resolveUserJurusanId($target);
                if (! $jurusanId) {
                    throw new \Exception('Dosen belum memiliki jurusan untuk role '.formatRoleName($roleName).'.');
                }

                $exists = User::query()
                    ->where('id', '!=', $target->id)
                    ->role($roleName)
                    ->where('userable_type', Dosen::class)
                    ->whereHasMorph('userable', [Dosen::class], fn ($q) => $q->where('id_jurusan', $jurusanId))
                    ->exists();

                if ($exists) {
                    throw new \Exception(
                        formatRoleName($roleName).' untuk jurusan ini sudah ada. Cabut role dari pengguna lama terlebih dahulu.'
                    );
                }
            }

            if ($scope === 'prodi') {
                $prodiId = (int) $dosen->id_program_studi;
                if (! $prodiId) {
                    throw new \Exception('Dosen belum memiliki program studi untuk role '.formatRoleName($roleName).'.');
                }

                $exists = User::query()
                    ->where('id', '!=', $target->id)
                    ->role($roleName)
                    ->where('userable_type', Dosen::class)
                    ->whereHasMorph('userable', [Dosen::class], fn ($q) => $q->where('id_program_studi', $prodiId))
                    ->exists();

                if ($exists) {
                    throw new \Exception(
                        formatRoleName($roleName).' untuk program studi ini sudah ada. Cabut role dari pengguna lama terlebih dahulu.'
                    );
                }
            }
        }
    }

    private function requireDosenForRole(User $user, string $roleName): Dosen
    {
        $dosen = $user->userable;

        if (! $dosen instanceof Dosen) {
            throw new \Exception('Role '.formatRoleName($roleName).' hanya dapat diberikan ke pengguna yang tertaut ke data dosen.');
        }

        $dosen->loadMissing('programStudi');

        return $dosen;
    }

    private function syncPejabatSurat(User $user, array $roles): void
    {
        if (! $user->userable instanceof Dosen) {
            return;
        }

        /** @var Dosen $dosen */
        $dosen = $user->userable;
        $dosen->loadMissing('programStudi');

        if (in_array('Koordinator_Jurusan', $roles, true) && $dosen->id_jurusan) {
            $fields = pejabatFieldsFromDosen($dosen);
            Jurusan::where('id', $dosen->id_jurusan)
                ->update([
                    'nama_kajur' => $fields['nama'],
                    'identitas_kajur' => $fields['identitas'],
                    'jenis_identitas_kajur' => $fields['jenis_identitas'],
                ]);
        }

        if (in_array('Koordinator_Prodi', $roles, true) && $dosen->id_program_studi) {
            $fields = pejabatFieldsFromDosen($dosen);
            ProgramStudi::where('id', $dosen->id_program_studi)
                ->update([
                    'nama_koorprodi' => $fields['nama'],
                    'identitas_koorprodi' => $fields['identitas'],
                    'jenis_identitas_koorprodi' => $fields['jenis_identitas'],
                ]);
        }
    }
}

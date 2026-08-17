<?php

namespace App\Services;

use App\Models\Dosen;
use App\Models\Jurusan;
use App\Models\Mahasiswa;
use App\Models\Perusahaan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileService
{
    /**
     * @return array{
     *     profile: User,
     *     bidangKeahlian: array<int, string>,
     *     dosenList: Collection,
     *     jurusans: Collection
     * }
     */
    public function dataForIndex(User $user): array
    {
        $bidangKeahlian = [];
        if ($user->userable instanceof Dosen) {
            $bidangKeahlian = $user->userable->bidang_keahlian
                ? explode(',', $user->userable->bidang_keahlian)
                : [];
        }

        if ($user->userable instanceof Perusahaan) {
            $user->userable->loadMissing('pembimbingLapang');
        }

        return [
            'profile' => $user,
            'bidangKeahlian' => $bidangKeahlian,
            'dosenList' => $user->hasRole('Mahasiswa')
                ? Dosen::query()->orderBy('nama_dosen')->get(['id', 'nama_dosen', 'telp'])
                : collect(),
            'jurusans' => $user->userable instanceof Dosen
                ? Jurusan::query()->orderBy('kode')->get(['id', 'nama'])
                : collect(),
        ];
    }

    public function listDosenProfiles(): Collection
    {
        return Dosen::query()->with(['jurusan', 'user'])->get();
    }

    public function ensureSelf(User $user): void
    {
        abort_unless($user->is(getInfoLogin()), 403);
    }

    public function updateProfile(User $user, Request $request): void
    {
        $this->ensureSelf($user);

        $request->validate([
            'fileImage' => 'nullable|image|mimes:jpeg,png,jpg,gif',
        ], [
            'fileImage.image' => 'File harus berupa gambar',
            'fileImage.mimes' => 'Format file harus jpeg, png, jpg, atau gif',
        ]);

        if ($request->hasFile('fileImage')) {
            $this->storeUserImage($user, $request->file('fileImage'));
        }

        if ($user->hasRole('Mahasiswa')) {
            $this->updateMahasiswaProfile($user, $request);
        } elseif ($user->userable instanceof Dosen) {
            $this->updateDosenProfile($user, $request);
        } elseif ($user->userable instanceof Perusahaan) {
            $this->updatePerusahaanProfile($user, $request);
        }

        $user->save();
        $user->userable?->save();
    }

    public function updatePassword(User $user, Request $request): void
    {
        $this->ensureSelf($user);

        if (Hash::check($request->passwordOld, $user->password)) {
            $user->update([
                'password' => Hash::make($request->passwordNew),
            ]);
        }
    }

    private function storeUserImage(User $user, UploadedFile $file): void
    {
        $filename = 'Users_'.rand(0, 999999999).'_'.rand(0, 999999999).'.'.$file->getClientOriginalExtension();
        $file->move(public_path('storage/images/users'), $filename);
        if ($user->image !== 'default.png') {
            File::delete(public_path('storage/images/users/'.$user->image));
        }
        $user->image = $filename;
    }

    private function updateMahasiswaProfile(User $user, Request $request): void
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:mahasiswas,email,'.$user->userable_id,
            'telp' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'kelas' => 'required',
            'semester' => ['required', Rule::in(Mahasiswa::SEMESTER_OPTIONS)],
            'alamat' => 'required',
            'dosen_wali' => 'required',
            'telp_dosen_wali' => 'required',
        ], [
            'name.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email tidak valid',
            'email.unique' => 'Email sudah digunakan',
            'telp.required' => 'Telp harus diisi',
            'jenis_kelamin.required' => 'Jenis Kelamin harus diisi',
            'kelas.required' => 'Kelas harus diisi',
            'semester.required' => 'Semester harus diisi',
            'semester.in' => 'Semester tidak valid',
            'alamat.required' => 'Alamat harus diisi',
            'dosen_wali.required' => 'Dosen Wali harus diisi',
            'telp_dosen_wali.required' => 'No. Telp Dosen Wali harus diisi',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->userable->nama_mhs = $request->name;
        $user->userable->email = $request->email;
        $user->userable->telp = $request->telp;
        $user->userable->jenis_kelamin = $request->jenis_kelamin;
        $user->userable->kelas = $request->kelas;
        $user->userable->semester = $request->semester;
        $user->userable->alamat = $request->alamat;
        $user->userable->dosen_wali = $request->dosen_wali;
        $user->userable->telp_dosen_wali = $request->telp_dosen_wali;
    }

    private function updateDosenProfile(User $user, Request $request): void
    {
        $dosenId = $user->userable_id;

        $request->validate([
            'jenis_nomor' => ['required', Rule::in(Dosen::JENIS_NOMOR_OPTIONS)],
            'nip' => [
                'required',
                'regex:/^\d+$/',
                'min:8',
                'max:20',
                Rule::unique('dosens', 'nip')->ignore($dosenId),
            ],
            'nidn' => [
                'nullable',
                Rule::unique('dosens', 'nidn')->ignore($dosenId),
            ],
            'username' => [
                'required',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'name' => 'required',
            'email' => 'required|email|unique:dosens,email,'.$dosenId,
            'telp' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'required',
            'id_jurusan' => 'required|exists:jurusans,id',
        ], [
            'jenis_nomor.required' => 'Jenis nomor harus diisi',
            'jenis_nomor.in' => 'Jenis nomor tidak valid',
            'nip.required' => 'Nomor harus diisi',
            'nip.regex' => 'Nomor harus berupa angka',
            'nip.min' => 'Nomor minimal 8 digit',
            'nip.max' => 'Nomor maksimal 20 digit',
            'nip.unique' => 'Nomor sudah digunakan',
            'nidn.unique' => 'NIDN sudah digunakan',
            'username.required' => 'Username harus diisi',
            'username.unique' => 'Username sudah digunakan',
            'name.required' => 'Nama harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email tidak valid',
            'email.unique' => 'Email sudah digunakan',
            'telp.required' => 'Telp harus diisi',
            'jenis_kelamin.required' => 'Jenis Kelamin harus diisi',
            'alamat.required' => 'Alamat harus diisi',
            'id_jurusan.required' => 'Jurusan harus diisi',
            'id_jurusan.exists' => 'Jurusan tidak valid',
        ]);

        $user->name = $request->name;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->userable->nip = $request->nip;
        $user->userable->jenis_nomor = normalizeJenisNomorDosen($request->jenis_nomor);
        $user->userable->nidn = filled($request->nidn) ? $request->nidn : null;
        $user->userable->nama_dosen = $request->name;
        $user->userable->email = $request->email;
        $user->userable->telp = $request->telp;
        $user->userable->jenis_kelamin = $request->jenis_kelamin;
        $user->userable->alamat = $request->alamat ?? '';
        $user->userable->id_jurusan = $request->id_jurusan;
        $user->userable->bidang_keahlian = $request->bidang_keahlian
            ? implode(', ', $request->bidang_keahlian)
            : ($user->userable->bidang_keahlian ?: '-');
    }

    private function updatePerusahaanProfile(User $user, Request $request): void
    {
        /** @var Perusahaan $perusahaan */
        $perusahaan = $user->userable;
        $pembimbingLapang = $perusahaan->pembimbingLapang
            ?? $perusahaan->syncPembimbingLapangAccount();

        $request->validate([
            'name' => 'required',
            'email' => 'nullable|email|unique:perusahaans,email,'.$perusahaan->id,
            'telp' => 'required',
            'alamat' => 'required',
            'deskripsi_perusahaan' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (empty(trim(strip_tags((string) $value)))) {
                        $fail('Deskripsi perusahaan harus diisi');
                    }
                },
            ],
            'nama_pl' => 'required',
            'nik' => [
                'required',
                'regex:/^\d+$/',
                Rule::unique('pembimbing_lapangs', 'nik')->ignore($pembimbingLapang->id),
            ],
        ], [
            'name.required' => 'Nama perusahaan harus diisi',
            'email.email' => 'Email tidak valid',
            'email.unique' => 'Email sudah digunakan',
            'telp.required' => 'No. telp harus diisi',
            'alamat.required' => 'Alamat harus diisi',
            'deskripsi_perusahaan.required' => 'Deskripsi perusahaan harus diisi',
            'nama_pl.required' => 'Nama pembimbing lapang harus diisi',
            'nik.required' => 'Nomor NIK pembimbing harus diisi',
            'nik.regex' => 'Nomor NIK harus berupa angka',
            'nik.unique' => 'Nomor NIK sudah digunakan',
        ]);

        $emailPerusahaan = filled($request->email) ? $request->email : null;

        $user->name = $request->name;
        $user->email = $emailPerusahaan;
        $perusahaan->nama_perusahaan = $request->name;
        $perusahaan->email = $emailPerusahaan;
        $perusahaan->telp = $request->telp;
        $perusahaan->alamat = $request->alamat;
        $perusahaan->deskripsi_perusahaan = $request->deskripsi_perusahaan;

        $pembimbingLapangPayload = [
            'nama_pl' => $request->nama_pl,
            'nik' => $request->nik,
            'telp' => $request->telp,
            'alamat' => $request->alamat,
        ];

        // Kolom email di pembimbing_lapangs NOT NULL — jangan timpa dengan null
        if ($emailPerusahaan) {
            $pembimbingLapangPayload['email'] = $emailPerusahaan;
        }

        $pembimbingLapang->update($pembimbingLapangPayload);
    }
}

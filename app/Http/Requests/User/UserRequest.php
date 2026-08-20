<?php

namespace App\Http\Requests\User;

use App\Models\User;
use App\Services\UserService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $roles = $this->roleList();
        $isStore = $this->isStore();
        $ignoreUser = $this->route('user');
        $isKoordinatorMagang = isActiveRole('Koordinator_Magang');
        $lockedJurusan = $isKoordinatorMagang && resolveUserJurusanId();
        $needsJurusan = ! $lockedJurusan
            && collect($roles)->intersect([...UserService::DOSEN_ROLES, 'Mahasiswa'])->isNotEmpty();
        $needsProdi = in_array('Mahasiswa', $roles, true) || in_array('Koordinator_Prodi', $roles, true);
        $needsPerusahaan = in_array('Pembimbing_Lapang', $roles, true);

        $usernameUnique = Rule::unique('users', 'username');
        $emailUnique = Rule::unique('users', 'email');
        if ($ignoreUser instanceof User) {
            $usernameUnique->ignore($ignoreUser->id);
            $emailUnique->ignore($ignoreUser->id);
        }

        return [
            'name' => 'required',
            'username' => ['required', $usernameUnique],
            'email' => ['required', 'email', $emailUnique],
            'password' => $isStore ? 'required' : 'nullable',
            'confirm_password' => $isStore ? 'required|same:password' : 'nullable',
            'picture' => 'nullable|image|mimes:png,jpg,jpeg',
            'roles' => 'required|array|min:1',
            'roles.*' => 'nullable|string',
            'id_jurusan' => [$needsJurusan ? 'required' : 'nullable', 'exists:jurusans,id'],
            'id_program_studi' => [$needsProdi ? 'required' : 'nullable', 'exists:program_studis,id'],
            'id_perusahaan' => [$needsPerusahaan ? 'required' : 'nullable', 'exists:perusahaans,id'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $roles = $this->roleList();
            if ($roles === []) {
                $validator->errors()->add('roles', 'Role harus diisi');

                return;
            }

            $hasDosen = collect($roles)->intersect(UserService::DOSEN_ROLES)->isNotEmpty();
            $hasMahasiswa = in_array('Mahasiswa', $roles, true);
            $hasPembimbing = in_array('Pembimbing_Lapang', $roles, true);
            $groups = (int) $hasDosen + (int) $hasMahasiswa + (int) $hasPembimbing;

            if ($groups > 1) {
                $validator->errors()->add(
                    'roles',
                    'Role dosen, mahasiswa, dan pembimbing lapangan tidak dapat digabung pada satu akun.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama harus diisi',
            'username.required' => 'Username harus diisi',
            'username.unique' => 'Username sudah ada',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email harus valid',
            'email.unique' => 'Email sudah ada',
            'password.required' => 'Password harus diisi',
            'confirm_password.required' => 'Konfirmasi password harus diisi',
            'confirm_password.same' => 'Konfirmasi password tidak sama',
            'picture.image' => 'File harus berupa gambar',
            'picture.mimes' => 'File harus png,jpg,jpeg',
            'roles.required' => 'Role harus diisi',
            'roles.min' => 'Role harus diisi',
            'id_jurusan.required' => 'Jurusan harus dipilih',
            'id_jurusan.exists' => 'Jurusan tidak valid',
            'id_program_studi.required' => 'Program studi harus dipilih',
            'id_program_studi.exists' => 'Program studi tidak valid',
            'id_perusahaan.required' => 'Perusahaan harus dipilih',
            'id_perusahaan.exists' => 'Perusahaan tidak valid',
        ];
    }

    private function isStore(): bool
    {
        return $this->route()?->getName() === 'apps.users.store';
    }

    /**
     * @return list<string>
     */
    private function roleList(): array
    {
        return collect($this->input('roles', []))
            ->filter(fn ($role) => filled($role))
            ->values()
            ->all();
    }
}

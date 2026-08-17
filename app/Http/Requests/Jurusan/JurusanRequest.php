<?php

namespace App\Http\Requests\Jurusan;

use App\Models\Dosen;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JurusanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $jurusan = $this->route('jurusan');
        $isStore = $this->route()->getName() === 'apps.jurusan.store';
        $jurusanId = $isStore ? null : ($jurusan?->id);

        return [
            'kode' => [
                'required',
                $isStore
                    ? 'unique:jurusans,kode'
                    : Rule::unique('jurusans', 'kode')->ignore($jurusan),
            ],
            'nama' => [
                'required',
                $isStore
                    ? 'unique:jurusans,nama'
                    : Rule::unique('jurusans', 'nama')->ignore($jurusan),
            ],
            'id_dosen_kajur' => [
                'nullable',
                'integer',
                // Saat create jurusan baru, pejabat belum bisa dipilih (belum ada dosen di jurusan itu).
                $isStore
                    ? 'prohibited'
                    : Rule::exists('dosens', 'id')->where(function ($query) use ($jurusanId) {
                        $query->where('id_jurusan', $jurusanId)
                            ->whereExists(function ($sub) {
                                $sub->selectRaw(1)
                                    ->from('users')
                                    ->whereColumn('users.userable_id', 'dosens.id')
                                    ->where('users.userable_type', Dosen::class);
                            });
                    }),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'kode.required' => 'Kode jurusan harus diisi',
            'kode.unique' => 'Kode jurusan sudah ada',
            'nama.required' => 'Nama jurusan harus diisi',
            'nama.unique' => 'Nama jurusan sudah ada',
            'id_dosen_kajur.prohibited' => 'Ketua Jurusan dapat ditetapkan setelah jurusan dibuat.',
            'id_dosen_kajur.exists' => 'Dosen harus dari jurusan ini dan sudah memiliki akun pengguna.',
        ];
    }
}

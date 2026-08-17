<?php

namespace App\Http\Requests\ProgramStudi;

use App\Models\Dosen;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProgramStudiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $programStudi = $this->route('programStudi');
        $isStore = $this->route()->getName() === 'apps.program-studi.store';
        $jurusanId = (int) $this->input('jurusan_id');

        return [
            'kode' => [
                'required',
                $isStore
                    ? 'unique:program_studis,kode'
                    : Rule::unique('program_studis', 'kode')->ignore($programStudi),
            ],
            'nama' => [
                'required',
                $isStore
                    ? 'unique:program_studis,nama'
                    : Rule::unique('program_studis', 'nama')->ignore($programStudi),
            ],
            'display' => [
                'required',
                $isStore
                    ? 'unique:program_studis,display'
                    : Rule::unique('program_studis', 'display')->ignore($programStudi),
            ],
            'jurusan_id' => 'required|exists:jurusans,id',
            'id_dosen_koorprodi' => [
                'nullable',
                'integer',
                Rule::exists('dosens', 'id')->where(function ($query) use ($jurusanId) {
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
            'kode.required' => 'Kode program studi harus diisi',
            'kode.unique' => 'Kode program studi sudah ada',
            'nama.required' => 'Nama program studi harus diisi',
            'nama.unique' => 'Nama program studi sudah ada',
            'display.required' => 'Singkatan program studi harus diisi',
            'display.unique' => 'Singkatan program studi sudah ada',
            'jurusan_id.required' => 'Pilih jurusan',
            'jurusan_id.exists' => 'Jurusan tidak valid',
            'id_dosen_koorprodi.exists' => 'Dosen harus dari jurusan yang sama dan sudah memiliki akun pengguna.',
        ];
    }
}

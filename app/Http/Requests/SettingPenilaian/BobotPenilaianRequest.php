<?php

namespace App\Http\Requests\SettingPenilaian;

use Illuminate\Foundation\Http\FormRequest;

class BobotPenilaianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'persentase' => 'required|array|size:3',
            'persentase.*' => 'required|integer|min:0|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'persentase.required' => 'Persentase bobot harus diisi.',
            'persentase.size' => 'Komponen penilaian tidak lengkap.',
            'persentase.*.required' => 'Bobot persentase harus diisi.',
            'persentase.*.integer' => 'Bobot persentase harus berupa angka.',
            'persentase.*.min' => 'Bobot persentase minimal 0%.',
            'persentase.*.max' => 'Bobot persentase maksimal 100%.',
        ];
    }
}

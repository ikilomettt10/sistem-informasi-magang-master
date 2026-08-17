<?php

namespace App\Http\Requests\Penilaian;

use Illuminate\Foundation\Http\FormRequest;

class PenilaianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nilai' => 'required|array',
            'nilai.*' => 'required|integer|min:0|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'nilai.required' => 'Nilai harus diisi.',
            'nilai.array' => 'Nilai harus berupa array.',
            'nilai.*.required' => 'Setiap kriteria harus diisi nilai.',
            'nilai.*.integer' => 'Nilai harus berupa angka.',
            'nilai.*.min' => 'Nilai minimal 0.',
            'nilai.*.max' => 'Nilai maksimal 100.',
        ];
    }
}

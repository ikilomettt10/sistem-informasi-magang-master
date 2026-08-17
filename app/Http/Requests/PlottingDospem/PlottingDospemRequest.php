<?php

namespace App\Http\Requests\PlottingDospem;

use Illuminate\Foundation\Http\FormRequest;

class PlottingDospemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update-plotting-dospem') ?? false;
    }

    public function rules(): array
    {
        return [
            'id_dosen' => ['required', 'integer', 'exists:dosens,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_dosen.required' => 'Dosen pembimbing wajib dipilih.',
            'id_dosen.exists' => 'Dosen pembimbing tidak valid.',
        ];
    }
}

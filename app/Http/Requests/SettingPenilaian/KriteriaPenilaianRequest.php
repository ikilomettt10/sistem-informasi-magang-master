<?php

namespace App\Http\Requests\SettingPenilaian;

use Illuminate\Foundation\Http\FormRequest;

class KriteriaPenilaianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_kriteria' => 'required|string|max:255',
            'kategori'      => 'required|in:pembimbing_lapang,bimbingan,ujian',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_kriteria.required' => 'Nama kriteria harus diisi.',
            'nama_kriteria.string'   => 'Nama kriteria harus berupa teks.',
            'nama_kriteria.max'      => 'Nama kriteria maksimal 255 karakter.',
            'kategori.required'      => 'Kategori kriteria harus diisi.',
            'kategori.in'            => 'Kategori kriteria tidak valid.',
        ];
    }
}

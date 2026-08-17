<?php

namespace App\Http\Requests\UjianMagang;

use Illuminate\Foundation\Http\FormRequest;

class RevisiUjianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'halaman'        => 'required|string|max:50',
            'catatan_revisi' => 'required|string|min:5',
        ];
    }

    public function messages(): array
    {
        return [
            'halaman.required'        => 'Nomor halaman wajib diisi.',
            'halaman.max'             => 'Nomor halaman maksimal 50 karakter.',
            'catatan_revisi.required' => 'Catatan revisi wajib diisi.',
            'catatan_revisi.min'      => 'Catatan revisi minimal 5 karakter.',
        ];
    }
}

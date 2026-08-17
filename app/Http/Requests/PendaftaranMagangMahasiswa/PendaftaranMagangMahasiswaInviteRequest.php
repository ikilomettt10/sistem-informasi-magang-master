<?php

namespace App\Http\Requests\PendaftaranMagangMahasiswa;

use Illuminate\Foundation\Http\FormRequest;

class PendaftaranMagangMahasiswaInviteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nim' => 'required|string|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'nim.required' => 'NIM mahasiswa wajib diisi.',
        ];
    }
}

<?php

namespace App\Http\Requests\PendaftaranMagangMahasiswa;

use Illuminate\Foundation\Http\FormRequest;

class PendaftaranMagangMahasiswaSimpanMulaiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mulai_magang' => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'mulai_magang.required' => 'Tanggal mulai magang wajib diisi.',
        ];
    }
}

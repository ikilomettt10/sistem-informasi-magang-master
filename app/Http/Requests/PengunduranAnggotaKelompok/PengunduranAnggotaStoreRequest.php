<?php

namespace App\Http\Requests\PengunduranAnggotaKelompok;

use Illuminate\Foundation\Http\FormRequest;

class PengunduranAnggotaStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create-pengunduran-anggota') ?? false;
    }

    public function rules(): array
    {
        return [
            'alasan' => ['required', 'string', 'min:10'],
            'bukti_file' => ['required', 'file', 'mimes:pdf', 'min:150'],
        ];
    }

    public function messages(): array
    {
        return [
            'alasan.required' => 'Alasan pengunduran wajib diisi.',
            'alasan.min' => 'Alasan pengunduran minimal 10 karakter.',
            'bukti_file.required' => 'Bukti pengunduran wajib diunggah.',
            'bukti_file.mimes' => 'Bukti pengunduran harus berformat PDF.',
            'bukti_file.min' => 'Ukuran file bukti pengunduran minimal 150 KB.',
        ];
    }
}

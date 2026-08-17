<?php

namespace App\Http\Requests\PembatalanPendaftaran;

use Illuminate\Foundation\Http\FormRequest;

class PembatalanPendaftaranStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create-pembatalan-pendaftaran') ?? false;
    }

    public function rules(): array
    {
        return [
            'alasan' => ['required', 'string', 'min:10', 'max:2000'],
            'bukti_file' => ['required', 'file', 'mimes:jpg,jpeg,pdf', 'max:300'],
        ];
    }

    public function messages(): array
    {
        return [
            'alasan.required' => 'Alasan pembatalan wajib diisi.',
            'alasan.min' => 'Alasan pembatalan minimal 10 karakter.',
            'bukti_file.required' => 'Bukti pembatalan wajib diunggah.',
            'bukti_file.mimes' => 'Bukti harus berupa file JPG atau PDF.',
            'bukti_file.max' => 'Ukuran bukti maksimal 300 KB.',
        ];
    }
}

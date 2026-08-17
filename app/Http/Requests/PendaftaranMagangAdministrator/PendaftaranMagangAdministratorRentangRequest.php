<?php

namespace App\Http\Requests\PendaftaranMagangAdministrator;

use Illuminate\Foundation\Http\FormRequest;

class PendaftaranMagangAdministratorRentangRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return ($user?->can('read-pendaftaran-magang-administrator') || $user?->can('read-pendaftaran-magang-mahasiswa')) ?? false;
    }

    public function rules(): array
    {
        return [
            'mulai_magang' => ['required', 'date'],
            'akhir_magang' => ['required', 'date', 'after_or_equal:mulai_magang'],
        ];
    }

    public function messages(): array
    {
        return [
            'mulai_magang.required' => 'Tanggal mulai magang wajib diisi.',
            'akhir_magang.required' => 'Tanggal akhir magang wajib diisi.',
            'akhir_magang.after_or_equal' => 'Tanggal akhir magang harus sama atau setelah tanggal mulai.',
        ];
    }
}

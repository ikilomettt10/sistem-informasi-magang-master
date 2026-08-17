<?php

namespace App\Http\Requests\PembatalanPendaftaran;

use Illuminate\Foundation\Http\FormRequest;

class PembatalanPendaftaranVerifikasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('acc-pembatalan-pendaftaran') ?? false;
    }

    public function rules(): array
    {
        return [
            'keputusan' => ['required', 'in:disetujui,ditolak'],
            'catatan_verifikator' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'keputusan.required' => 'Keputusan verifikasi wajib dipilih.',
            'keputusan.in' => 'Keputusan verifikasi tidak valid.',
        ];
    }
}

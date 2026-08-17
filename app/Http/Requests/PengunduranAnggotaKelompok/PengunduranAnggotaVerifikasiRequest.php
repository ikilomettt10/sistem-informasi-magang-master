<?php

namespace App\Http\Requests\PengunduranAnggotaKelompok;

use Illuminate\Foundation\Http\FormRequest;

class PengunduranAnggotaVerifikasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('acc-pengunduran-anggota') ?? false;
    }

    public function rules(): array
    {
        return [
            'keputusan' => ['required', 'in:disetujui,ditolak'],
            'catatan_verifikator' => ['nullable', 'string', 'max:2000'],
            'id_ketua_baru' => ['nullable', 'integer', 'exists:mahasiswas,id'],
        ];
    }
}

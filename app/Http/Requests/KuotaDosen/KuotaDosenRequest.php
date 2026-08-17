<?php

namespace App\Http\Requests\KuotaDosen;

use Illuminate\Foundation\Http\FormRequest;

class KuotaDosenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jumlah_kuota' => 'required|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'jumlah_kuota.required' => 'Jumlah kuota wajib diisi',
            'jumlah_kuota.min' => 'Jumlah kuota tidak boleh negatif',
        ];
    }
}

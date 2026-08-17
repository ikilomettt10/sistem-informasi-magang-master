<?php

namespace App\Http\Requests\Pemberkasan;

use Illuminate\Foundation\Http\FormRequest;

class PemberkasanAkhirVerifikasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_pemberkasan' => 'required|exists:pemberkasans,id',
            'status' => 'required|in:diverifikasi,revisi',
            'catatan' => 'nullable|string|max:2000',
        ];
    }

    public function messages(): array
    {
        return [
            'id_pemberkasan.required' => 'Dokumen wajib dipilih.',
            'status.required' => 'Status verifikasi wajib diisi.',
            'status.in' => 'Status verifikasi tidak valid.',
        ];
    }
}

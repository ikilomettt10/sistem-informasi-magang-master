<?php

namespace App\Http\Requests\Pemberkasan;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PemberkasanExportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array(activeRole(), ['Super_Admin', 'Koordinator_Magang', 'Admin_prodi'], true);
    }

    public function rules(): array
    {
        return [
            'id_jurusan' => ['nullable', 'integer', 'exists:jurusans,id'],
            'id_program_studi' => ['nullable', 'integer', 'exists:program_studis,id'],
            'tipe' => ['required', Rule::in(['excel', 'pdf'])],
        ];
    }

    public function messages(): array
    {
        return [
            'tipe.required' => 'Tipe export wajib dipilih.',
            'tipe.in' => 'Tipe export harus Excel atau PDF.',
            'id_jurusan.exists' => 'Jurusan tidak valid.',
            'id_program_studi.exists' => 'Program studi tidak valid.',
        ];
    }
}

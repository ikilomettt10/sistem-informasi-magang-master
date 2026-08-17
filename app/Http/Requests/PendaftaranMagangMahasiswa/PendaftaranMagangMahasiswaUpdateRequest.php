<?php

namespace App\Http\Requests\PendaftaranMagangMahasiswa;

use Illuminate\Foundation\Http\FormRequest;

class PendaftaranMagangMahasiswaUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [];
        $action = $this->input('action', 'pemberkasan');

        if ($action === 'pemberkasan') {
            foreach (request()->allFiles() as $key => $file) {
                if (str_starts_with($key, 'dokumen_')) {
                    $rules[$key] = ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'];
                }
            }
        }

        return $rules;
    }

    public function messages(): array
    {
        return [];
    }
}

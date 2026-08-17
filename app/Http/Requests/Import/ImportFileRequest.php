<?php

namespace App\Http\Requests\Import;

use Illuminate\Foundation\Http\FormRequest;

class ImportFileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'file' => 'required|mimes:xls,xlsx,csv',
        ];
    }

    public function messages(): array
    {
        return [
            'file.required' => 'File harus diisi',
            'file.mimes' => 'File harus berupa xls, xlsx, atau csv',
        ];
    }
}

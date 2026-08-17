<?php

namespace App\Http\Requests\PeriodeMagang;

use Illuminate\Foundation\Http\FormRequest;

class PeriodeMagangChangeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'is' => 'required|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'is.required' => 'Status periode harus dipilih',
            'is.in' => 'Status periode tidak valid',
        ];
    }
}

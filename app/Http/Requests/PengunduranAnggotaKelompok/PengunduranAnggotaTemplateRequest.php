<?php

namespace App\Http\Requests\PengunduranAnggotaKelompok;

use Illuminate\Foundation\Http\FormRequest;

class PengunduranAnggotaTemplateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'alasan' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'alasan.required' => 'Isi alasan mundur terlebih dahulu sebelum mengunduh template.',
            'alasan.min' => 'Alasan mundur minimal 10 karakter.',
        ];
    }
}

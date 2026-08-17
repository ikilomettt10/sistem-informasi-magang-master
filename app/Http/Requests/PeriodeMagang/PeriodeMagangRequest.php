<?php

namespace App\Http\Requests\PeriodeMagang;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class PeriodeMagangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'mulai_daftar' => 'required|date',
            'akhir_daftar' => 'required|date|after_or_equal:mulai_daftar',
            'mulai_magang' => 'required|date',
            'akhir_magang' => 'required|date|after_or_equal:mulai_magang',
            'mulai_pemberkasan' => 'required|date',
            'akhir_pemberkasan' => 'required|date|after_or_equal:mulai_pemberkasan',
        ];

        if (isActiveRole('Super_Admin')) {
            $rules['semester'] = 'required|in:Ganjil,Genap';
            $rules['tahun_akademik'] = ['required', 'regex:/^\d{4}\/\d{4}$/'];
        }

        return $rules;
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if (! isActiveRole('Super_Admin')) {
                return;
            }

            $tahun = (string) $this->input('tahun_akademik', '');
            if (! preg_match('/^(\d{4})\/(\d{4})$/', $tahun, $m)) {
                return;
            }

            if (((int) $m[2]) !== ((int) $m[1] + 1)) {
                $validator->errors()->add(
                    'tahun_akademik',
                    'Tahun akademik harus berurutan, contoh 2026/2027'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'semester.required' => 'Semester harus diisi',
            'semester.in' => 'Semester harus Ganjil atau Genap',
            'tahun_akademik.required' => 'Tahun akademik harus diisi',
            'tahun_akademik.regex' => 'Format tahun akademik harus YYYY/YYYY',
            'mulai_daftar.required' => 'Mulai daftar harus diisi',
            'akhir_daftar.required' => 'Akhir daftar harus diisi',
            'akhir_daftar.after_or_equal' => 'Akhir daftar harus sama atau setelah mulai daftar',
            'mulai_magang.required' => 'Mulai magang harus diisi',
            'akhir_magang.required' => 'Akhir magang harus diisi',
            'akhir_magang.after_or_equal' => 'Akhir magang harus sama atau setelah mulai magang',
            'mulai_pemberkasan.required' => 'Mulai pemberkasan harus diisi',
            'akhir_pemberkasan.required' => 'Akhir pemberkasan harus diisi',
            'akhir_pemberkasan.after_or_equal' => 'Akhir pemberkasan harus sama atau setelah mulai pemberkasan',
        ];
    }
}

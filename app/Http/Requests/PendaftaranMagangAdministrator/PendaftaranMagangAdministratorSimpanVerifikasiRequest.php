<?php

namespace App\Http\Requests\PendaftaranMagangAdministrator;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class PendaftaranMagangAdministratorSimpanVerifikasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('acc-pendaftaran-magang-mahasiswa') ?? false;
    }

    public function rules(): array
    {
        return [
            'dokumen' => ['required', 'array', 'min:1'],
            'dokumen.*.id' => ['required', 'integer', 'exists:pemberkasans,id'],
            'dokumen.*.status_verifikasi' => ['required', 'in:diverifikasi,revisi'],
            'dokumen.*.catatan' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            foreach ($this->input('dokumen', []) as $index => $item) {
                if (($item['status_verifikasi'] ?? '') === 'revisi' && trim((string) ($item['catatan'] ?? '')) === '') {
                    $validator->errors()->add(
                        "dokumen.$index.catatan",
                        'Catatan wajib diisi untuk dokumen yang direvisi.'
                    );
                }
            }
        });
    }
}

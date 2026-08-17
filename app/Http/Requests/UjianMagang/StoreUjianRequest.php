<?php

namespace App\Http\Requests\UjianMagang;

use Illuminate\Foundation\Http\FormRequest;

class StoreUjianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul_laporan_magang' => 'required|string|min:5',
            'dokumen_laporan' => [
                'required',
                'url',
                'max:500',
                function ($attribute, $value, $fail) {
                    $allowedDomains = [
                        'drive.google.com',
                        'docs.google.com',
                        'sheets.google.com',
                        'forms.google.com',
                        'onedrive.live.com',
                        'sharepoint.com',
                    ];

                    $host = parse_url($value, PHP_URL_HOST) ?? '';
                    $isAllowed = collect($allowedDomains)->some(fn ($domain) => str_contains($host, $domain));

                    if (! $isAllowed) {
                        $fail('Link dokumen hanya boleh dari Google Drive, Google Docs, atau OneDrive.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'judul_laporan_magang.required' => 'Judul laporan wajib diisi.',
            'judul_laporan_magang.min' => 'Judul laporan minimal 5 karakter.',
            'dokumen_laporan.required' => 'Link dokumen laporan wajib diisi.',
            'dokumen_laporan.url' => 'Link dokumen harus berupa URL yang valid.',
        ];
    }
}

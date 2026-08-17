<?php

namespace App\Http\Requests\Pemberkasan;

use App\Models\JenisDokumen;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class PemberkasanAkhirUploadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_jenis_dokumen' => 'required|exists:jenis_dokumens,id',
            'dokumen' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'link_url' => 'nullable|url|max:2048',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $jenis = JenisDokumen::find($this->integer('id_jenis_dokumen'));
            if (! $jenis) {
                return;
            }

            if ($jenis->isLink()) {
                if (! filled($this->input('link_url'))) {
                    $validator->errors()->add('link_url', 'URL laporan wajib diisi.');
                }
            } elseif (! $this->hasFile('dokumen')) {
                $validator->errors()->add('dokumen', 'File dokumen wajib diunggah.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'id_jenis_dokumen.required' => 'Jenis dokumen wajib dipilih.',
            'dokumen.mimes' => 'Format file tidak didukung.',
            'link_url.url' => 'URL tidak valid.',
        ];
    }
}

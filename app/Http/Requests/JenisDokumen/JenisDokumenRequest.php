<?php

namespace App\Http\Requests\JenisDokumen;

use Illuminate\Foundation\Http\FormRequest;

class JenisDokumenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => 'required',
            'jenis' => 'required|in:pendaftaran,ujian,pemberkasan',
            'tipe_dokumen' => 'required|in:pdf,doc,image,link',
            'tahap' => 'required|in:tahap_1,tahap_2,akhir',
            'max_ukuran' => 'required|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama harus diisi',
            'jenis.required' => 'Jenis harus diisi',
            'jenis.in' => 'Jenis dokumen tidak valid',
            'tipe_dokumen.required' => 'Tipe dokumen harus diisi',
            'tipe_dokumen.in' => 'Tipe dokumen tidak valid',
            'tahap.required' => 'Tahap harus diisi',
            'tahap.in' => 'Tahap dokumen tidak valid',
            'max_ukuran.required' => 'Maks. ukuran harus diisi',
            'max_ukuran.min' => 'Maks. ukuran minimal 1 KB',
        ];
    }
}

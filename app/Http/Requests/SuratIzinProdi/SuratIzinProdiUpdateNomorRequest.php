<?php

namespace App\Http\Requests\SuratIzinProdi;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SuratIzinProdiUpdateNomorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $kelompok = $this->route('kelompokMagang');
        $kelompok?->loadMissing(['mahasiswaKetua.programStudi', 'mahasiswas.programStudi', 'suratIzinProdi']);

        $jurusanId = $kelompok?->mahasiswaKetua?->programStudi?->jurusan_id
            ?? $kelompok?->mahasiswas->first()?->programStudi?->jurusan_id;

        $suratId = $kelompok?->suratIzinProdi?->id;

        return [
            'nomor_surat' => [
                'required',
                'string',
                'max:100',
                Rule::unique('surat_izin_prodis', 'nomor_surat')
                    ->where(fn ($query) => $query->where('id_jurusan', $jurusanId))
                    ->ignore($suratId),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nomor_surat.required' => 'Nomor surat wajib diisi.',
            'nomor_surat.unique' => 'Nomor surat sudah digunakan pada jurusan ini.',
        ];
    }
}

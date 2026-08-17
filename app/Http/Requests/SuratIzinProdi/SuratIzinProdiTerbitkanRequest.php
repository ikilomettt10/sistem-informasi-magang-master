<?php

namespace App\Http\Requests\SuratIzinProdi;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SuratIzinProdiTerbitkanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $kelompok = $this->route('kelompokMagang');
        $kelompok?->loadMissing(['mahasiswaKetua.programStudi', 'mahasiswas.programStudi']);

        $jurusanId = $kelompok?->mahasiswaKetua?->programStudi?->jurusan_id
            ?? $kelompok?->mahasiswas->first()?->programStudi?->jurusan_id;

        return [
            'nomor_surat' => [
                'required',
                'string',
                'max:100',
                Rule::unique('surat_izin_prodis', 'nomor_surat')->where(fn ($query) => $query->where('id_jurusan', $jurusanId)),
            ],
            'tanggal_surat' => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'nomor_surat.required' => 'Nomor surat wajib diisi.',
            'nomor_surat.unique' => 'Nomor surat sudah digunakan pada jurusan ini.',
            'tanggal_surat.required' => 'Tanggal surat wajib diisi.',
            'tanggal_surat.date' => 'Tanggal surat tidak valid.',
        ];
    }
}

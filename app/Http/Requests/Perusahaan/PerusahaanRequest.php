<?php

namespace App\Http\Requests\Perusahaan;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PerusahaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $perusahaan = $this->route('perusahaan');
        $isStore = $this->route()->getName() === 'apps.perusahaan.store';

        return [
            'nama_perusahaan' => [
                'required',
                $isStore
                    ? 'unique:perusahaans,nama_perusahaan'
                    : Rule::unique('perusahaans', 'nama_perusahaan')->ignore($perusahaan),
            ],
            'alamat' => 'required',
            'email' => [
                'nullable',
                'email',
                $isStore
                    ? 'unique:perusahaans,email'
                    : Rule::unique('perusahaans', 'email')->ignore($perusahaan),
            ],
            'telp' => 'required',
            'deskripsi_perusahaan' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (empty(trim(strip_tags((string) $value)))) {
                        $fail('Deskripsi perusahaan harus diisi');
                    }
                },
            ],
            'kuota_kelompok' => 'required|integer|min:1',
            'hanya_individu' => 'nullable|boolean',
            'wajib_proposal' => 'nullable|boolean',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'galeri' => 'nullable|array',
            'galeri.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_perusahaan.required' => 'Nama perusahaan harus diisi',
            'nama_perusahaan.unique' => 'Nama perusahaan sudah ada',
            'alamat.required' => 'Alamat harus diisi',
            'email.email' => 'Email harus valid',
            'email.unique' => 'Email sudah ada',
            'telp.required' => 'Telepon harus diisi',
            'deskripsi_perusahaan.required' => 'Deskripsi perusahaan harus diisi',
            'kuota_kelompok.required' => 'Kuota kelompok harus diisi',
            'kuota_kelompok.min' => 'Kuota kelompok minimal 1',
            'logo.image' => 'Logo harus berupa gambar',
            'logo.mimes' => 'Logo harus berformat jpg, jpeg, png, atau webp',
            'galeri.*.image' => 'File galeri harus berupa gambar',
            'galeri.*.mimes' => 'File galeri harus berformat jpg, jpeg, png, atau webp',
        ];
    }
}

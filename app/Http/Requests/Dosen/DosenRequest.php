<?php

namespace App\Http\Requests\Dosen;

use App\Models\Dosen;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DosenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('nidn') && trim((string) $this->nidn) === '') {
            $this->merge(['nidn' => null]);
        }
    }

    public function rules(): array
    {
        $dosen = $this->route('dosen');
        $isStore = $this->route()->getName() === 'apps.dosen.store';

        return [
            'jenis_nomor' => ['required', Rule::in(Dosen::JENIS_NOMOR_OPTIONS)],
            'nip' => [
                'required',
                'regex:/^\d+$/',
                'min:8',
                'max:20',
                $isStore
                    ? 'unique:dosens,nip'
                    : Rule::unique('dosens', 'nip')->ignore($dosen),
            ],
            'nidn' => [
                'nullable',
                $isStore
                    ? 'unique:dosens,nidn'
                    : Rule::unique('dosens', 'nidn')->ignore($dosen),
            ],
            'nama_dosen' => [
                'required',
                $isStore
                    ? 'unique:dosens,nama_dosen'
                    : Rule::unique('dosens', 'nama_dosen')->ignore($dosen),
            ],
            'email' => [
                'required',
                'email',
                $isStore
                    ? 'unique:dosens,email'
                    : Rule::unique('dosens', 'email')->ignore($dosen),
            ],
            'jenis_kelamin' => 'required|in:L,P',
            'telp' => 'nullable',
            'alamat' => 'nullable',
            'bidang_keahlian' => 'nullable|string|max:255',
            'id_jurusan' => 'required|exists:jurusans,id',
        ];
    }

    public function messages(): array
    {
        return [
            'jenis_nomor.required' => 'Jenis nomor harus diisi',
            'jenis_nomor.in' => 'Jenis nomor tidak valid',
            'nip.required' => 'Nomor harus diisi',
            'nip.regex' => 'Nomor harus berupa angka',
            'nip.min' => 'Nomor minimal 8 digit',
            'nip.max' => 'Nomor maksimal 20 digit',
            'nip.unique' => 'Nomor sudah ada',
            'nidn.unique' => 'NIDN sudah ada',
            'nama_dosen.required' => 'Nama harus diisi',
            'nama_dosen.unique' => 'Nama sudah ada',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email harus valid',
            'email.unique' => 'Email sudah ada',
            'jenis_kelamin.required' => 'Jenis kelamin harus diisi',
            'id_jurusan.required' => 'Jurusan harus diisi',
        ];
    }
}

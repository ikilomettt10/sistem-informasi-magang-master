<?php

namespace App\Http\Requests\Mahasiswa;

use App\Models\Mahasiswa;
use App\Models\PeriodeMagang;
use App\Models\ProgramStudi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class MahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $nullable = ['kelas', 'email', 'telp', 'alamat', 'semester', 'jenis_kelamin'];
        $payload = [];
        foreach ($nullable as $field) {
            if ($this->has($field) && $this->input($field) === '') {
                $payload[$field] = null;
            }
        }
        if ($payload !== []) {
            $this->merge($payload);
        }
    }

    public function rules(): array
    {
        $mahasiswa = $this->route('mahasiswa');
        $isStore = $this->route()->getName() === 'apps.mahasiswa.store';

        return [
            'kelas' => 'nullable|string',
            'nim' => [
                'required',
                $isStore
                    ? 'unique:mahasiswas,nim'
                    : Rule::unique('mahasiswas', 'nim')->ignore($mahasiswa),
            ],
            'nama_mhs' => 'required',
            'email' => [
                'nullable',
                'email',
                $isStore
                    ? 'unique:mahasiswas,email'
                    : Rule::unique('mahasiswas', 'email')->ignore($mahasiswa),
            ],
            'jenis_kelamin' => 'nullable|in:L,P',
            'telp' => 'nullable',
            'semester' => ['nullable', Rule::in(Mahasiswa::SEMESTER_OPTIONS)],
            'alamat' => 'nullable|string',
            'id_program_studi' => 'required|exists:program_studis,id',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $prodiId = $this->input('id_program_studi');
            if (! $prodiId) {
                return;
            }

            $prodi = ProgramStudi::find($prodiId);
            if (! $prodi?->jurusan_id) {
                $validator->errors()->add('id_program_studi', 'Program studi tidak memiliki jurusan');

                return;
            }

            $periodeAktif = PeriodeMagang::where('id_jurusan', $prodi->jurusan_id)
                ->where('is_active', true)
                ->first();

            if (! $periodeAktif?->tahun_akademik) {
                $validator->errors()->add(
                    'id_program_studi',
                    'Belum ada periode Magang aktif untuk jurusan program studi ini'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'nama_mhs.required' => 'Nama harus diisi',
            'nim.required' => 'NIM harus diisi',
            'nim.unique' => 'NIM sudah ada',
            'email.email' => 'Email harus valid',
            'email.unique' => 'Email sudah ada',
            'jenis_kelamin.in' => 'Jenis kelamin tidak valid',
            'semester.in' => 'Semester tidak valid',
            'id_program_studi.required' => 'Program studi harus diisi',
        ];
    }
}

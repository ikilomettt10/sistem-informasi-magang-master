<?php

namespace App\Http\Requests\Visitasi;

use App\Models\Visitasi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class VisitasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        if ($this->isMethod('post') && ! $this->route('visitasi')) {
            // Store: penugasan per kelompok
            return [
                'kelompoks'                   => 'required|array|min:1',
                'kelompoks.*.id_kelompok'     => 'required|exists:kelompok_magangs,id',
                'kelompoks.*.id_dosen'        => 'required|exists:dosens,id',
                'tanggal_penugasan'           => 'required|date',
            ];
        }

        // Update
        return [
            'tanggal_penugasan'    => 'nullable|date',
            'tanggal_visitasi'     => 'nullable|date',
            'id_dosen'             => 'nullable|exists:dosens,id',
            'status_visitasi'      => 'nullable|in:ditugaskan,selesai',
            'catatan'              => 'nullable|string|max:2000',
            'dokumentasi_visitasi' => 'nullable|array|max:5',
            'dokumentasi_visitasi.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'kelompoks.required'              => 'Pilih minimal satu kelompok.',
            'kelompoks.min'                   => 'Pilih minimal satu kelompok.',
            'kelompoks.*.id_kelompok.required' => 'Kelompok tidak valid.',
            'kelompoks.*.id_kelompok.exists'   => 'Kelompok tidak ditemukan.',
            'kelompoks.*.id_dosen.required'    => 'Pilih dosen visitor untuk setiap kelompok.',
            'kelompoks.*.id_dosen.exists'      => 'Dosen tidak ditemukan.',
            'tanggal_penugasan.required'       => 'Tanggal penugasan wajib diisi.',
            'tanggal_penugasan.date'           => 'Tanggal penugasan tidak valid.',
            'tanggal_visitasi.date'            => 'Tanggal visitasi tidak valid.',
            'status_visitasi.in'               => 'Status visitasi tidak valid.',
            'catatan.max'                      => 'Catatan maksimal 2000 karakter.',
            'dokumentasi_visitasi.max'         => 'Dokumentasi maksimal 5 foto.',
            'dokumentasi_visitasi.*.image'     => 'Dokumentasi harus berupa gambar.',
            'dokumentasi_visitasi.*.mimes'     => 'Dokumentasi harus berformat jpeg, png, atau jpg.',
            'dokumentasi_visitasi.*.max'       => 'Ukuran setiap dokumentasi maksimal 2MB.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $visitasi = $this->route('visitasi');

            if (! $visitasi instanceof Visitasi) {
                return;
            }

            if (in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin'], true)) {
                return;
            }

            if (! $this->filled('tanggal_visitasi')) {
                $validator->errors()->add('tanggal_visitasi', 'Tanggal visitasi wajib diisi.');
            }

            if (strlen((string) $this->input('catatan')) < 50) {
                $validator->errors()->add('catatan', 'Catatan minimal 50 karakter.');
            }

            $existingImages = json_decode($visitasi->dokumentasi_visitasi ?: '[]', true);
            $newImages = $this->file('dokumentasi_visitasi', []);
            $totalImages = count($existingImages) + count($newImages);

            if ($totalImages < 1) {
                $validator->errors()->add('dokumentasi_visitasi', 'Minimal satu foto dokumentasi wajib diunggah.');
            }
        });
    }
}

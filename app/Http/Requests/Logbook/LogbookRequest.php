<?php

namespace App\Http\Requests\Logbook;

use App\Models\Mahasiswa;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LogbookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $mahasiswa = $this->resolveMahasiswa();
        $kelompok  = $mahasiswa?->kelompokMagang;

        $mulaiMagang = $kelompok?->mulai_magang?->format('Y-m-d');
        $akhirMagang = $kelompok?->akhir_magang?->format('Y-m-d');

        // id_mahasiswa yang dipakai untuk unique constraint
        $idMahasiswa = $mahasiswa?->id ?? getInfoLogin()?->userable?->id;

        $tanggalRules = ['bail', 'required', 'date_format:Y-m-d'];

        if ($mulaiMagang) {
            $tanggalRules[] = 'after_or_equal:' . $mulaiMagang;
        }

        if ($akhirMagang) {
            $tanggalRules[] = 'before_or_equal:' . $akhirMagang;
        } else {
            $tanggalRules[] = 'before_or_equal:today';
        }

        $tanggalRules[] = Rule::unique('logbooks')->where(function ($query) use ($idMahasiswa) {
            return $query->where('id_mahasiswa', $idMahasiswa);
        })->ignore($this->route('logbook')?->id);

        return [
            'tanggal'               => $tanggalRules,
            'kegiatan'              => 'required|string|min:10',
            'dokumentasi_kegiatan'  => 'nullable|file|max:2048|mimes:jpg,jpeg,png,pdf',
        ];
    }

    public function messages(): array
    {
        $mahasiswa = $this->resolveMahasiswa();
        $kelompok  = $mahasiswa?->kelompokMagang;

        $mulaiLabel = $kelompok?->mulai_magang?->format('d/m/Y') ?? 'tanggal mulai magang';
        $akhirLabel = $kelompok?->akhir_magang?->format('d/m/Y') ?? 'tanggal selesai magang';

        return [
            'tanggal.required'          => 'Tanggal kegiatan wajib diisi.',
            'tanggal.date'              => 'Tanggal kegiatan harus berupa tanggal yang valid.',
            'tanggal.date_format'       => 'Tanggal kegiatan harus berupa tanggal yang valid.',
            'tanggal.after_or_equal'    => 'Tanggal kegiatan tidak boleh sebelum tanggal mulai magang (' . $mulaiLabel . ').',
            'tanggal.before_or_equal'   => 'Tanggal kegiatan tidak boleh setelah tanggal selesai magang (' . $akhirLabel . ').',
            'tanggal.unique'            => 'Anda sudah membuat logbook untuk tanggal ini.',
            'kegiatan.required'         => 'Deskripsi kegiatan wajib diisi.',
            'kegiatan.min'              => 'Deskripsi kegiatan minimal 10 karakter.',
            'dokumentasi_kegiatan.file' => 'Dokumentasi harus berupa file.',
            'dokumentasi_kegiatan.max'  => 'Ukuran file maksimal 2MB.',
            'dokumentasi_kegiatan.mimes'=> 'Format file harus jpg, jpeg, png, atau pdf.',
        ];
    }

    /**
     * Resolve mahasiswa yang logbooknya sedang diproses.
     * - Mahasiswa: dari userable login
     * - Koordinator/Developer: dari request id_mahasiswa
     */
    private function resolveMahasiswa(): ?Mahasiswa
    {
        $user = getInfoLogin();

        if (! $user) {
            return null;
        }

        $role = activeRole();

        if ($role === 'Mahasiswa') {
            $m = $user->userable;
            return $m instanceof Mahasiswa ? $m->loadMissing('kelompokMagang') : null;
        }

        if (in_array($role, ['Koordinator_Magang', 'Super_Admin'])) {
            $idMahasiswa = $this->input('id_mahasiswa')
                ?? $this->route('logbook')?->id_mahasiswa;

            if (! $idMahasiswa) {
                return null;
            }

            return Mahasiswa::with('kelompokMagang')->find($idMahasiswa);
        }

        return null;
    }
}


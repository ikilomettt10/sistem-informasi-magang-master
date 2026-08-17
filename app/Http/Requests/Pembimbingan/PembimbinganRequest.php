<?php

namespace App\Http\Requests\Pembimbingan;

use App\Models\Mahasiswa;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PembimbinganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $mahasiswa   = $this->resolveMahasiswa();
        $kelompok    = $mahasiswa?->kelompokMagang;

        $mulaiMagang    = $kelompok?->mulai_magang?->format('Y-m-d');
        $akhirMagang    = $kelompok?->akhir_magang?->format('Y-m-d');
        $idMahasiswa = $mahasiswa?->id ?? getInfoLogin()?->userable?->id;

        $tanggalRules = ['required', 'date'];

        if ($mulaiMagang) {
            $tanggalRules[] = 'after_or_equal:' . $mulaiMagang;
        }

        if ($akhirMagang) {
            $tanggalRules[] = 'before_or_equal:' . $akhirMagang;
        } else {
            $tanggalRules[] = 'before_or_equal:today';
        }

        $tanggalRules[] = Rule::unique('pembimbingans')->where(function ($query) use ($idMahasiswa) {
            return $query->where('id_mahasiswa', $idMahasiswa);
        })->ignore($this->route('pembimbingan')?->id);

        return [
            'tanggal'           => $tanggalRules,
            'catatan_mahasiswa' => 'required|string|min:10',
            'dokumentasi'       => 'nullable|file|max:2048|mimes:jpg,jpeg,png,pdf',
        ];
    }

    public function messages(): array
    {
        $mahasiswa  = $this->resolveMahasiswa();
        $kelompok   = $mahasiswa?->kelompokMagang;

        $mulaiLabel = $kelompok?->mulai_magang?->format('d/m/Y') ?? 'tanggal mulai magang';
        $akhirLabel = $kelompok?->akhir_magang?->format('d/m/Y') ?? 'tanggal selesai magang';

        return [
            'tanggal.required'          => 'Tanggal pembimbingan wajib diisi.',
            'tanggal.date'              => 'Tanggal pembimbingan harus berupa tanggal yang valid.',
            'tanggal.after_or_equal'    => 'Tanggal pembimbingan tidak boleh sebelum tanggal mulai magang (' . $mulaiLabel . ').',
            'tanggal.before_or_equal'   => 'Tanggal pembimbingan tidak boleh setelah tanggal selesai magang (' . $akhirLabel . ').',
            'tanggal.unique'            => 'Anda sudah membuat pembimbingan untuk tanggal ini.',
            'catatan_mahasiswa.required' => 'Catatan pembimbingan wajib diisi.',
            'catatan_mahasiswa.min'      => 'Catatan pembimbingan minimal 10 karakter.',
            'dokumentasi.file'           => 'Dokumentasi harus berupa file.',
            'dokumentasi.max'            => 'Ukuran file maksimal 2MB.',
            'dokumentasi.mimes'          => 'Format file harus jpg, jpeg, png, atau pdf.',
        ];
    }

    /**
     * Resolve mahasiswa yang pembimbingannya sedang diproses.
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
                ?? $this->route('pembimbingan')?->id_mahasiswa;

            if (! $idMahasiswa) {
                return null;
            }

            return Mahasiswa::with('kelompokMagang')->find($idMahasiswa);
        }

        return null;
    }
}


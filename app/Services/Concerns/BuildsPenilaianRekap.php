<?php

namespace App\Services\Concerns;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\Magang;
use App\Models\RekapitulasiPenilaian;
use App\Models\User;
use App\Services\PenilaianService;
use Illuminate\Support\Str;

trait BuildsPenilaianRekap
{
    public function rekapitulasiPayload(Magang $magang): array
    {
        $magang->load([
            'mahasiswa.programStudi',
            'mahasiswa.kelompokMagang.dosen',
            'mahasiswa.kelompokMagang.perusahaan',
            'ujianMagangs',
            'penilaianPembLaps',
            'penilaianDosenPembimbings',
            'penilaianUjians',
            'rekapitulasiPenilaian',
        ]);

        $kalkulasi = $this->kalkulasiNilai($magang->id);

        $rekapitulasi = $magang->rekapitulasiPenilaian;
        $allApproved = $rekapitulasi?->isFullyApproved() ?? false;
        $role = activeRole();
        $mahasiswa = $magang->mahasiswa;
        $user = getInfoLogin();
        abort_unless($user instanceof User, 401);
        if ($role === 'Koordinator_Prodi' && ! $user->relationLoaded('userable')) {
            $user->load('userable');
        }

        $canApproveKoorMagang = in_array($role, ['Koordinator_Magang', 'Super_Admin']) && $rekapitulasi?->approved_by_dospem && ! $rekapitulasi?->approved_by_koormagang;

        $canApproveKoorProdi = ! $rekapitulasi?->approved_by_koorprodi && (
            ($role === 'Koordinator_Prodi' && $this->isKoorProdiMatch($mahasiswa))
            || $role === 'Super_Admin'
            || ($role === 'Koordinator_Magang' && $rekapitulasi?->approved_by_koormagang)
        ) && $rekapitulasi?->approved_by_dospem;

        return [
            'title' => 'Rekapitulasi Penilaian',
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Penilaian', 'url' => route('apps.penilaian')],
                ['title' => 'Rekapitulasi Penilaian', 'is_active' => true],
            ],
            'magang' => $magang,
            'bobots' => $kalkulasi['bobots'],
            'rataPembLap' => round($kalkulasi['rataPembLap'], 2),
            'rataDosen' => round($kalkulasi['rataDosen'], 2),
            'rataUjian' => round($kalkulasi['rataUjian'], 2),
            'nilaiTertimbangPembLap' => $kalkulasi['nilaiTertimbangPembLap'],
            'nilaiTertimbangDosen' => $kalkulasi['nilaiTertimbangDosen'],
            'nilaiTertimbangUjian' => $kalkulasi['nilaiTertimbangUjian'],
            'totalNilai' => $kalkulasi['totalNilai'],
            'hurufMutu' => PenilaianService::getHurufMutu($kalkulasi['totalNilai']),
            'rekapitulasi' => $rekapitulasi,
            'allApproved' => $allApproved,
            'canApproveKoorMagang' => $canApproveKoorMagang,
            'canApproveKoorProdi' => $canApproveKoorProdi,
            'role' => $role,
        ];
    }

    /**
     * @return array{flash: string, message: string}
     */
    public function approveRekapitulasi(Magang $magang, ?string $type = null): array
    {
        $rekapitulasi = RekapitulasiPenilaian::where('id_magang', $magang->id)->firstOrFail();
        $role = activeRole();
        $type = $type ?? 'koormagang';

        if (! $rekapitulasi->approved_by_dospem) {
            return [
                'flash' => 'error',
                'message' => 'Tidak dapat menyetujui. Dosen Pembimbing belum menyetujui (nilai bimbingan belum diinput).',
            ];
        }

        if ($role === 'Koordinator_Magang') {
            if ($type === 'koorprodi') {
                if (! $rekapitulasi->approved_by_koormagang) {
                    return ['flash' => 'error', 'message' => 'Koordinator Magang harus menyetujui bagiannya terlebih dahulu.'];
                }
                if ($rekapitulasi->approved_by_koorprodi) {
                    return ['flash' => 'info', 'message' => 'Sudah disetujui sebelumnya.'];
                }
                $rekapitulasi->forceFill(['approved_by_koorprodi' => now()])->save();
            } else {
                if ($rekapitulasi->approved_by_koormagang) {
                    return ['flash' => 'info', 'message' => 'Sudah disetujui sebelumnya.'];
                }
                $rekapitulasi->forceFill(['approved_by_koormagang' => now()])->save();
            }
        } elseif ($role === 'Koordinator_Prodi') {
            if (! $rekapitulasi->approved_by_koormagang) {
                return ['flash' => 'error', 'message' => 'Koordinator Magang harus menyetujui terlebih dahulu.'];
            }
            $mahasiswa = $magang->load('mahasiswa.programStudi')->mahasiswa;
            if (! $this->isKoorProdiMatch($mahasiswa)) {
                abort(403, 'Anda tidak memiliki akses untuk menyetujui mahasiswa dari prodi ini.');
            }
            if ($rekapitulasi->approved_by_koorprodi) {
                return ['flash' => 'info', 'message' => 'Sudah disetujui sebelumnya.'];
            }
            $rekapitulasi->forceFill(['approved_by_koorprodi' => now()])->save();
        } elseif ($role === 'Super_Admin') {
            if ($type === 'koorprodi') {
                if ($rekapitulasi->approved_by_koorprodi) {
                    return ['flash' => 'info', 'message' => 'Sudah disetujui sebelumnya.'];
                }
                $rekapitulasi->forceFill(['approved_by_koorprodi' => now()])->save();
            } else {
                if ($rekapitulasi->approved_by_koormagang) {
                    return ['flash' => 'info', 'message' => 'Sudah disetujui sebelumnya.'];
                }
                $rekapitulasi->forceFill(['approved_by_koormagang' => now()])->save();
            }
        } else {
            abort(403);
        }

        $rekapitulasi->refresh();
        if ($rekapitulasi->isFullyApproved() && ! $rekapitulasi->document_token) {
            $rekapitulasi->forceFill([
                'document_token' => (string) Str::uuid(),
                'token_generated_at' => now(),
            ])->save();
        }

        return ['flash' => 'success', 'message' => 'Rekapitulasi berhasil disetujui.'];
    }

    public function resetApproval(Magang $magang): void
    {
        abort_unless(in_array(activeRole(), ['Koordinator_Magang', 'Super_Admin']), 403, 'Hanya Koordinator Magang dan Super Admin yang dapat melakukan reset approval.');

        $rekapitulasi = RekapitulasiPenilaian::where('id_magang', $magang->id)->first();
        if ($rekapitulasi) {
            $rekapitulasi->forceFill([
                'approved_by_koormagang' => null,
                'approved_by_koorprodi' => null,
                'document_token' => null,
                'token_generated_at' => null,
            ])->save();
        }
    }

    public function isKoorProdiMatch(Mahasiswa $mahasiswa): bool
    {
        $user = getInfoLogin();
        if (! $user instanceof User) {
            return false;
        }

        if (! $user->relationLoaded('userable')) {
            $user->load('userable');
        }

        $dosen = $user->userable;
        if (! $dosen instanceof Dosen) {
            return false;
        }
        if (! $dosen->id_program_studi || ! $mahasiswa->id_program_studi) {
            return false;
        }

        return (int) $dosen->id_program_studi === (int) $mahasiswa->id_program_studi;
    }
}

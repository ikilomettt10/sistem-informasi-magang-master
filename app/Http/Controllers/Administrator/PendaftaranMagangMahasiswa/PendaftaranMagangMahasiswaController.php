<?php

namespace App\Http\Controllers\Administrator\PendaftaranMagangMahasiswa;

use App\Http\Controllers\Controller;
use App\Models\KelompokMagang;
use App\Models\Mahasiswa;
use App\Models\Perusahaan;
use App\Models\UndanganKelompokMagang;
use App\Services\KelompokMagangService;
use App\Services\PemberkasanPendaftaranService;
use App\Services\PengunduranAnggotaKelompokService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PendaftaranMagangMahasiswaController extends Controller
{
    public function __construct(
        private KelompokMagangService $kelompokMagangService,
        private PemberkasanPendaftaranService $pemberkasanPendaftaranService,
        private PengunduranAnggotaKelompokService $pengunduranAnggotaKelompokService,
    ) {}

    public function index(Request $request)
    {
        $this->pemberkasanPendaftaranService->releaseExpiredSlots();

        $user = getInfoLogin();
        $mahasiswa = $user->userable;
        $pendaftaranList = collect();
        $undanganList = collect();
        $notifPengunduranUnread = collect();
        $tab = $request->query('tab', 'pendaftaran');
        if (! in_array($tab, ['pendaftaran', 'undangan'], true)) {
            $tab = 'pendaftaran';
        }

        if ($mahasiswa instanceof Mahasiswa) {
            $undanganList = UndanganKelompokMagang::with([
                'kelompokMagang.perusahaan',
                'pengirim',
            ])
                ->where('id_mahasiswa', $mahasiswa->id)
                ->whereIn('status', ['menunggu', 'diterima', 'ditolak', 'dibatalkan'])
                ->latest()
                ->get();

            $notifPengunduranUnread = $this->pengunduranAnggotaKelompokService->unreadForMahasiswa($mahasiswa);
        }

        if ($mahasiswa instanceof Mahasiswa && $mahasiswa->id_kelompok_magang) {
            $kelompok = KelompokMagang::with(['perusahaan.perusahaanProdis.programStudi', 'mahasiswas.magang'])
                ->find($mahasiswa->id_kelompok_magang);

            if ($kelompok) {
                $pendaftaranList = collect([$kelompok]);
            }
        }

        $mods = $notifPengunduranUnread->isNotEmpty()
            ? ['pendaftaran_magang_mahasiswa', 'pengunduran_anggota']
            : 'pendaftaran_magang_mahasiswa';

        return view('administrator.pendaftaran-magang-mahasiswa.index', [
            'title' => 'Pendaftaran Magang',
            'mods' => $mods,
            'breadcrumbs' => [
                ['title' => 'Dashboard', 'url' => route('apps.dashboard')],
                ['title' => 'Pendaftaran Magang', 'is_active' => true],
            ],
            'tab' => $tab,
            'pendaftaranList' => $pendaftaranList,
            'undanganList' => $undanganList,
            'idProdiMahasiswa' => $mahasiswa instanceof Mahasiswa ? $mahasiswa->id_program_studi : null,
            'notifPengunduranUnread' => $notifPengunduranUnread,
        ]);
    }

    public function store(Perusahaan $perusahaan): JsonResponse|RedirectResponse
    {
        $mahasiswa = $this->kelompokMagangService->resolveMahasiswa();
        $this->kelompokMagangService->ensurePerusahaanAllowed($perusahaan, $mahasiswa);

        if (! isProfileMahasiswaComplete($mahasiswa)) {
            $message = 'Lengkapi profile Anda terlebih dahulu sebelum mendaftar Magang.';

            if (request()->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return redirect()->route('apps.profile')->with('error', $message);
        }

        try {
            $kelompok = $this->kelompokMagangService->daftar($perusahaan, $mahasiswa);
            $redirectUrl = route('apps.pendaftaran-magang-mahasiswa.show', $kelompok);

            if (request()->expectsJson()) {
                return response()->json([
                    'message' => 'Pendaftaran Magang berhasil. Lengkapi data kelompok dan ajukan pendaftaran.',
                    'redirect' => $redirectUrl,
                ]);
            }

            return redirect()
                ->to($redirectUrl)
                ->with('success', 'Pendaftaran Magang berhasil. Lengkapi data kelompok dan ajukan pendaftaran.');
        } catch (\Throwable $e) {
            if (request()->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return redirect()
                ->route('apps.daftar-perusahaan.show', $perusahaan)
                ->with('error', $e->getMessage());
        }
    }

    public function create(Perusahaan $perusahaan)
    {
        $mahasiswa = $this->kelompokMagangService->resolveMahasiswa();
        $this->kelompokMagangService->ensurePerusahaanAllowed($perusahaan, $mahasiswa);

        if (! isProfileMahasiswaComplete($mahasiswa)) {
            return redirect()
                ->route('apps.profile')
                ->with('error', 'Lengkapi profile Anda terlebih dahulu sebelum mendaftar Magang.');
        }

        if ($mahasiswa->id_kelompok_magang) {
            $kelompok = KelompokMagang::find($mahasiswa->id_kelompok_magang);

            if ($kelompok) {
                return redirect()->route('apps.pendaftaran-magang-mahasiswa.show', $kelompok);
            }
        }

        return redirect()->route('apps.daftar-perusahaan.show', $perusahaan);
    }
}

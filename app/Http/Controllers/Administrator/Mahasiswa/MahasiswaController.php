<?php

namespace App\Http\Controllers\Administrator\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Import\ImportFileRequest;
use App\Http\Requests\Mahasiswa\MahasiswaRequest;
use App\Models\Mahasiswa;
use App\Services\MahasiswaService;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function __construct(private MahasiswaService $mahasiswaService)
    {
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', Mahasiswa::class);

        $data = $this->mahasiswaService->listForIndex([
            'program_studi' => $request->query('program_studi', 'semua'),
            'tahun_akademik' => $request->query('tahun_akademik', 'semua'),
        ]);

        return view('administrator.mahasiswa.index', [
            'title' => 'Mahasiswa',
            'mods' => 'mahasiswa',
            'breadcrumbs' => [
                [
                    'title' => 'Dashboard',
                    'url' => route('apps.dashboard'),
                ],
                [
                    'title' => 'Master Data',
                    'is_active' => true,
                ],
                [
                    'title' => 'Mahasiswa',
                    'is_active' => true,
                ],
            ],
            'mhs' => $data['mhs'],
            'prodi' => $data['prodi'],
            'tahunOptions' => $data['tahunOptions'],
            'filterTahun' => $data['filterTahun'],
            'filterProdi' => $data['filterProdi'],
        ]);
    }

    public function store(MahasiswaRequest $request)
    {
        $this->authorize('create', Mahasiswa::class);

        try {
            $this->mahasiswaService->create($request->validated());

            return redirect()->route('apps.mahasiswa')->with('success', 'Data berhasil ditambahkan');
        } catch (\RuntimeException $e) {
            return redirect()->route('apps.mahasiswa')->with('error', $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->route('apps.mahasiswa')->with('error', $e->getMessage());
        }
    }

    public function show(Mahasiswa $mahasiswa)
    {
        $this->authorize('view', $mahasiswa);

        return response()->json($mahasiswa);
    }

    public function update(MahasiswaRequest $request, Mahasiswa $mahasiswa)
    {
        $this->authorize('update', $mahasiswa);

        try {
            $this->mahasiswaService->update($mahasiswa, $request->validated());

            return redirect()->route('apps.mahasiswa')->with('success', 'Data berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->route('apps.mahasiswa')->with('error', $e->getMessage());
        }
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $this->authorize('delete', $mahasiswa);

        try {
            $this->mahasiswaService->delete($mahasiswa);

            return $this->successResponse('Data berhasil di hapus');
        } catch (\Exception $e) {
            return $this->exceptionResponse($e);
        }
    }

    public function import(ImportFileRequest $request)
    {
        $this->authorize('import', Mahasiswa::class);

        try {
            $imported = $this->mahasiswaService->import($request->file('file'));

            if ($imported < 1) {
                return redirect()->route('apps.mahasiswa')->with(
                    'error',
                    'Tidak ada baris mahasiswa yang terbaca. Pastikan sheet "Mahasiswa" berisi data di bawah header, kolom NIM terisi, dan Prodi memakai kode (contoh: TRPL).'
                );
            }

            return redirect()->route('apps.mahasiswa')->with(
                'success',
                "Berhasil import {$imported} mahasiswa"
            );
        } catch (\Illuminate\Validation\ValidationException $e) {
            $message = collect($e->errors())->flatten()->first() ?? 'Validasi import gagal';

            return redirect()->route('apps.mahasiswa')->with('error', $message);
        } catch (\Throwable $e) {
            $previous = $e->getPrevious();
            while ($previous) {
                if ($previous instanceof \Illuminate\Validation\ValidationException) {
                    $message = collect($previous->errors())->flatten()->first() ?? 'Validasi import gagal';

                    return redirect()->route('apps.mahasiswa')->with('error', $message);
                }
                $previous = $previous->getPrevious();
            }

            report($e);

            $message = $e->getMessage();
            if ($message === '' || str_contains(strtolower($message), 'sqlstate')) {
                $message = 'Import gagal. Periksa file Excel, kode prodi, dan pastikan ada Periode Magang aktif untuk jurusan prodi tersebut.';
            }

            return redirect()->route('apps.mahasiswa')->with('error', $message);
        }
    }

    public function exportExcel()
    {
        $this->authorize('export', Mahasiswa::class);

        return $this->mahasiswaService->exportExcel();
    }
}

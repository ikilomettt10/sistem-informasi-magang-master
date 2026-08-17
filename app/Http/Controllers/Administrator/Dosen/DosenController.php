<?php

namespace App\Http\Controllers\Administrator\Dosen;

use App\Http\Controllers\Controller;
use App\Http\Requests\Import\ImportFileRequest;
use App\Http\Requests\Dosen\DosenRequest;
use App\Models\Dosen;
use App\Services\DosenService;
use Illuminate\Validation\ValidationException;

class DosenController extends Controller
{
    public function __construct(private DosenService $dosenService)
    {
    }

    public function index()
    {
        $this->authorize('viewAny', Dosen::class);

        $data = $this->dosenService->listForIndex();

        return view('administrator.dosen.index', [
            'title' => 'Dosen',
            'mods' => 'dosen',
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
                    'title' => 'Dosen',
                    'is_active' => true,
                ],
            ],
            'dataDosen' => $data['dataDosen'],
            'jurusans' => $data['jurusans'],
        ]);
    }

    public function store(DosenRequest $request)
    {
        $this->authorize('create', Dosen::class);

        try {
            $this->dosenService->create($request);

            return redirect()->route('apps.dosen')->with('success', 'Data berhasil ditambahkan');
        } catch (ValidationException $e) {
            return redirect()->route('apps.dosen')->with(
                'error',
                collect($e->errors())->flatten()->first() ?? 'Validasi gagal'
            );
        } catch (\RuntimeException $e) {
            return redirect()->route('apps.dosen')->with('error', $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->route('apps.dosen')->with('error', $e->getMessage());
        }
    }

    public function show(Dosen $dosen)
    {
        $this->authorize('view', $dosen);

        return response()->json($dosen);
    }

    public function update(DosenRequest $request, Dosen $dosen)
    {
        $this->authorize('update', $dosen);

        try {
            $this->dosenService->update($dosen, $request);

            return redirect()->route('apps.dosen')->with('success', 'Data berhasil diperbarui');
        } catch (ValidationException $e) {
            return redirect()->route('apps.dosen')->with(
                'error',
                collect($e->errors())->flatten()->first() ?? 'Validasi gagal'
            );
        } catch (\Exception $e) {
            return redirect()->route('apps.dosen')->with('error', $e->getMessage());
        }
    }

    public function destroy(Dosen $dosen)
    {
        $this->authorize('delete', $dosen);

        try {
            $this->dosenService->delete($dosen);

            return $this->successResponse('Data berhasil di hapus');
        } catch (\Exception $e) {
            return $this->exceptionResponse($e);
        }
    }

    public function import(ImportFileRequest $request)
    {
        $this->authorize('import', Dosen::class);

        try {
            $imported = $this->dosenService->import($request->file('file'));

            if ($imported < 1) {
                return redirect()->route('apps.dosen')->with(
                    'error',
                    'Tidak ada baris dosen yang terbaca. Pastikan sheet "Dosen" berisi data di bawah header, kolom Nomor terisi, dan Jurusan memakai kode (contoh: J01).'
                );
            }

            return redirect()->route('apps.dosen')->with(
                'success',
                "Berhasil import {$imported} dosen"
            );
        } catch (ValidationException $e) {
            $message = collect($e->errors())->flatten()->first() ?? 'Validasi import gagal';

            return redirect()->route('apps.dosen')->with('error', $message);
        } catch (\Exception $e) {
            return redirect()->route('apps.dosen')->with('error', $e->getMessage());
        }
    }

    public function exportExcel()
    {
        $this->authorize('export', Dosen::class);

        return $this->dosenService->exportExcel();
    }
}

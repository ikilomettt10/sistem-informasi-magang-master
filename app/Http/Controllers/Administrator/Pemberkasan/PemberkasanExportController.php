<?php

namespace App\Http\Controllers\Administrator\Pemberkasan;

use App\Exports\PemberkasanExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pemberkasan\PemberkasanExportRequest;
use App\Services\PemberkasanExportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PemberkasanExportController extends Controller
{
    public function __construct(private PemberkasanExportService $exportService)
    {
    }

    public function export(PemberkasanExportRequest $request): BinaryFileResponse|\Illuminate\Http\Response
    {
        $payload = $this->exportService->buildExportPayload($request);

        if ($request->validated('tipe') === 'pdf') {
            $pdf = Pdf::loadView('administrator.pemberkasan.exports.pdf', [
                'mahasiswaRows' => $payload['mahasiswaRows'],
                'dosenRows' => $payload['dosenRows'],
                'rekap' => $payload['rekap'],
                'periodeLabel' => $payload['periodeLabel'],
                'generatedAt' => now()->format('d/m/Y H:i'),
            ])->setPaper('a4', 'landscape');

            return $pdf->download($payload['filename']);
        }

        return Excel::download(
            new PemberkasanExport(
                $payload['mahasiswaRows'],
                $payload['dosenRows'],
                $payload['rekap']
            ),
            $payload['filename']
        );
    }
}

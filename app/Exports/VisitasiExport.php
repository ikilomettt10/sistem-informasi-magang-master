<?php

namespace App\Exports;

use App\Models\Visitasi;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class VisitasiExport implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    protected array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection(): Collection
    {
        $visitasis = Visitasi::with([
            'dosen.programStudi',
            'perusahaan',
            'kelompokMagang.mahasiswas.programStudi',
        ])
            ->whereNotNull('published_at')
            ->when(!empty($this->filters['id_program_studi']), function ($q) {
                $q->whereHas(
                    'kelompokMagang.mahasiswas',
                    fn ($sq) => $sq->where('id_program_studi', $this->filters['id_program_studi'])
                );
            })
            ->when(!empty($this->filters['status_visitasi']), function ($q) {
                $q->where('status_visitasi', $this->filters['status_visitasi']);
            })
            ->orderBy('tanggal_penugasan', 'asc')
            ->get();

        return $visitasis->map(function ($v, $index) {
            $statusLabel = match ($v->status_visitasi) {
                'ditugaskan' => 'Ditugaskan',
                'selesai'    => 'Selesai',
                default      => $v->status_visitasi,
            };

            // Ambil prodi dari mahasiswa pertama di kelompok (umumnya satu prodi per kelompok)
            $prodiNama = $v->kelompokMagang?->mahasiswas?->first()?->programStudi?->nama ?? '-';

            return [
                'no'                 => $index + 1,
                'nama_dosen'         => $v->dosen?->nama_dosen ?? '-',
                'perusahaan'         => $v->perusahaan?->nama_perusahaan ?? '-',
                'kelompok'           => $v->kelompokMagang?->nama_kelompok ?? '-',
                'prodi'              => $prodiNama,
                'tanggal_penugasan'  => $v->tanggal_penugasan?->format('d/m/Y') ?? '-',
                'tanggal_visitasi'   => $v->tanggal_visitasi?->format('d/m/Y') ?? '-',
                'status'             => $statusLabel,
                'catatan'            => $v->catatan ?? '-',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No',
            'Dosen Visitasi',
            'Perusahaan',
            'Kelompok Magang',
            'Program Studi',
            'Tanggal Penugasan',
            'Tanggal Visitasi',
            'Status',
            'Catatan',
        ];
    }

    public function title(): string
    {
        return 'Data Visitasi';
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType'   => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'D9EAD3'],
                ],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 28,
            'C' => 30,
            'D' => 20,
            'E' => 25,
            'F' => 18,
            'G' => 18,
            'H' => 15,
            'I' => 35,
        ];
    }
}

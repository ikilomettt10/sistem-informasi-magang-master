<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PemberkasanDosenSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    public function __construct(protected Collection $rows)
    {
    }

    public function collection(): Collection
    {
        return $this->rows->values()->map(function (array $row, int $index) {
            return [
                $index + 1,
                $row['nama_dosen'],
                $row['jenis_nomor'],
                $row['nomor'],
                $row['jumlah_mahasiswa'],
                $row['perusahaan'],
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Dosen',
            'Jenis Nomor',
            'Nomor',
            'Jumlah Mahasiswa Bimbingan',
            'Perusahaan Mahasiswa Bimbingan',
        ];
    }

    public function title(): string
    {
        return 'Dosen Pembimbing';
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '1F4E3D'],
                ],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 32,
            'C' => 14,
            'D' => 22,
            'E' => 24,
            'F' => 36,
        ];
    }
}

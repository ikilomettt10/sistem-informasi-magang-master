<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PemberkasanMahasiswaSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    public function __construct(protected Collection $rows)
    {
    }

    public function collection(): Collection
    {
        return $this->rows->values()->map(function (array $row, int $index) {
            return [
                $index + 1,
                $row['nama'],
                $row['nim'],
                $row['kelas'],
                $row['telp'],
                $row['email'],
                $row['jurusan'],
                $row['prodi'],
                $row['peran'],
                $row['perusahaan'],
                $row['tahap_1'] ? '☑' : '☐',
                $row['tahap_2'] ? '☑' : '☐',
                $row['pemberkasan_akhir'] ? '☑' : '☐',
                $row['selesai_magang'] ? '☑' : '☐',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama',
            'NIM',
            'Kelas',
            'Nomor Telp',
            'Email',
            'Jurusan',
            'Prodi',
            'Peran Kelompok',
            'Perusahaan Magang',
            'Tahap Pendaftaran 1',
            'Tahap Pendaftaran 2',
            'Pemberkasan Akhir',
            'Selesai Magang',
        ];
    }

    public function title(): string
    {
        return 'Pemberkasan Mahasiswa';
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->getStyle('K:N')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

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
            'B' => 28,
            'C' => 16,
            'D' => 12,
            'E' => 16,
            'F' => 28,
            'G' => 24,
            'H' => 28,
            'I' => 14,
            'J' => 28,
            'K' => 18,
            'L' => 18,
            'M' => 18,
            'N' => 16,
        ];
    }
}

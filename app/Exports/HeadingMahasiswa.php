<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class HeadingMahasiswa extends DefaultValueBinder implements FromCollection, WithHeadings, WithTitle, WithColumnFormatting, WithColumnWidths, WithCustomValueBinder, WithStyles
{
    public function collection()
    {
        return new Collection([
            [
                '3A',
                '123456789',
                'Test Mahasiswa',
                'L',
                'TRPL',
                'Semester 7',
                '',
                '081234567890',
                'Banyuwangi',
            ],
        ]);
    }

    public function headings(): array
    {
        return [
            'Kelas (opsional)',
            'NIM (wajib)',
            'Nama (wajib)',
            'Jenis Kelamin (opsional)',
            'Prodi (wajib)',
            'Semester (opsional)',
            'Email (opsional)',
            'Nomor Telepon (opsional)',
            'Alamat (opsional)',
        ];
    }

    public function bindValue(Cell $cell, $value)
    {
        if (in_array($cell->getColumn(), ['B', 'E', 'H'], true) && $value !== null && $value !== '') {
            $cell->setValueExplicit((string) $value, DataType::TYPE_STRING);

            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_TEXT,
            'E' => NumberFormat::FORMAT_TEXT,
            'H' => NumberFormat::FORMAT_TEXT,
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 16,
            'B' => 14,
            'C' => 22,
            'D' => 24,
            'E' => 14,
            'F' => 20,
            'G' => 22,
            'H' => 24,
            'I' => 18,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $range = 'A1:I2';

        $sheet->getStyle('A1:I1')->applyFromArray([
            'font' => [
                'bold' => true,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'D9EAD3'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
        ]);

        $sheet->getStyle($range)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sheet->getRowDimension(1)->setRowHeight(30);

        return [];
    }

    public function title(): string
    {
        return 'Mahasiswa';
    }
}

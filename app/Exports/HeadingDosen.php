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

class HeadingDosen extends DefaultValueBinder implements FromCollection, WithHeadings, WithTitle, WithColumnFormatting, WithColumnWidths, WithCustomValueBinder, WithStyles
{
    public function collection()
    {
        return new Collection([
            [
                'NIP',
                '198001012005011001',
                '0001018001',
                'Dr. Budi Santoso, S.Kom., M.Kom.',
                'L',
                'budi.santoso@kampus.ac.id',
                '081234567890',
                'Perumahan Dosen Blok A1',
                'Software Engineering',
                'J01',
            ],
        ]);
    }

    public function headings(): array
    {
        return [
            'Jenis Nomor (opsional)',
            'Nomor (wajib)',
            'NIDN (opsional)',
            'Nama (wajib)',
            'Jenis Kelamin (wajib)',
            'Email (wajib)',
            'Nomor Telepon (opsional)',
            'Alamat (opsional)',
            'Bidang Keahlian (opsional)',
            'Jurusan (wajib)',
        ];
    }

    public function bindValue(Cell $cell, $value)
    {
        if (in_array($cell->getColumn(), ['B', 'C', 'G'], true) && $value !== null && $value !== '') {
            $cell->setValueExplicit((string) $value, DataType::TYPE_STRING);

            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function columnFormats(): array
    {
        return [
            'B' => NumberFormat::FORMAT_TEXT,
            'C' => NumberFormat::FORMAT_TEXT,
            'G' => NumberFormat::FORMAT_TEXT,
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 22,
            'B' => 22,
            'C' => 14,
            'D' => 32,
            'E' => 22,
            'F' => 28,
            'G' => 20,
            'H' => 28,
            'I' => 24,
            'J' => 14,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $range = 'A1:J2';

        $sheet->getStyle('A1:J1')->applyFromArray([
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
        return 'Dosen';
    }
}

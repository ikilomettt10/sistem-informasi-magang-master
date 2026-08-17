<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PetunjukPerusahaan implements FromCollection, WithHeadings, WithTitle, WithColumnWidths, WithStyles
{
    public function collection()
    {
        return new Collection($this->petunjukRows());
    }

    public function headings(): array
    {
        return [
            'Kolom',
            'Status',
            'Keterangan',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 22,
            'B' => 14,
            'C' => 70,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = count($this->petunjukRows()) + 1;

        $sheet->getStyle('A1:C1')->applyFromArray([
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

        $sheet->getStyle("A1:C{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true,
            ],
        ]);

        $sheet->getRowDimension(1)->setRowHeight(28);

        return [];
    }

    public function title(): string
    {
        return 'Petunjuk';
    }

    private function petunjukRows(): array
    {
        return [
            ['Nama Perusahaan', 'Wajib', 'Nama lengkap perusahaan. Baris tanpa nama akan dilewati.'],
            ['Alamat Perusahaan', 'Opsional', 'Boleh dikosongkan - jika kosong diisi "-" secara otomatis.'],
            ['Email Perusahaan', 'Opsional', 'Boleh dikosongkan. Jika diisi, dipakai untuk akun pembimbing lapang.'],
            ['Telepon Perusahaan', 'Opsional', 'Boleh dikosongkan - jika kosong diisi "-" secara otomatis. Format teks agar tidak berubah jadi angka.'],
            ['(Catatan)', '-', 'Hapus baris contoh sebelum import. Isi data mulai baris 2 di sheet Perusahaan.'],
        ];
    }
}

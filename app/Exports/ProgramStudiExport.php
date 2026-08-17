<?php

namespace App\Exports;

use App\Models\ProgramStudi;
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

class ProgramStudiExport implements FromCollection, WithHeadings, WithTitle, WithColumnWidths, WithStyles
{
    public function __construct(private bool $withPetunjukMahasiswa = false)
    {
    }

    public function collection()
    {
        $prodis = ProgramStudi::query()
            ->select('kode', 'nama')
            ->orderBy('kode')
            ->get()
            ->values();

        if (! $this->withPetunjukMahasiswa) {
            return $prodis;
        }

        $petunjuk = $this->petunjukRowsMahasiswa();
        $max = max($prodis->count(), count($petunjuk));
        $rows = new Collection();

        for ($i = 0; $i < $max; $i++) {
            $rows->push([
                $prodis[$i]->kode ?? '',
                $prodis[$i]->nama ?? '',
                '',
                $petunjuk[$i][0] ?? '',
                $petunjuk[$i][1] ?? '',
                $petunjuk[$i][2] ?? '',
            ]);
        }

        return $rows;
    }

    public function headings(): array
    {
        if (! $this->withPetunjukMahasiswa) {
            return [
                'Kode Program Studi',
                'Nama Program Studi',
            ];
        }

        return [
            'Kode Program Studi',
            'Nama Program Studi',
            '',
            'Kolom',
            'Status',
            'Keterangan',
        ];
    }

    public function columnWidths(): array
    {
        if (! $this->withPetunjukMahasiswa) {
            return [
                'A' => 20,
                'B' => 45,
            ];
        }

        return [
            'A' => 20,
            'B' => 45,
            'C' => 3,
            'D' => 16,
            'E' => 12,
            'F' => 70,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $prodiCount = ProgramStudi::query()->count();
        $prodiLastRow = max(1, $prodiCount + 1);

        $sheet->getStyle('A1:B1')->applyFromArray([
            'font' => ['bold' => true],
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

        $sheet->getStyle("A1:B{$prodiLastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        if ($this->withPetunjukMahasiswa) {
            $petunjukLastRow = count($this->petunjukRowsMahasiswa()) + 1;

            $sheet->getStyle('D1:F1')->applyFromArray([
                'font' => ['bold' => true],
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

            $sheet->getStyle("D1:F{$petunjukLastRow}")->applyFromArray([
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

            $sheet->getStyle('C1:C'.$petunjukLastRow)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_NONE,
                    ],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_NONE,
                ],
            ]);
        }

        $sheet->getRowDimension(1)->setRowHeight(28);

        return [];
    }

    public function title(): string
    {
        return 'Program Studi';
    }

    private function petunjukRowsMahasiswa(): array
    {
        return [
            ['Kelas', 'Opsional', 'Boleh dikosongkan - dilengkapi di profile'],
            ['NIM', 'Wajib', 'Juga dipakai sebagai username & password akun'],
            ['Nama', 'Wajib', 'Nama lengkap mahasiswa'],
            ['Jenis Kelamin', 'Opsional', 'Isi L atau P - boleh dikosongkan, wajib dilengkapi di profile'],
            ['Prodi', 'Wajib', 'Isi KODE program studi dari tabel di sebelah kiri (contoh: TRPL)'],
            ['Semester', 'Opsional', 'Contoh: Semester 7 - boleh dikosongkan'],
            ['Email', 'Opsional', 'Boleh dikosongkan - dilengkapi di profile'],
            ['Nomor Telepon', 'Opsional', 'Boleh dikosongkan'],
            ['Alamat', 'Opsional', 'Boleh dikosongkan - dilengkapi di profile'],
            ['(Catatan)', '-', 'Tahun akademik tidak ada di template - diisi otomatis dari periode Magang aktif sesuai prodi'],
        ];
    }
}

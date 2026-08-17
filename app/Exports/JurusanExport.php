<?php

namespace App\Exports;

use App\Models\Jurusan;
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

class JurusanExport implements FromCollection, WithHeadings, WithTitle, WithColumnWidths, WithStyles
{
    public function __construct(private bool $withPetunjukDosen = false)
    {
    }

    public function collection()
    {
        $jurusans = Jurusan::query()
            ->select('kode', 'nama')
            ->orderBy('kode')
            ->get()
            ->values();

        if (! $this->withPetunjukDosen) {
            return $jurusans;
        }

        $petunjuk = $this->petunjukRowsDosen();
        $max = max($jurusans->count(), count($petunjuk));
        $rows = new Collection();

        for ($i = 0; $i < $max; $i++) {
            $rows->push([
                $jurusans[$i]->kode ?? '',
                $jurusans[$i]->nama ?? '',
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
        if (! $this->withPetunjukDosen) {
            return [
                'Kode Jurusan',
                'Nama Jurusan',
            ];
        }

        return [
            'Kode Jurusan',
            'Nama Jurusan',
            '',
            'Kolom',
            'Status',
            'Keterangan',
        ];
    }

    public function columnWidths(): array
    {
        if (! $this->withPetunjukDosen) {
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
        $jurusanCount = Jurusan::query()->count();
        $jurusanLastRow = max(1, $jurusanCount + 1);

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

        $sheet->getStyle("A1:B{$jurusanLastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        if ($this->withPetunjukDosen) {
            $petunjukLastRow = count($this->petunjukRowsDosen()) + 1;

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
        return 'Jurusan';
    }

    private function petunjukRowsDosen(): array
    {
        return [
            ['Jenis Nomor', 'Opsional', 'Isi NIP, NIPPPK, atau NIK (default: NIP)'],
            ['Nomor', 'Wajib', 'Nomor identitas (NIP/NIPPPK/NIK) - format Teks; dipakai sebagai username & password akun default'],
            ['NIDN', 'Opsional', 'Boleh dikosongkan - tidak dipakai untuk login akun'],
            ['Nama', 'Wajib', 'Nama lengkap dosen'],
            ['Jenis Kelamin', 'Wajib', 'Isi L atau P'],
            ['Email', 'Wajib', 'Alamat email dosen'],
            ['Nomor Telepon', 'Opsional', 'Boleh dikosongkan'],
            ['Alamat', 'Opsional', 'Boleh dikosongkan - dilengkapi di profile'],
            ['Bidang Keahlian', 'Opsional', 'Boleh dikosongkan - dilengkapi di profile'],
            ['Jurusan', 'Wajib', 'Isi KODE jurusan dari tabel di sebelah kiri (contoh: J01)'],
        ];
    }
}

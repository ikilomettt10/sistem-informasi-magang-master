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

class PemberkasanRekapSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    public function __construct(protected array $rekap)
    {
    }

    public function collection(): Collection
    {
        return collect([
            ['Total Pengajuan', $this->rekap['total_pengajuan'] ?? 0],
            ['Total Kelompok Aktif', $this->rekap['total_kelompok_aktif'] ?? 0],
            ['Total Mahasiswa', $this->rekap['total_mahasiswa'] ?? 0],
            ['Total Dosen Aktif', $this->rekap['total_dosen_aktif'] ?? 0],
            ['Total Distribusi Dosen', $this->rekap['total_distribusi_dosen'] ?? 0],
            ['Kelompok Belum Ada Dosen', $this->rekap['kelompok_belum_dosen'] ?? 0],
            ['Kelompok Sudah Ada Dosen', $this->rekap['kelompok_sudah_dosen'] ?? 0],
            ['SK Belum Terbit', $this->rekap['sk_belum_terbit'] ?? 0],
            ['SK Sudah Terbit', $this->rekap['sk_sudah_terbit'] ?? 0],
            ['Terakhir Diperbarui', $this->rekap['terakhir_diperbarui'] ?? now()->format('d/m/Y')],
        ]);
    }

    public function headings(): array
    {
        return ['INDIKATOR', 'NILAI'];
    }

    public function title(): string
    {
        return 'Rekapitulasi Magang';
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->getStyle('B:B')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '1F4E3D'],
                ],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 32,
            'B' => 18,
        ];
    }
}

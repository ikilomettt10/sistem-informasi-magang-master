<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PembimbinganExport implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    protected array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection(): Collection
    {
        $mahasiswas = Mahasiswa::with([
            'programStudi',
            'kelompokMagang.perusahaan',
            'kelompokMagang.dosen',
        ])
            ->withCount('pembimbingans')
            ->withCount(['pembimbingans as pembimbingans_disetujui_count' => function ($q) {
                $q->whereRaw('LOWER(status_validasi) = ?', ['disetujui']);
            }])
            ->whereHas('kelompokMagang', fn ($q) => $q->where('status', 'berjalan'))
            ->when(!empty($this->filters['id_program_studi']), function ($q) {
                $q->where('id_program_studi', $this->filters['id_program_studi']);
            })
            ->when(!empty($this->filters['kelas']), function ($q) {
                $q->where('kelas', $this->filters['kelas']);
            })
            ->when(!empty($this->filters['id_kelompok_magang']), function ($q) {
                $q->where('id_kelompok_magang', $this->filters['id_kelompok_magang']);
            })
            ->when(!empty($this->filters['id_dosen']), function ($q) {
                $q->whereHas('kelompokMagang', fn ($sq) => $sq->where('id_dosen', $this->filters['id_dosen']));
            })
            ->orderBy('id_program_studi')
            ->orderBy('kelas')
            ->orderBy('nama_mhs')
            ->get();

        return $mahasiswas->map(function ($mhs, $index) {
            return [
                'no'                      => $index + 1,
                'nim'                     => $mhs->nim,
                'nama'                    => $mhs->nama_mhs,
                'kelas'                   => $mhs->kelas,
                'prodi'                   => $mhs->programStudi->nama ?? '-',
                'kelompok'                => $mhs->kelompokMagang->nama_kelompok ?? '-',
                'dosen'                   => $mhs->kelompokMagang->dosen->nama_dosen ?? '-',
                'perusahaan'              => $mhs->kelompokMagang->perusahaan->nama_perusahaan ?? '-',
                'total_pembimbingan'      => $mhs->pembimbingans_count,
                'total_disetujui'         => $mhs->pembimbingans_disetujui_count,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No',
            'NIM',
            'Nama Mahasiswa',
            'Kelas',
            'Program Studi',
            'Kelompok Magang',
            'Dosen Pembimbing',
            'Perusahaan',
            'Total Pembimbingan',
            'Total Disetujui',
        ];
    }

    public function title(): string
    {
        return 'Data Pembimbingan Mahasiswa';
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
            'B' => 15,
            'C' => 25,
            'D' => 8,
            'E' => 25,
            'F' => 20,
            'G' => 25,
            'H' => 30,
            'I' => 18,
            'J' => 15,
        ];
    }
}

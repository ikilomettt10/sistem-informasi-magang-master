<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use App\Services\PenilaianService;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PenilaianExport implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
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
            'magang.rekapitulasiPenilaian',
        ])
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
            $rekap = $mhs->magang?->rekapitulasiPenilaian;
            $totalNilai = $rekap?->total_keseluruhan_nilai ?? 0;

            if ($rekap?->isFullyApproved()) {
                $statusPersetujuan = 'Lengkap';
            } elseif (!$rekap?->approved_by_dospem) {
                $statusPersetujuan = 'Menunggu Nilai';
            } elseif ($rekap) {
                $statusPersetujuan = 'Perlu Approval';
            } else {
                $statusPersetujuan = '-';
            }

            return [
                'no'                  => $index + 1,
                'nim'                 => $mhs->nim,
                'nama'                => $mhs->nama_mhs,
                'kelas'               => $mhs->kelas,
                'prodi'               => $mhs->programStudi->nama ?? '-',
                'kelompok'            => $mhs->kelompokMagang->nama_kelompok ?? '-',
                'dosen'               => $mhs->kelompokMagang->dosen->nama_dosen ?? '-',
                'perusahaan'          => $mhs->kelompokMagang->perusahaan->nama_perusahaan ?? '-',
                'nilai_industri'      => $rekap?->rata_rata_pemb_lap ?? '-',
                'nilai_bimbingan'     => $rekap?->rata_rata_dospem ?? '-',
                'nilai_ujian'         => $rekap?->rata_rata_ujian ?? '-',
                'total_nilai'         => $totalNilai > 0 ? $totalNilai : '-',
                'huruf_mutu'          => $totalNilai > 0 ? PenilaianService::getHurufMutu($totalNilai) : '-',
                'status_persetujuan'  => $statusPersetujuan,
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
            'Nilai Industri',
            'Nilai Bimbingan',
            'Nilai Ujian',
            'Total Nilai',
            'Huruf Mutu',
            'Status Persetujuan',
        ];
    }

    public function title(): string
    {
        return 'Data Penilaian Mahasiswa';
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
            'I' => 15,
            'J' => 15,
            'K' => 12,
            'L' => 12,
            'M' => 12,
            'N' => 20,
        ];
    }
}

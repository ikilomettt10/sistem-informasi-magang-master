<?php

namespace App\Exports;

use App\Models\UjianMagang;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Export Excel daftar ujian — UI label “Jadwal Ujian”, data dari {@see UjianMagang}.
 *
 * @see docs/NAMING.md
 */
class JadwalUjianExport implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    protected array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection(): Collection
    {
        $ujianMagangs = UjianMagang::with([
            'magang.mahasiswa.programStudi',
            'magang.mahasiswa.kelompokMagang.dosen',
            'magang.mahasiswa.kelompokMagang.perusahaan',
        ])
            ->when(!empty($this->filters['id_program_studi']), function ($q) {
                $q->whereHas('magang.mahasiswa', fn ($sq) => $sq->where('id_program_studi', $this->filters['id_program_studi']));
            })
            ->when(!empty($this->filters['id_dosen']), function ($q) {
                $q->whereHas('magang.mahasiswa.kelompokMagang', fn ($sq) => $sq->where('id_dosen', $this->filters['id_dosen']));
            })
            ->when(!empty($this->filters['status']), function ($q) {
                $q->where('status', $this->filters['status']);
            })
            ->orderBy('created_at', 'desc')
            ->get()
            ->unique(fn ($item) => $item->magang?->id_mahasiswa)
            ->values();

        return $ujianMagangs->map(function ($ujian, $index) {
            $mahasiswa = $ujian->magang?->mahasiswa;

            $statusLabel = match ($ujian->status) {
                'diajukan'    => 'Diajukan',
                'dijadwalkan' => 'Dijadwalkan',
                'revisi'      => 'Revisi',
                'selesai'     => 'Selesai',
                'dibatalkan'  => 'Dibatalkan',
                default       => $ujian->status,
            };

            return [
                'no'               => $index + 1,
                'nim'              => $mahasiswa?->nim ?? '-',
                'nama'             => $mahasiswa?->nama_mhs ?? '-',
                'kelas'            => $mahasiswa?->kelas ?? '-',
                'prodi'            => $mahasiswa?->programStudi->nama ?? '-',
                'dosen'            => $mahasiswa?->kelompokMagang?->dosen?->nama_dosen ?? '-',
                'judul_laporan'    => $ujian->magang?->judul_laporan_magang ?? '-',
                'tanggal_pengajuan' => $ujian->tanggal_pengajuan
                    ? \Carbon\Carbon::parse($ujian->tanggal_pengajuan)->format('d/m/Y')
                    : '-',
                'tanggal_ujian'    => $ujian->tanggal_ujian
                    ? \Carbon\Carbon::parse($ujian->tanggal_ujian)->format('d/m/Y')
                    : '-',
                'tempat_ujian'     => $ujian->tempat_ujian ?? '-',
                'status'           => $statusLabel,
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
            'Dosen Pembimbing',
            'Judul Laporan',
            'Tanggal Pengajuan',
            'Tanggal Ujian',
            'Tempat Ujian',
            'Status',
        ];
    }

    public function title(): string
    {
        return 'Data Jadwal Ujian';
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
            'F' => 25,
            'G' => 40,
            'H' => 18,
            'I' => 15,
            'J' => 25,
            'K' => 15,
        ];
    }

    // NOTE: columnWidths keys A–K correspond to the 11 data columns returned by collection().
}

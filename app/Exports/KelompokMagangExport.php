<?php

namespace App\Exports;

use App\Models\KelompokMagang;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class KelompokMagangExport implements FromCollection, WithHeadings, WithTitle
{
    public function collection()
    {
        return KelompokMagang::with('periodeMagang')
            ->get()
            ->map(fn ($item) => [
                'nama_kelompok' => $item->nama_kelompok,
                'periode_magang' => $item->periodeMagang->nama ?? '-',
            ]);
    }

    public function headings(): array
    {
        return [
            'Nama Kelompok Magang',
            'Periode Magang',
        ];
    }

    public function title(): string
    {
        return 'Kelompok Magang';
    }
}

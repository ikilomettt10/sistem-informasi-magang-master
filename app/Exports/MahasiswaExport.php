<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class MahasiswaExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new HeadingMahasiswa(),
            new ProgramStudiExport(true),
        ];
    }
}

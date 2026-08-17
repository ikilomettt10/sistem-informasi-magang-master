<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class DosenExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new HeadingDosen(),
            new JurusanExport(withPetunjukDosen: true),
        ];
    }
}

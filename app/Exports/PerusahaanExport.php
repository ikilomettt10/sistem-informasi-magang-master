<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class PerusahaanExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new HeadingPerusahaan(),
            new PetunjukPerusahaan(),
        ];
    }
}

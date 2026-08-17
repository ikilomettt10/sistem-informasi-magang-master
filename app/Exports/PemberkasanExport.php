<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class PemberkasanExport implements WithMultipleSheets
{
    public function __construct(
        protected Collection $mahasiswaRows,
        protected Collection $dosenRows,
        protected array $rekap
    ) {
    }

    public function sheets(): array
    {
        return [
            new PemberkasanMahasiswaSheet($this->mahasiswaRows),
            new PemberkasanDosenSheet($this->dosenRows),
            new PemberkasanRekapSheet($this->rekap),
        ];
    }
}

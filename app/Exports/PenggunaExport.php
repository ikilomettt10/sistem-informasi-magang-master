<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class PenggunaExport implements WithMultipleSheets
{
    /**
     * @param  array<int, array{title: string, users: Collection}>  $sheets
     */
    public function __construct(protected array $sheets)
    {
    }

    public function sheets(): array
    {
        return collect($this->sheets)
            ->map(fn (array $sheet) => new PenggunaRoleSheet($sheet['title'], $sheet['users']))
            ->all();
    }
}

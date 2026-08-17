<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PenggunaRoleSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    public function __construct(
        protected string $sheetTitle,
        protected Collection $users
    ) {
    }

    public function collection(): Collection
    {
        return $this->users->values()->map(function ($user) {
            $roleLabels = collect($user->getRoleNames())
                ->map(fn ($role) => formatRoleName($role))
                ->filter()
                ->implode(', ');

            return [
                $user->name ?? '-',
                $user->email ?? '-',
                $roleLabels !== '' ? $roleLabels : '-',
                $user->username ?? '-',
                '********',
            ];
        });
    }

    public function headings(): array
    {
        return ['Nama', 'Email', 'Role', 'Username', 'Password'];
    }

    public function title(): string
    {
        return $this->sheetTitle;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '1F4E3D'],
                ],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 28,
            'B' => 32,
            'C' => 40,
            'D' => 22,
            'E' => 14,
        ];
    }
}

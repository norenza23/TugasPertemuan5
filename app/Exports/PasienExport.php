<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;

class PasienExport extends DefaultValueBinder implements FromCollection, WithHeadings, WithMapping, WithCustomValueBinder
{
    public function bindValue(Cell $cell, mixed $value): bool
    {
        if (in_array($cell->getColumn(), ['C', 'D']) && $value !== null && $value !== '-') {
            $cell->setValueExplicit((string) $value, DataType::TYPE_STRING);

            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function collection(): Collection
    {
        // Sesuaikan dengan model dan query pasien di proyekmu
        return User::where('role', 'pasien')->get();
    }

    public function headings(): array
    {
        return [
            'Nama Pasien',
            'Email',
            'No. KTP',
            'No. HP',
            'Alamat',
        ];
    }

    public function map($pasien): array
    {
        return [
            $pasien->nama ?? $pasien->name,
            $pasien->email,
            $pasien->no_ktp ? (string) $pasien->no_ktp : '-',
            $pasien->no_hp ? (string) $pasien->no_hp : '-',
            $pasien->alamat ?? '-',
        ];
    }
}
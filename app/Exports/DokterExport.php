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

class DokterExport extends DefaultValueBinder implements FromCollection, WithHeadings, WithMapping, WithCustomValueBinder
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
        return User::with('poli')
            ->where('role', 'dokter')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Nama Dokter',
            'Email',
            'No. KTP',
            'No. HP',
            'Alamat',
            'Poli',
        ];
    }

    public function map($dokter): array
    {
        return [
            $dokter->nama ?? $dokter->name,
            $dokter->email,
            $dokter->no_ktp ? (string) $dokter->no_ktp : '-',
            $dokter->no_hp ? (string) $dokter->no_hp : '-',
            $dokter->alamat ?? '-',
            $dokter->poli->nama_poli ?? 'Belum Dipilih',
        ];
    }
}
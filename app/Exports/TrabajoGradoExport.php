<?php

namespace App\Exports;

use App\Models\TrabajoGrado;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TrabajoGradoExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return TrabajoGrado::select(
            'titulo',
            'autor',
            'tutor',
            'modalidad',
            'anio',
            'estado'
        )->get();
    }

    public function headings(): array
    {
        return [
            'Título',
            'Autor',
            'Tutor',
            'Modalidad',
            'Año',
            'Estado',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['rgb' => 'F59E0B'],
                ],
            ],
        ];
    }
}
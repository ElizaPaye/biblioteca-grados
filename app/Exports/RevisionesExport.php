<?php

namespace App\Exports;

use App\Models\Revision;
use App\Models\TrabajoGrado;
use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RevisionesExport implements FromCollection, WithHeadings, WithStyles
{
    protected $estudiante_id;

    public function __construct($estudiante_id = null)
    {
        $this->estudiante_id = $estudiante_id;
    }

    public function collection()
    {
        if ($this->estudiante_id) {
            $estudiante = User::find($this->estudiante_id);
            $trabajo = TrabajoGrado::where('autor', $estudiante->name)->first();
            $revisiones = $trabajo
                ? Revision::where('trabajo_grado_id', $trabajo->id)->with('tutor')->get()
                : collect();
        } else {
            $revisiones = Revision::with(['trabajoGrado', 'tutor'])->get();
        }

        return $revisiones->map(fn($r) => [
            'trabajo' => $r->trabajoGrado->titulo ?? 'N/A',
            'fecha' => $r->fecha_revision,
            'tutor' => $r->tutor->name ?? 'N/A',
            'resultado' => $r->resultado,
            'observacion' => $r->observacion ?? 'Sin observaciones',
        ]);
    }

    public function headings(): array
    {
        return [
            'Trabajo de Grado',
            'Fecha Revisión',
            'Tutor',
            'Resultado',
            'Observaciones',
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
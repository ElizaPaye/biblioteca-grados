<?php

namespace App\Http\Controllers;

use App\Models\TrabajoGrado;
use App\Models\User;
use App\Models\Revision;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TrabajoGradoExport;
use App\Exports\RevisionesExport;

class ReporteController extends Controller
{
    public function exportarPDF()
    {
        $trabajos = TrabajoGrado::all();
        $pdf = Pdf::loadView('reportes.trabajos_pdf', compact('trabajos'));
        return $pdf->download('reporte_trabajos_grado.pdf');
    }

    public function exportarExcel()
    {
        return Excel::download(new TrabajoGradoExport, 'reporte_trabajos_grado.xlsx');
    }

    public function exportarRevisionesPDF($estudiante_id = null)
    {
        if ($estudiante_id) {
            $estudiante = User::findOrFail($estudiante_id);
            $trabajo = TrabajoGrado::where('autor', $estudiante->name)->first();
            $revisiones = $trabajo
                ? Revision::where('trabajo_grado_id', $trabajo->id)->with('tutor')->get()
                : collect();
        } else {
            $estudiante = (object)['name' => 'Todos'];
            $trabajo = null;
            $revisiones = Revision::with(['trabajoGrado', 'tutor'])->get();
        }

        $pdf = Pdf::loadView('reportes.revisiones_pdf', compact(
            'estudiante', 'trabajo', 'revisiones'
        ));
        return $pdf->download('reporte_revisiones.pdf');
    }

    public function exportarRevisionesExcel($estudiante_id = null)
    {
        return Excel::download(
            new RevisionesExport($estudiante_id),
            'reporte_revisiones.xlsx'
        );
    }
}
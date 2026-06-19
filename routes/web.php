<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReporteController;
use App\Models\TrabajoGrado;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/reportes/pdf', [ReporteController::class, 'exportarPDF'])
    ->name('reportes.pdf');

Route::get('/reportes/excel', [ReporteController::class, 'exportarExcel'])
    ->name('reportes.excel');

Route::get('/reportes/revisiones/pdf/{estudiante_id}', [ReporteController::class, 'exportarRevisionesPDF'])
    ->name('reportes.revisiones.pdf');

Route::get('/reportes/revisiones/excel/{estudiante_id}', [ReporteController::class, 'exportarRevisionesExcel'])
    ->name('reportes.revisiones.excel');

Route::get('/ver-pdf/{id}', function ($id) {

    $trabajo = TrabajoGrado::findOrFail($id);

    return response()->file(
        storage_path('app/private/' . $trabajo->archivo_pdf)
    );

})->name('ver-pdf');

Route::get('/reportes/revisiones/pdf', [ReporteController::class, 'exportarRevisionesPDF'])
    ->name('revisiones.pdf');

Route::get('/reportes/revisiones/excel', [ReporteController::class, 'exportarRevisionesExcel'])
    ->name('revisiones.excel'); 
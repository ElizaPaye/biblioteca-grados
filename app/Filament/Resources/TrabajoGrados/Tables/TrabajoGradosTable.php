<?php

namespace App\Filament\Resources\TrabajoGrados\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TrabajoGradosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('titulo')
                    ->label('Título')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                TextColumn::make('autor')
                    ->label('Autor')
                    ->searchable(),

                TextColumn::make('tutor')
                    ->label('Tutor')
                    ->searchable(),

                TextColumn::make('modalidad')
                    ->label('Modalidad')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Tesis de Grado' => 'info',
                        'Proyecto de Grado' => 'success',
                        'Trabajo Dirigido' => 'warning',
                        'Examen de Grado' => 'primary',
                        'Excelencia Académica' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('anio')
                    ->label('Año')
                    ->sortable(),

                TextColumn::make('estado')
                    ->label('Estado')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Enviado' => 'info',
                        'En Revisión' => 'warning',
                        'Observado' => 'danger',
                        'Aprobado por Tutor' => 'success',
                        'Aprobado por Biblioteca' => 'success',
                        'Archivado' => 'gray',
                        default => 'gray',
                    }),

                TextColumn::make('codigo_fuente')
                    ->label('Código')
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('estado')
                    ->label('Estado')
                    ->options([
                        'Enviado' => 'Enviado',
                        'En Revisión' => 'En Revisión',
                        'Observado' => 'Observado',
                        'Aprobado por Tutor' => 'Aprobado por Tutor',
                        'Aprobado por Biblioteca' => 'Aprobado por Biblioteca',
                        'Archivado' => 'Archivado',
                    ]),

                SelectFilter::make('modalidad')
                    ->label('Modalidad')
                    ->options([
                        'Tesis de Grado' => 'Tesis de Grado',
                        'Proyecto de Grado' => 'Proyecto de Grado',
                        'Trabajo Dirigido' => 'Trabajo Dirigido',
                        'Examen de Grado' => 'Examen de Grado',
                        'Excelencia Académica' => 'Excelencia Académica',
                    ]),

                SelectFilter::make('anio')
                    ->label('Año')
                    ->options(
                        \App\Models\TrabajoGrado::query()
                            ->distinct()
                            ->orderBy('anio', 'desc')
                            ->pluck('anio', 'anio')
                            ->toArray()
                    ),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),

                
                // Descargar ZIP
                Action::make('descargar_zip')
                    ->label('ZIP')
                    ->icon('heroicon-o-archive-box-arrow-down')
                    ->color('warning')
                    ->url(fn ($record) => $record->archivo_codigo
                        ? asset('storage/' . $record->archivo_codigo)
                        : null)
                    ->openUrlInNewTab()
                    ->visible(fn ($record) => $record->archivo_codigo &&
                        auth()->user()->hasRole(['Administrador', 'Tutor'])),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->headerActions([
                Action::make('exportar_pdf')
                    ->label('Exportar PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->url(route('reportes.pdf'))
                    ->openUrlInNewTab()
                    ->visible(fn () => auth()->user()->hasRole(['Administrador', 'Bibliotecario'])),

                Action::make('exportar_excel')
                    ->label('Exportar Excel')
                    ->icon('heroicon-o-table-cells')
                    ->color('success')
                    ->url(route('reportes.excel'))
                    ->openUrlInNewTab()
                    ->visible(fn () => auth()->user()->hasRole(['Administrador', 'Bibliotecario'])),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
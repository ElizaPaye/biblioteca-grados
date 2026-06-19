<?php

namespace App\Filament\Resources\TrabajoGrados\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Actions\Action;
use Filament\Schemas\Schema;

class TrabajoGradoInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('titulo')
                    ->label('Título'),

                TextEntry::make('autor')
                    ->label('Autor'),

                TextEntry::make('tutor')
                    ->label('Tutor'),

                TextEntry::make('modalidad')
                    ->label('Modalidad')
                    ->badge(),

                TextEntry::make('anio')
                    ->label('Año'),

                TextEntry::make('codigo_fuente')
                    ->label('Código de Registro')
                    ->placeholder('Pendiente de generación'),

                TextEntry::make('estado')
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

                TextEntry::make('resumen')
                    ->label('Resumen')
                    ->columnSpanFull(),

                TextEntry::make('palabras_clave')
                    ->label('Palabras Clave')
                    ->columnSpanFull(),

                // PDF - Ver y Descargar
                TextEntry::make('archivo_pdf')
                    ->label('Archivo PDF')
                    ->placeholder('Sin archivo')
                    ->suffixActions([
                        Action::make('ver_pdf')
                            ->label('Ver PDF')
                            ->icon('heroicon-o-eye')
                            ->color('info')
                            ->url(fn ($record) => $record->archivo_pdf
                                ? asset('storage/' . $record->archivo_pdf)
                                : null)
                            ->openUrlInNewTab()
                            ->visible(fn ($record) => $record->archivo_pdf &&
                                auth()->user()->hasRole(['Administrador', 'Tutor', 'Bibliotecario', 'Estudiante'])),

                        Action::make('descargar_pdf')
                            ->label('Descargar PDF')
                            ->icon('heroicon-o-arrow-down-tray')
                            ->color('danger')
                            ->url(fn ($record) => $record->archivo_pdf
                                ? asset('storage/' . $record->archivo_pdf)
                                : null)
                            ->visible(fn ($record) => $record->archivo_pdf &&
                                auth()->user()->hasRole(['Administrador', 'Tutor', 'Bibliotecario'])),
                    ]),

                // ZIP - Descargar
                TextEntry::make('archivo_codigo')
                    ->label('Código Fuente ZIP')
                    ->placeholder('Sin archivo')
                    ->suffixActions([
                        Action::make('descargar_zip')
                            ->label('Descargar ZIP')
                            ->icon('heroicon-o-archive-box-arrow-down')
                            ->color('warning')
                            ->url(fn ($record) => $record->archivo_codigo
                                ? asset('storage/' . $record->archivo_codigo)
                                : null)
                            ->visible(fn ($record) => $record->archivo_codigo &&
                                auth()->user()->hasRole(['Administrador', 'Tutor'])),
                    ]),

                TextEntry::make('created_at')
                    ->label('Registrado')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
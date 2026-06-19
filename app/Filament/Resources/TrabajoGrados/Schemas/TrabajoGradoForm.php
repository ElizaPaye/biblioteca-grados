<?php

namespace App\Filament\Resources\TrabajoGrados\Schemas;

use App\Models\User;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TrabajoGradoForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = auth()->user();

        return $schema
            ->components([
                TextInput::make('titulo')
                    ->label('Título del Trabajo')
                    ->required()
                    ->maxLength(255),

                // Autor: estudiante ve su nombre, admin escribe
                TextInput::make('autor')
                    ->label('Autor(a)')
                    ->default(fn () => $user->hasRole('Estudiante') ? $user->name : null)
                    ->disabled(fn () => $user->hasRole('Estudiante'))
                    ->dehydrated()
                    ->required(),

                // Tutor: estudiante ve su tutor asignado, admin elige
                TextInput::make('tutor')
                    ->label('Tutor(a)')
                    ->default(fn () => $user->hasRole('Estudiante')
                        ? optional($user->tutor)->name
                        : null)
                    ->disabled(fn () => $user->hasRole('Estudiante'))
                    ->dehydrated()
                    ->required(),

                Select::make('modalidad')
                    ->label('Modalidad de Titulación')
                    ->placeholder('Seleccione una modalidad')
                    ->options([
                        'Tesis de Grado' => 'Tesis de Grado',
                        'Proyecto de Grado' => 'Proyecto de Grado',
                        'Trabajo Dirigido' => 'Trabajo Dirigido',
                        'Examen de Grado' => 'Examen de Grado',
                        'Excelencia Académica' => 'Excelencia Académica',
                    ])
                    ->required(),

                Textarea::make('resumen')
                    ->label('Resumen / Abstract')
                    ->required()
                    ->rows(4)
                    ->columnSpanFull(),

                Textarea::make('palabras_clave')
                    ->label('Palabras Clave')
                    ->required()
                    ->rows(2)
                    ->placeholder('Ej: sistema web, biblioteca, gestión documental')
                    ->columnSpanFull(),

                TextInput::make('anio')
                    ->label('Año')
                    ->required()
                    ->numeric()
                    ->minValue(2000)
                    ->maxValue(2099)
                    ->placeholder('Ej: 2026'),

                TextInput::make('codigo_fuente')
                    ->label('Código de Registro')
                    ->disabled()
                    ->placeholder('Se genera automáticamente')
                    ->default(null),

                FileUpload::make('archivo_pdf')
                    ->label('Archivo PDF del Trabajo')
                    ->disk('public')
                    ->directory('trabajos-pdf')
                    ->acceptedFileTypes(['application/pdf'])
                    ->required(),

                FileUpload::make('archivo_codigo')
                    ->label('Código Fuente ZIP (opcional)')
                    ->disk('public')
                    ->acceptedFileTypes(['application/zip', 'application/x-zip-compressed'])
                    ->directory('trabajos-codigo')
                    ->maxSize(51200)
                    ->nullable()
                    ->columnSpanFull(),

                Select::make('estado')
                    ->label('Estado')
                    ->options([
                        'Enviado' => 'Enviado',
                        'En Revisión' => 'En Revisión',
                        'Observado' => 'Observado',
                        'Aprobado por Tutor' => 'Aprobado por Tutor',
                        'Aprobado por Biblioteca' => 'Aprobado por Biblioteca',
                        'Archivado' => 'Archivado',
                    ])
                    ->default('Enviado')
                    ->visible(fn () =>
                        $user->hasRole(['Administrador', 'Bibliotecario'])
                    ),
            ]);
    }
}
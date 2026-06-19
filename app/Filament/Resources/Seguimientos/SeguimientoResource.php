<?php

namespace App\Filament\Resources\Seguimientos;

use App\Filament\Resources\Seguimientos\Pages\CreateSeguimiento;
use App\Filament\Resources\Seguimientos\Pages\EditSeguimiento;
use App\Filament\Resources\Seguimientos\Pages\ListSeguimientos;
use App\Filament\Resources\Seguimientos\Pages\ViewSeguimiento;
use App\Models\Seguimiento;
use App\Models\TrabajoGrado;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;

class SeguimientoResource extends Resource
{
    protected static ?string $model = Seguimiento::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-arrow-path';
    protected static ?string $navigationLabel = 'Seguimiento';
    protected static ?string $modelLabel = 'Seguimiento';
    protected static ?string $pluralModelLabel = 'Seguimientos';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('trabajo_grado_id')
                ->label('Trabajo de Grado')
                ->options(TrabajoGrado::all()->pluck('titulo', 'id'))
                ->searchable()
                ->required(),

            Select::make('user_id')
                ->label('Usuario Responsable')
                ->options(User::all()->pluck('name', 'id'))
                ->searchable()
                ->required(),

            Select::make('estado_anterior')
                ->label('Estado Anterior')
                ->options([
                    'Enviado' => 'Enviado',
                    'En Revisión' => 'En Revisión',
                    'Observado' => 'Observado',
                    'Aprobado por Tutor' => 'Aprobado por Tutor',
                    'Aprobado por Biblioteca' => 'Aprobado por Biblioteca',
                    'Archivado' => 'Archivado',
                ])
                ->nullable(),

            Select::make('estado_nuevo')
                ->label('Estado Nuevo')
                ->options([
                    'Enviado' => 'Enviado',
                    'En Revisión' => 'En Revisión',
                    'Observado' => 'Observado',
                    'Aprobado por Tutor' => 'Aprobado por Tutor',
                    'Aprobado por Biblioteca' => 'Aprobado por Biblioteca',
                    'Archivado' => 'Archivado',
                ])
                ->required(),

            Textarea::make('observacion')
                ->label('Observación')
                ->rows(3)
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('trabajoGrado.titulo')
                ->label('Trabajo de Grado')
                ->searchable()
                ->limit(40),

            TextColumn::make('estado_anterior')
                ->label('Estado Anterior')
                ->badge()
                ->color('gray'),

            TextColumn::make('estado_nuevo')
                ->label('Estado Nuevo')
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

            TextColumn::make('usuario.name')
                ->label('Responsable')
                ->searchable(),

            TextColumn::make('fecha_cambio')
                ->label('Fecha')
                ->dateTime()
                ->sortable(),
        ])
        ->filters([
            SelectFilter::make('estado_nuevo')
                ->label('Filtrar por Estado')
                ->options([
                    'Enviado' => 'Enviado',
                    'En Revisión' => 'En Revisión',
                    'Observado' => 'Observado',
                    'Aprobado por Tutor' => 'Aprobado por Tutor',
                    'Aprobado por Biblioteca' => 'Aprobado por Biblioteca',
                    'Archivado' => 'Archivado',
                ]),
        ])
        ->defaultSort('fecha_cambio', 'desc');
    }

    public static function canAccess(): bool
    {
        $user = auth()->user();
        return $user->hasRole(['Administrador', 'Bibliotecario']);
    }

    public static function canCreate(): bool
    {
        return auth()->user()->hasRole(['Administrador', 'Bibliotecario']);
    }

    public static function canEdit($record): bool
    {
        return auth()->user()->hasRole(['Administrador', 'Bibliotecario']);
    }

    public static function canDelete($record): bool
    {
        return auth()->user()->hasRole('Administrador');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSeguimientos::route('/'),
            'create' => CreateSeguimiento::route('/create'),
            'view' => ViewSeguimiento::route('/{record}'),
            'edit' => EditSeguimiento::route('/{record}/edit'),
        ];
    }
}
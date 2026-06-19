<?php

namespace App\Filament\Resources\ValidacionBibliotecas;

use App\Filament\Resources\ValidacionBibliotecas\Pages\CreateValidacionBiblioteca;
use App\Filament\Resources\ValidacionBibliotecas\Pages\EditValidacionBiblioteca;
use App\Filament\Resources\ValidacionBibliotecas\Pages\ListValidacionBibliotecas;
use App\Filament\Resources\ValidacionBibliotecas\Pages\ViewValidacionBiblioteca;
use App\Models\ValidacionBiblioteca;
use App\Models\TrabajoGrado;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ValidacionBibliotecaResource extends Resource
{
    protected static ?string $model = ValidacionBiblioteca::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-building-library';
    protected static ?string $navigationLabel = 'Validación Biblioteca';
    protected static ?string $modelLabel = 'Validación';
    protected static ?string $pluralModelLabel = 'Validaciones Biblioteca';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('trabajo_grado_id')
                ->label('Trabajo de Grado')
                ->options(TrabajoGrado::all()->pluck('titulo', 'id'))
                ->searchable()
                ->required(),

            Select::make('user_id')
                ->label('Bibliotecario')
                ->options(User::all()->pluck('name', 'id'))
                ->searchable()
                ->required(),

            DatePicker::make('fecha_validacion')
                ->label('Fecha de Validación')
                ->required(),

            Select::make('estado_validacion')
                ->label('Estado')
                ->options([
                    'Pendiente' => 'Pendiente',
                    'Aprobado' => 'Aprobado',
                    'Rechazado' => 'Rechazado',
                ])
                ->required(),

            TextInput::make('codigo_registro')
                ->label('Código de Registro')
                ->disabled()
                ->placeholder('Se genera automáticamente'),

            Textarea::make('observacion')
                ->label('Observaciones')
                ->rows(4)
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

            TextColumn::make('bibliotecario.name')
                ->label('Bibliotecario')
                ->searchable(),

            TextColumn::make('fecha_validacion')
                ->label('Fecha')
                ->date(),

            TextColumn::make('estado_validacion')
                ->label('Estado')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'Aprobado' => 'success',
                    'Rechazado' => 'danger',
                    'Pendiente' => 'warning',
                    default => 'gray',
                }),

            TextColumn::make('codigo_registro')
                ->label('Código')
                ->searchable(),
        ]);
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
            'index' => ListValidacionBibliotecas::route('/'),
            'create' => CreateValidacionBiblioteca::route('/create'),
            'view' => ViewValidacionBiblioteca::route('/{record}'),
            'edit' => EditValidacionBiblioteca::route('/{record}/edit'),
        ];
    }
}
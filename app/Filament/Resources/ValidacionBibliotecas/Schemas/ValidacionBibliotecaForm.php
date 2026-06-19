<?php

namespace App\Filament\Resources\ValidacionBibliotecas\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ValidacionBibliotecaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('trabajo_grado_id')
                    ->required()
                    ->numeric(),
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                DatePicker::make('fecha_validacion')
                    ->required(),
                Select::make('estado_validacion')
                    ->options(['Pendiente' => 'Pendiente', 'Aprobado' => 'Aprobado', 'Rechazado' => 'Rechazado'])
                    ->default('Pendiente')
                    ->required(),
                Textarea::make('observacion')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('codigo_registro')
                    ->default(null),
            ]);
    }
}

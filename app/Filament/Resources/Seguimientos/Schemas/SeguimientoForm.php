<?php

namespace App\Filament\Resources\Seguimientos\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SeguimientoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('trabajo_grado_id')
                    ->required()
                    ->numeric(),
                TextInput::make('estado_anterior')
                    ->default(null),
                TextInput::make('estado_nuevo')
                    ->required(),
                TextInput::make('user_id')
                    ->required()
                    ->numeric(),
                Textarea::make('observacion')
                    ->default(null)
                    ->columnSpanFull(),
                DateTimePicker::make('fecha_cambio')
                    ->required(),
            ]);
    }
}

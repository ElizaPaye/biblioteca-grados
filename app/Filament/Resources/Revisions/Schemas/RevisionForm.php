<?php

namespace App\Filament\Resources\Revisions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class RevisionForm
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
                DatePicker::make('fecha_revision')
                    ->required(),
                Textarea::make('observacion')
                    ->default(null)
                    ->columnSpanFull(),
                Select::make('resultado')
                    ->options(['Aprobado' => 'Aprobado', 'Rechazado' => 'Rechazado', 'En Revisión' => 'En revisión'])
                    ->default('En Revisión')
                    ->required(),
            ]);
    }
}

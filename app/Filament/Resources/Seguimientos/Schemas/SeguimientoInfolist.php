<?php

namespace App\Filament\Resources\Seguimientos\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class SeguimientoInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('trabajo_grado_id')
                    ->numeric(),
                TextEntry::make('estado_anterior')
                    ->placeholder('-'),
                TextEntry::make('estado_nuevo'),
                TextEntry::make('user_id')
                    ->numeric(),
                TextEntry::make('observacion')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('fecha_cambio')
                    ->dateTime(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}

<?php

namespace App\Filament\Resources\TrabajoGrados\Pages;

use App\Filament\Resources\TrabajoGrados\TrabajoGradoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTrabajoGrados extends ListRecords
{
    protected static string $resource = TrabajoGradoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
            ->label('Nuevo Trabajo de Grado'),
        ];
    }
}

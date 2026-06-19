<?php

namespace App\Filament\Resources\Seguimientos\Pages;

use App\Filament\Resources\Seguimientos\SeguimientoResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSeguimiento extends ViewRecord
{
    protected static string $resource = SeguimientoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\TrabajoGrados\Pages;

use App\Filament\Resources\TrabajoGrados\TrabajoGradoResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTrabajoGrado extends ViewRecord
{
    protected static string $resource = TrabajoGradoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()
        ];
    }
}

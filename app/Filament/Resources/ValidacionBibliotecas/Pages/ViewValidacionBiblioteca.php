<?php

namespace App\Filament\Resources\ValidacionBibliotecas\Pages;

use App\Filament\Resources\ValidacionBibliotecas\ValidacionBibliotecaResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewValidacionBiblioteca extends ViewRecord
{
    protected static string $resource = ValidacionBibliotecaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}

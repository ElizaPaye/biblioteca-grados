<?php

namespace App\Filament\Resources\ValidacionBibliotecas\Pages;

use App\Filament\Resources\ValidacionBibliotecas\ValidacionBibliotecaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListValidacionBibliotecas extends ListRecords
{
    protected static string $resource = ValidacionBibliotecaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

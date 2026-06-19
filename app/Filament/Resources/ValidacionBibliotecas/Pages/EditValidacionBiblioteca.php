<?php

namespace App\Filament\Resources\ValidacionBibliotecas\Pages;

use App\Filament\Resources\ValidacionBibliotecas\ValidacionBibliotecaResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditValidacionBiblioteca extends EditRecord
{
    protected static string $resource = ValidacionBibliotecaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}

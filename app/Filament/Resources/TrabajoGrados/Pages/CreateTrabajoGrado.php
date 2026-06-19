<?php

namespace App\Filament\Resources\TrabajoGrados\Pages;

use App\Filament\Resources\TrabajoGrados\TrabajoGradoResource;
use App\Models\TrabajoGrado;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateTrabajoGrado extends CreateRecord
{
    protected static string $resource = TrabajoGradoResource::class;

    public function getTitle(): string
    {
        return 'Crear Trabajo de Grado';
    }

    public function canCreateAnother(): bool
    {
        return auth()->user()->hasRole(['Administrador', 'Bibliotecario']);
    }

    public function mount(): void
    {
        $user = auth()->user();

        // Si es estudiante y ya tiene trabajo, redirige con mensaje
        if ($user->hasRole('Estudiante')) {
            $existe = TrabajoGrado::where('autor', $user->name)->exists();
            if ($existe) {
                Notification::make()
                    ->title('Ya tienes un trabajo registrado')
                    ->body('No puedes registrar más de un trabajo de grado.')
                    ->warning()
                    ->send();

                $this->redirect(
                    TrabajoGradoResource::getUrl('index')
                );
                return;
            }
        }

        parent::mount();
    }
}
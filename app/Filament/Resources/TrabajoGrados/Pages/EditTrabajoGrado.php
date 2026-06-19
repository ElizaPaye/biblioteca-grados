<?php

namespace App\Filament\Resources\TrabajoGrados\Pages;

use App\Filament\Resources\TrabajoGrados\TrabajoGradoResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditTrabajoGrado extends EditRecord
{
    protected static string $resource = TrabajoGradoResource::class;

    public function mount(int|string $record): void
    {
        parent::mount($record);

        $user = auth()->user();

        if ($user->hasRole('Estudiante')) {
            $estados_bloqueados = [
                'En Revisión',
                'Aprobado por Tutor',
                'Aprobado por Biblioteca',
                'Archivado'
            ];

            if (in_array($this->record->estado, $estados_bloqueados)) {
                Notification::make()
                    ->title('⚠️ No puedes editar')
                    ->body('Tu trabajo está en estado "' . $this->record->estado . '". No puede ser modificado en este momento.')
                    ->warning()
                    ->persistent()
                    ->send();

                $this->redirect(
                    TrabajoGradoResource::getUrl('view', ['record' => $this->record->id])
                );
            }
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make()
                ->label('Borrar')
                ->visible(fn () => auth()->user()->hasRole('Administrador')),
        ];
    }
}
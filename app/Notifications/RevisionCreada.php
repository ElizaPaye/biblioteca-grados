<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Revision;

class RevisionCreada extends Notification
{
    use Queueable;

    protected $revision;

    public function __construct(Revision $revision)
    {
        $this->revision = $revision;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Tu trabajo fue revisado',
            'body' => 'Resultado: ' . $this->revision->resultado .
                ($this->revision->observacion
                    ? ' | Observación: ' . $this->revision->observacion
                    : ''),
            'color' => match($this->revision->resultado) {
                'Aprobado' => 'success',
                'Rechazado' => 'danger',
                default => 'warning',
            },
            'icon' => 'heroicon-o-bell',
            'iconColor' => match($this->revision->resultado) {
                'Aprobado' => 'success',
                'Rechazado' => 'danger',
                default => 'warning',
            },
            'actions' => [],
            'status' => 'unread',
            'format' => 'filament',
            'persistent' => true,
        ];
    }

    public function toArray(object $notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
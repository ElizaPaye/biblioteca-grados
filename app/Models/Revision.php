<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Notifications\RevisionCreada;

class Revision extends Model
{
    protected $fillable = [
        'trabajo_grado_id',
        'user_id',
        'fecha_revision',
        'observacion',
        'resultado',
    ];

    public function trabajoGrado()
    {
        return $this->belongsTo(TrabajoGrado::class);
    }

    public function tutor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::created(function ($revision) {
            $trabajo = $revision->trabajoGrado;
            if (!$trabajo) return;

            // Cambiar estado del trabajo
            $nuevoEstado = match($revision->resultado) {
                'Aprobado' => 'Aprobado por Tutor',
                'Rechazado' => 'Observado',
                default => 'En Revisión',
            };
            $trabajo->update(['estado' => $nuevoEstado]);

            // Notificar al estudiante
            $estudiante = User::where('name', $trabajo->autor)->first();
            if ($estudiante) {
                $estudiante->notify(new RevisionCreada($revision));
            }
        });

        static::updated(function ($revision) {
            $trabajo = $revision->trabajoGrado;
            if (!$trabajo) return;

            // Cambiar estado del trabajo
            $nuevoEstado = match($revision->resultado) {
                'Aprobado' => 'Aprobado por Tutor',
                'Rechazado' => 'Observado',
                default => 'En Revisión',
            };
            $trabajo->update(['estado' => $nuevoEstado]);

            // Notificar al estudiante
            $estudiante = User::where('name', $trabajo->autor)->first();
            if ($estudiante) {
                $estudiante->notify(new RevisionCreada($revision));
            }
        });
    }
}
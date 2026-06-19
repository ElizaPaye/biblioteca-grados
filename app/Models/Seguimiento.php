<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seguimiento extends Model
{
    protected $fillable = [
        'trabajo_grado_id',
        'estado_anterior',
        'estado_nuevo',
        'user_id',
        'observacion',
        'fecha_cambio',
    ];

    protected $casts = [
        'fecha_cambio' => 'datetime',
    ];

    // Relación con TrabajoGrado
    public function trabajoGrado()
    {
        return $this->belongsTo(TrabajoGrado::class);
    }

    // Relación con Usuario
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
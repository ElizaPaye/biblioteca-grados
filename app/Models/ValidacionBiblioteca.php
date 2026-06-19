<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ValidacionBiblioteca extends Model
{
    protected $fillable = [
        'trabajo_grado_id',
        'user_id',
        'fecha_validacion',
        'estado_validacion',
        'observacion',
        'codigo_registro',
    ];

    // Relación con TrabajoGrado
    public function trabajoGrado()
    {
        return $this->belongsTo(TrabajoGrado::class);
    }

    // Relación con Usuario (Bibliotecario)
    public function bibliotecario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Generar código único automático
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($validacion) {
            if (empty($validacion->codigo_registro)) {
                $validacion->codigo_registro = 'UPEA-' . date('Y') . '-' . str_pad(
                    ValidacionBiblioteca::count() + 1, 4, '0', STR_PAD_LEFT
                );
            }
        });
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrabajoGrado extends Model
{
    protected $fillable = [
        'titulo',
        'autor',
        'tutor',
        'modalidad',
        'resumen',
        'palabras_clave',
        'anio',
        'archivo_pdf',
        'archivo_codigo',
        'codigo_fuente',
        'estado',
    ];

    // Generar código automático
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($trabajo) {
            if (empty($trabajo->codigo_fuente)) {
                $ultimo = TrabajoGrado::max('id') ?? 0;
                $trabajo->codigo_fuente = 'UPEA-' . date('Y') . '-' . 
                    str_pad($ultimo + 1, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    // Relación con revisiones
    public function revisiones()
    {
        return $this->hasMany(Revision::class);
    }

    // Relación con seguimientos
    public function seguimientos()
    {
        return $this->hasMany(Seguimiento::class);
    }

    // Relación con validaciones
    public function validaciones()
    {
        return $this->hasMany(ValidacionBiblioteca::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'tutor_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relación: Estudiante tiene un Tutor
    public function tutor()
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }

    // Relación: Tutor tiene muchos Estudiantes
    public function estudiantes()
    {
        return $this->hasMany(User::class, 'tutor_id');
    }
}
<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class User extends Authenticatable 
{

    use HasApiTokens, HasFactory, Notifiable;

    public function subjects(): BelongsToMany
    {
    return $this->belongsToMany(Subject::class, 'user_subjects')
                ->withPivot('authorized')
                ->withTimestamps();
    }

     /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'area',
        'semestre_id', 
        'photo',
        
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */

    /**
     * MÉTODOS DE APOYO PARA PROFESORES (Añadidos para optimizar)
     */
    
    // Verifica rápidamente si el usuario es profesor en controladores o vistas
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function isProfessor(): bool
    {
        return $this->role === 'professor';
    }

    // Verifica si el usuario es administrador
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * CONFIGURACIÓN DE SEGURIDAD
     */

    
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
      
    
    // public function canAccessPanel(Panel $panel): bool
    // {
    //     // Solo los admin pueden entrar al panel de gestión
    //     // return $this->role === 'admin';
    //     return true;
    // }
}




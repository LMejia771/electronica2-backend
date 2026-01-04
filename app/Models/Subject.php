<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model 
{
 
   use HasFactory;
    
    // AÑADIMOS 'last_vod_id' porque es OBLIGATORIO (NOT NULL) en la tabla 'subjects'.
    protected $fillable = [
    'name', 
    'area', 
    'semestre',
    'semestre_id',
    'vod_name',
    'stream_id',
    'stream_name',
    'professor_id',
    'last_vod_id', // Ojo: en la tabla es 'last_vod_name', si es un ID deberías cambiar el nombre de la columna. Asumo que es el campo que se usa para el VOD
    'last_vod_name', // <-- ¡AÑADIDO!
    'ultima_grabacion',
    'last_vod_duration',
    'last_vod_date',
    'description',
    'has_vod'
     // <-- ¡AÑADIDO, CRÍTICO!
   ];

    public function users() : BelongsToMany
    {
    return $this->belongsToMany(User::class, 'user_subjects')
                ->withPivot('authorized')
                ->withTimestamps();
    }

    public function professor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'professor_id');
    }

    public function semestre_rel(): BelongsTo
    {
        return $this->belongsTo(Semestre::class, 'semestre_id');
    }


    public function recordings() : HasMany
    { 
        return $this->hasMany(SubjectRecording::class)->orderByDesc('recorded_at');
    }

    public function semestres(): BelongsTo
    {
        // Se asume la tabla pivote 'semestre_subject'
        return $this->belongsTo(Semestre::class, 'semestre_subject');
    }

    // app/Models/Subject.php

    protected static function booted()
    {
        static::saving(function ($subject) {
            // Esta fórmula divide el ID del semestre entre 3 y lo redondea hacia arriba
            // ID 1,2,3 -> Semestre 1
            // ID 4,5,6 -> Semestre 2
            // ID 7,8,9 -> Semestre 3... y así sucesivamente.
            if ($subject->semestre_id) {
                $subject->semestre = ceil($subject->semestre_id / 3);
            }
        });
    }

}
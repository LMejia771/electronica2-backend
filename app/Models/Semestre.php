<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Semestre extends Model
{

   use HasFactory;

    protected $fillable = [
        'name',
        'area',
        //'subjects'
      
        
    ];

    protected $casts = [
         'subjects' => 'array',
    ];

    public function subjects(): HasMany
    {
        // Esto permite que al cargar el semestre en la IP 192.168.0.104,
        // Angular reciba todas las materias vinculadas para elegirlas manualmente.
        return $this->hasMany(Subject::class, 'semestre_id');
    }


    public function getFullNameAttribute()
    {
        return "{$this->name} - {$this->area}";
    }

          

    public static function getAllWithSubjects()
    {
        return self::with('subjects')->get();
    }

}
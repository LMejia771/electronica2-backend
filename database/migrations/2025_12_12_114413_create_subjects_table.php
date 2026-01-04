<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subjects', function (Blueprint $table) {

            $table->foreignId('semestre_id')->nullable()->constrained('semestres')->onDelete('cascade');
            $table->id();
            $table->string('name');      // Ejemplo: 'Cálculo I', 'Antenas', 'Redes'

                // Campos para Ant Media que mencionaste que faltaban
            $table->string('stream_id')->nullable(); 
            $table->string('vod_name')->nullable();
            
            // ESTOS DOS CAMPOS SON LA CLAVE PARA TU FILTRO:
            $table->string('area');      // Almacenará: 'Sistemas', 'Control' o 'Telecomunicaciones'
            $table->integer('semestre'); // Almacenará: 1, 2, 3, 4, 5, 6, 7, 8, 9, 10
            
            $table->string('description')->nullable();
            
            // Opcional: Para saber qué profesor dicta la materia actualmente
            $table->foreignId('professor_id')->nullable()->constrained('users')->onDelete('set null');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};
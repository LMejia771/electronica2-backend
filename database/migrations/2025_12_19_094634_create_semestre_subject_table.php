<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('semestre_subject', function (Blueprint $table) {
            $table->id();
            // Une con la tabla de semestres
            $table->foreignId('semestre_id')->constrained()->onDelete('cascade');
            // Une con la tabla de materias
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('semestre_subject');
    }
};
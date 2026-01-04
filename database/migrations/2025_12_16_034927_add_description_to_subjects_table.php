<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // No hacemos nada porque la columna ya existe en la tabla base
    }

    public function down(): void
    {
        // Tampoco hacemos nada al revertir
    }
};
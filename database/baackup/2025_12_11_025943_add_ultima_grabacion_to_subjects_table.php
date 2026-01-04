<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
          // Este es el equivalente de tu comando SQL:
            // ADD COLUMN ultima_grabacion VARCHAR(255) NULL DEFAULT NULL AFTER stream_name
            $table->string('ultima_grabacion', 255)
                  ->nullable()
                  ->default(null)
                  ->after('stream_name'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            /// Esto es importante para deshacer la migración si es necesario
            $table->dropColumn('ultima_grabacion');
        });
    }
};

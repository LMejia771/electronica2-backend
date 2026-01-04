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
            // Quitamos el ->after() para evitar errores si la columna previa no existe
            $table->string('last_vod_name')->nullable();
            $table->integer('last_vod_duration')->nullable();
            $table->timestamp('last_vod_date')->nullable();
            $table->boolean('has_vod')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->dropColumn(['last_vod_name', 'last_vod_duration', 'last_vod_date', 'has_vod']);
        });
    }
};
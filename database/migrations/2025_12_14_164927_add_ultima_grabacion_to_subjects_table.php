<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            // Si la columna stream_name no existe, la creamos aquí mismo para que no falle más
            if (!Schema::hasColumn('subjects', 'stream_name')) {
                $table->string('stream_name')->nullable();
            }
            $table->string('ultima_grabacion')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->dropColumn(['stream_name', 'ultima_grabacion']);
        });
    }
};
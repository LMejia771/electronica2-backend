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
            // Añadimos las columnas que Filament está intentando usar
            $table->string('stream_name')->nullable()->after('area');
            $table->string('last_vod_name')->nullable()->after('stream_name');
            $table->boolean('has_vod')->default(false)->after('last_vod_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
          $table->dropColumn(['stream_name', 'last_vod_name', 'has_vod']);
        });
    }
};

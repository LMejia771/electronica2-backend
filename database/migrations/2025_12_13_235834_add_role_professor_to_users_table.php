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
    //     Schema::table('users', function (Blueprint $table) {
    //         // Cambiamos la columna role para incluir 'professor'
    //         $table->enum('role', ['admin', 'user', 'professor'])
    //               ->default('user')
    //               ->change();
    //     });

      // Usamos DB::statement para saltarnos el error de Doctrine DBAL
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'user', 'professor') DEFAULT 'user'");




    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::table('users', function (Blueprint $table) {
        //     // Volvemos a la versión anterior (solo admin y user)
        //     $table->enum('role', ['admin', 'user'])
        //           ->default('user')
        //           ->change();
        // });
     
    DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'user') DEFAULT 'user'");


    }
};

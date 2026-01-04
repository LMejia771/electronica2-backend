<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject; // O el nombre de tu modelo: Materia, Subject, etc.

class MateriaController extends Controller
{
    public function getCatalogo(Request $request)
    {
        // 1. Recibimos los filtros que envía Angular (Control, Sistemas, etc.)
        $area = $request->query('area');
        $semestre = $request->query('semestre');

        // ESTO ES PARA DEPURAR: Revisa tu archivo storage/logs/laravel.log
         \Log::info("Buscando Area: '$area' - Semestre: '$semestre'");


        // 2. Consultamos la tabla que YA tenemos creada
        // Importante: 'semester' debe ser el nombre de la columna en tu DB
        $materias = Subject::where('area', 'LIKE', trim( $area))
                            ->where('semestre', $semestre)
                            ->get();

        \Log::info("Materias encontradas: " . $materias->count());

        // 3. Devolvemos la lista para que Angular llene las cajitas verdes
        return response()->json($materias);
    }
}
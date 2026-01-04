<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Subject;
use Illuminate\Support\Facades\Hash;

class RegistroController extends Controller
{
    public function registrarMaterias(Request $request)
    {
        // 1. Validamos que lleguen los datos necesarios
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'subject_ids' => 'required|array', // Lista de IDs que el usuario marcó
        ]);

        $user = User::find($request->user_id);

        // 2. Guardamos la selección manual en la tabla pivote 'user_subjects'
        // 'sync' es mejor que 'attach' porque evita duplicados si el usuario cambia de opinión
        $user->subjects()->syncWithPivotValues($request->subject_ids, ['authorized' => true]);

        return response()->json([
            'message' => 'Registro completado con éxito',
            'materias_inscritas' => $user->subjects()->pluck('name')
        ], 200);
    }

    // RegistroController.php

    


}
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subject; // O el modelo donde tengas tus materias/grabaciones

class GrabacionesController extends Controller
{
    public function index(Request $request)
    {
        // El usuario se obtiene gracias al Token que envía el Interceptor de Angular [cite: 2025-12-17]
        $user = $request->user();

        // Buscamos las materias que coincidan con el área y semestre del usuario [cite: 2025-12-17]
        // Suponiendo que tus materias tienen campos 'area' y 'semestre_id'
        $grabaciones = Subject::where('area', $user->area)
            ->where('semestre_id', $user->semestre_id)
            ->with('recordings') // Si tienes una relación con grabaciones
            ->get();

        return response()->json([
            'success' => true,
            'data' => $grabaciones,
            'user_info' => [
                'area' => $user->area,
                'semestre' => $user->semestre_id
            ]
        ]);
    }
}

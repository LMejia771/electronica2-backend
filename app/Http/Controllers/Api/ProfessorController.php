<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class ProfessorController extends Controller
{
    /**
     * Registro del Profesor vinculando materias de cualquier área.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'subjects' => 'required|array', // Array de IDs de las materias seleccionadas
        ]);

        try {
            return DB::transaction(function () use ($request) {
                $user = User::create([
                    'name'     => $request->name,
                    'email'    => $request->email,
                    'password' => Hash::make($request->password),
                    'role'     => 'professor',
                    'area'     => 'Multidisciplinario', // O el área principal por defecto
                ]);

                // Guardamos la relación en user_subjects (muchos a muchos)
                $user->subjects()->attach($request->subjects);

                return response()->json([
                    'success' => true,
                    'message' => 'Profesor registrado con éxito',
                    'user'    => $user
                ], 201);
            });
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Dashboard del Profesor: Filtra materias y alumnos según el área elegida en el login.
     */
    public function getDashboard(Request $request)
    {
        $user = Auth::user();
        // El área que el profesor eligió al entrar (Control, Sistemas o Telecomunicaciones)
        $areaSeleccionada = $request->query('area'); 

        if (!$user || !$user->isProfessor()) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        // 1. Buscamos las materias que este profesor dicta en el área específica
        // 2. Cargamos los alumnos inscritos en esas materias
        $materiasConAlumnos = $user->subjects()
            ->where('subjects.area', $areaSeleccionada)
            ->with(['users' => function($query) {
                $query->where('role', 'alumno')
                      ->select('users.id', 'users.name', 'users.email', 'users.photo');
            }])
            ->get();

        return response()->json([
            'profesor'      => $user->name,
            'area_actual'   => $areaSeleccionada,
            'mis_materias'  => $materiasConAlumnos
        ], 200);
    }
}
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Semestre;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except([
            'index',
            'store', 
            'registerProfessorWithMaterias',
            'getCatalogoMaterias' 
        ]);

        $this->middleware(function ($request, $next) {
            $user = $request->user();
            if ($user && $user->role !== 'admin') {
                return response()->json(['message' => 'Acceso denegado. Solo administradores'], 403);
            }
            return $next($request);
        })->except([
            'index', 
            'store', 
            'registerProfessorWithMaterias',
            'show',
            'updatePassword'  
        ]);
    }

    public function index()
    {
        $users = User::with('subjects')
            ->select('id', 'name', 'email', 'role', 'area', 'photo', 'semestre_id')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $users->items(),
            'pagination' => [
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'per_page' => $users->perPage(),
                'total' => $users->total(),
                'from' => $users->firstItem(),
                'to' => $users->lastItem(),
            ] 
        ]);
    }

    public function store(Request $request)
    {

            // Ajuste para que acepte tanto 'semestre' (Angular) como 'semestre_id' (Laravel)
        if ($request->has('semestre') && !$request->has('semestre_id')) {
            $request->merge(['semestre_id' => $request->semestre]);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            // 'password' => 'required|string|min:8|confirmed',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,user,professor',
            'area' => 'required|in:Control,Sistemas,Telecomunicaciones',
            'semestre_id' => 'nullable|integer', // Para que acepte el ID del semestre
            'materias' => 'nullable|array',      // Para que acepte el array de materias
            'materias.*' => 'integer|exists:subjects,id',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // VERIFICAMOS SI EL EMAIL YA EXISTE (Mantenido según tu código original)
        $existingUser = User::where('email', $request->email)->first();
        if ($existingUser) {
            return response()->json([
                'success' => false,
                'message' => 'Este correo ya está registrado.',
                'details' => 'El usuario "' . $existingUser->name . '" (' . $existingUser->role . ') ya existe con este email.'
            ], 422);
        }

        return DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'area' => $request->area,
                'semestre_id' => $request->semestre_id,
                'photo' => null
            ]);

            // === ASIGNACIÓN 100% MANUAL (Alumnos y Profesores) ===
            // AQUÍ VA EL BLOQUE:
        if ($request->filled('materias')) {
            // 1. Lo hace titular en la tabla 'subjects'
            if ($user->role === 'professor') {
                \App\Models\Subject::whereIn('id', $request->materias)
                       ->update(['professor_id' => $user->id]);
            }

            // 2. Lo registra en la tabla pivote para que aparezca en el 'index'
            $user->subjects()->sync($request->materias);
        }

            // === SUBIR FOTO Y GUARDAR EN LA BD ===
            if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
                $path = $request->file('photo')->store('photos', 'public');
                $user->photo = $path;
                $user->save();
            }

            $user->load('subjects');
            return response()->json([
                'success' => true,
                'message' => 'Usuario creado correctamente',
                'data' => $user->load('subjects')
            ], 201);
        }); 
    }

    public function show(string $id)
    {
        $user = User::select('id', 'name', 'email', 'role', 'area', 'photo', 'created_at')->find($id);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Usuario no encontrado'], 404);
        }
        $user->photo = $user->photo ? url('storage/' . $user->photo) : null;
        return response()->json(['success' => true, 'data' => $user]);
    }

    public function update(Request $request, string $id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Usuario no encontrado'], 404);
        }

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $id,
            // 'password' => 'sometimes|string|min:8|confirmed',
            'password' => 'sometimes|nullable|string|min:8',
            'role' => 'sometimes|in:admin,user,professor',
            'area' => 'sometimes|string',
            'semestre_id' => 'nullable|integer', // Nuevo: Permitir semestre
            'materias' => 'nullable|array',      // Nuevo: Permitir materias
            'materias.*' => 'integer|exists:subjects,id', // Validar que las materias existan

            'photo' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048'
        ]);

        $data = $request->only('name', 'email', 'role', 'area', 'semestre_id' );
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        }

        // 4. Actualización del usuario en la tabla principal
       $user->update($data);

        // 5. ASIGNACIÓN DE MATERIAS (La parte que faltaba)
        if ($request->has('materias')) {
            // sync() es vital: quita las materias anteriores y pone las nuevas
            $user->subjects()->sync($request->materias);
            
            // Si el usuario es profesor, actualizamos también la tabla subjects
            if ($user->role === 'professor') {
                // Limpiamos materias anteriores donde él era profesor
                \App\Models\Subject::where('professor_id', $user->id)->update(['professor_id' => null]);
                // Asignamos las nuevas
                \App\Models\Subject::whereIn('id', $request->materias)->update(['professor_id' => $user->id]);
            }
        }
        $user->refresh();
        $user->photo = $user->photo ? url('storage/' . $user->photo) : null;
        

        return response()->json([
        'success' => true, 
        'message' => 'Usuario y materias actualizados', 
        'data' => $user->load('subjects') // Cargamos las materias para confirmar en la respuesta
        ]);
    }   

    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->tokens()->delete();
        if ($user->photo && Storage::disk('public')->exists($user->photo)) {
            Storage::disk('public')->delete($user->photo);
        }
        $user->delete();
        return response()->json(['success' => true, 'message' => 'Usuario eliminado']);
    }

    public function updatePassword(Request $request, $id)
    {
        $request->validate(['password' => 'required|min:8|confirmed']);
        $user = User::findOrFail($id);
        $user->password = Hash::make($request->password);
        $user->save();
        return response()->json(['message' => 'Contraseña cambiada con éxito']);
    }

    public function registerProfessorWithMaterias(Request $request)
    {
        if ($request->has('subjects') && !$request->has('materias')) {
        $request->merge(['materias' => $request->subjects]);
        }

        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                // 'password' => 'required|confirmed|min:8',
                'password' => 'required|min:8',
                'role' => 'sometimes|in:admin,user,professor',
                'area' => 'required|in:Control,Sistemas,Telecomunicaciones',
                'materias' => 'required|array|min:1',
                'materias.*' => 'integer|exists:subjects,id',
                // 'subjects' => 'required|array|min:1',
                'photo' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048'
            ]);

            if (User::where('email', $request->email)->exists()) {
                return response()->json(['success' => false, 'message' => 'Este correo ya está registrado.'], 422);
            }

            return DB::transaction(function () use ($request) {
                $professor = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'role' => 'professor',
                    'area' => $request->area,
                ]);

                if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
                    $professor->photo = $request->file('photo')->store('photos', 'public');
                    $professor->save();
                }

                Subject::whereIn('id', $request->materias)
                        ->update(['professor_id' => $professor->id, 'description' => 'Clase dictada por ' . $professor->name]);

                // $professor->subjects()->attach($request->materias);
                $materiasIds = $request->input('materias');
                $professor->subjects()->sync($materiasIds);

                $professor->load('subjects');
                // $professor->refresh();

                // $userData = $professor->toArray();
                // // Generamos la URL completa para que Angular la muestre de inmediato
                // $userData['photo_url'] = $professor->photo ? url('storage/' . $professor->photo) : null;
                // $userData['subjects'] = $professor->subjects;

                return response()->json([
                    'success' => true,
                    'message' => 'Profesor registrado con éxito (incluyendo foto y materias)',
                    'user' => [
                            'id' => $professor->id,
                            'name' => $professor->name,
                            'email' => $professor->email,
                            'role' => $professor->role,
                            'area' => $professor->area,
                            'photo_url' => $professor->photo ? url('storage/' . $professor->photo) : null,
                            'subjects' => $professor->subjects // Esto confirma que se guardaron
                        ]
                    ], 201);
                }); 

        } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json(['success' => false, 'message' => 'Error de validación', 'errors' => $e->errors()], 422);

        } catch (\Exception $e) {
            Log::error('Error en registerProfessorWithMaterias: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error interno', 'error' => $e->getMessage()], 500);
        }
    }

    public function getCatalogoMaterias(Request $request) {
    $area = $request->query('area');
    $semestre = $request->query('semestre');
    $professorId = $request->query('professor_id'); // Recibimos el ID opcionalmente

    $materias = Subject::where('area', $area)
                ->where('semestre', $semestre)
                ->where(function($query) use ($professorId) {
                    $query->whereNull('professor_id') // Materias libres
                          ->orWhere('professor_id', $professorId); // O materias que ya son mías
                })
                ->select('id', 'name', 'semestre', 'professor_id')
                ->get();

    return response()->json($materias);
   }

 }
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\SubjectController;
use App\Http\Controllers\AntMediaWebhookController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\VodController;
use App\Http\Controllers\Api\SubjectRecordingController;
use App\Http\Controllers\SemestreController;
use App\Http\Controllers\Api\GrabacionesController;
use App\Models\Semestre;
use App\Http\Controllers\Api\RegistroController;
use App\Http\Controllers\Api\ProfessorController;
use App\Http\Controllers\MateriaController;

/*
|--------------------------------------------------------------------------
| RUTAS PÚBLICAS (NO REQUIEREN AUTENTICACIÓN)
|--------------------------------------------------------------------------
*/

// 1. Autenticación y Registro de Profesores
Route::post('/login', [AuthController::class, 'login']);
// Esta es la ruta que tu Angular está buscando y que ahora da error 404
// Route::get('/catalogo/materias', [MateriaController::class, 'getCatalogo']);
Route::get('/catalogo/materias', [UserController::class, 'getCatalogoMaterias']);
// Route::post('/professor-register', [ProfessorController::class, 'register']);
Route::post('/professor-register', [UserController::class, 'registerProfessorWithMaterias']);

// Mantenemos tu ruta informativa de GET pero actualizada
Route::get('/professor-register', function () {
    return response()->json([
        'message' => 'Usa POST para registrar un profesor',
        'endpoint' => 'POST /api/professor-register',
        'campos_requeridos' => ['name', 'email', 'password', 'password_confirmation', 'area', 'subjects'] 
    ]);
});

// 2. Catálogo para Registro (Semestres y Materias)
Route::get('/semestres', [SemestreController::class, 'index']);
Route::get('/subjects', [SubjectController::class, 'index']); 

Route::get('/datos-registro', function () {
    return Semestre::with('subjects')->get();
});

Route::post('/guardar-registro', [RegistroController::class, 'registrarMaterias']);

// 3. Webhook de Ant Media
Route::post('/webhook/antmedia/vod-ready', [AntMediaWebhookController::class, 'vodReady'])->name('webhook.vod-ready');
Route::get('/webhook/antmedia/vod-ready', function () {
    return response()->json([
        'success' => true,
        'message' => 'Webhook funcionando – solo acepta POST',
        'test' => '¡Todo OK! Ant Media puede enviar aquí'
    ]);
});

// 4. Estado de la API
Route::get('/status', function () {
    return response()->json(['status' => 'OK', 'message' => 'API funcionando', 'timestamp' => now()->toIso8601String()]);
});

/*
|--------------------------------------------------------------------------
| RUTAS PROTEGIDAS (REQUIEREN LOGIN CON SANCTUM)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // === USUARIOS ===
    Route::post('/profile/update-photo', [AuthController::class, 'updatePhoto']);
    Route::post('/users/{id}/assign-materias', [UserController::class, 'assignMaterias']);
    Route::apiResource('users', UserController::class);
    Route::put('/users/{id}/password', [UserController::class, 'updatePassword']);
    Route::get('/my-subjects', [UserController::class, 'getMySubjects']);

    // === MATERIAS Y SEMESTRES ===
  
    Route::post('/subjects', [SubjectController::class, 'store']);
    Route::delete('/subjects/{id}', [SubjectController::class, 'destroy']);
    Route::get('/subjects/latest-recording/{streamName}', [SubjectController::class, 'getLatestRecordingUrl']);

    // Operaciones de Cirugía para Semestres (Mantenimiento)
    Route::post('/semestres', [SemestreController::class, 'store']);
    Route::put('/semestres/{id}', [SemestreController::class, 'update']); 
    Route::delete('/semestres/{id}', [SemestreController::class, 'destroy']);
      
    Route::post('/configurar-academia', [SemestreController::class, 'store']);

    // === GRABACIONES Y VODS ===
    Route::get('/grabaciones-filtradas', [GrabacionesController::class, 'index']);
    Route::get('/subjects/{id}/recordings', [SubjectRecordingController::class, 'bySubject']);
    Route::get('/vod/list', [VodController::class, 'list']);
    Route::post('/vod/progress', [VodController::class, 'saveProgress']);
    Route::get('/vod/progress/{userId}/{vodName}', [VodController::class, 'getProgress']);

    // === DOCUMENTOS ===
    Route::post('/documents/upload', [DocumentController::class, 'upload']);
    
    // === LOGOUT ===
    Route::post('/logout', [AuthController::class, 'logout']);
});
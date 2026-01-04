<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str; // ← ESTO ES OBLIGATORIO
use Illuminate\Support\Facades\File; 
use App\Services\AntMediaService;
use Illuminate\Support\Facades\Auth; // Asegúrate de que esta línea esté presente si usas Auth::user() o Auth::id()
use Illuminate\Validation\ValidationException;

class SubjectController extends Controller
{

    protected $antMediaService;

    // 1. MODIFICACIÓN: CONSTRUCTOR para Inyectar el Servicio
    public function __construct(AntMediaService $antMediaService)
    {
        $this->antMediaService = $antMediaService;
    }

   // Método index - Mantenemos tu código base, pero añadimos el filtro por área
    public function index(Request $request)
    {
    $user = Auth::user(); 
    $areaSolicitada = $request->query('area');

    // Si NO hay usuario (para el registro o antes de loguearse)
    if (!$user) {
        // Entregamos TODO con 200 (OK). Así Angular no se asusta ni te saca.
         $query = Subject::query();
        if ($areaSolicitada) {
                $query->where('area', $areaSolicitada);
        }

        return response()->json(['data' => Subject::all()], 200);
    }

    // Si HAY usuario logueado, filtramos por su área
    $subjects = Subject::where('area', $user->area)->get();

    return response()->json(['data' => $subjects], 200);
    }

    public function store(Request $request)
    {
        // 🛑 Seguridad: Verificar si hay usuario logueado (necesario si la ruta está protegida)
        if (!Auth::check()) {
            return response()->json(['message' => 'No autenticado para esta acción.'], 401);
        }

        try {
            // 1. Validación (Usando solo campos que existen en tu DB: name, area)
            // Ya confirmamos que 'description' causa error, lo quitamos de la validación.
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string', // Lo mantenemos aquí si piensas añadirlo a la DB
                'area' => 'required|in:Control,Sistemas,Telecomunicaciones'
            ]);

            // 2. Generar el stream_name
            $streamName = strtolower($validatedData['area']) . '_' . Str::slug($validatedData['name']);

            // 3. Crear la materia: ¡INCLUYENDO el campo obligatorio 'last_vod_id'!
            $subject = Subject::create([
                'name' => $validatedData['name'],
                // NOTA: Si 'description' no está en tu DB, esta línea debe eliminarse.
                'description' => $validatedData['description'] ?? null, 
                'area' => $validatedData['area'],
                'stream_name' => $streamName,
                // 'last_vod_id' => 1, // <--- CAMPO OBLIGATORIO REQUERIDO POR TU DB (solución al 500)
                'has_vod' => 0,
            ]);
            
            // 4. Respuesta de éxito
            return response()->json([
                'success' => true,
                'message' => 'Materia creada correctamente',
                'data' => $subject
            ], 201);

        } catch (ValidationException $e) {
            // Captura errores de validación (422)
            return response()->json(['success' => false, 'message' => 'Error de validación.', 'errors' => $e->errors()], 422);

        } catch (\Exception $e) {
            // Captura errores internos (500)
            Log::error('Error al crear materia (500): ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error interno del servidor.'], 500);
        }
    }
    public function destroy($id)
     {
    $subject = Subject::findOrFail($id);
    $subject->delete();

    return response()->json([
        'success' => true,
        'message' => 'Materia eliminada correctamente'
    ]);
   }

   // =======================================================
    // ⬇️ NUEVA FUNCIÓN PARA BUSCAR LA ÚLTIMA GRABACIÓN ⬇️
    // =======================================================
    /**
     * Busca la URL del Video On Demand (VOD) más reciente en el servidor de streaming.
     */
    public function getLatestRecordingUrl($streamName)
    {
        // URL BASE (No cambia, es la IP de tu AMS)
        $vodBaseUrl = 'http://192.168.0.111:5080/LiveApp/streams/'; 
        
        // 1. Obtener la lista de VODs de AMS (a través de la red)
        $vodList = $this->antMediaService->getVodsList(); 
        
        if (empty($vodList)) {
            // Log::warning("AMS no devolvió VODs o la conexión falló. Revisar AntMediaService.php.");
            return response()->json(['url' => null]);
        }

        $matchingVods = [];

        foreach ($vodList as $vod) {
            $vodId = $vod['vodId'] ?? null; 
            
            // 2. Filtrar VODs que empiezan con el nombre del stream (ej: electronica_53-...)
            if ($vodId && str_starts_with($vodId, $streamName)) { 
                
                // Extraer el timestamp del nombre del archivo para ordenar
                // Ej: 'electronica_53-' [2025-12-10_22-41-19.123].mp4
                $timestampStart = strlen($streamName) + 1; 
                $timestampString = substr($vodId, $timestampStart, 23); 
                
                // Convertir la fecha a timestamp UNIX para una comparación fiable (ordenar por fecha)
                $date = \DateTime::createFromFormat('Y-m-d_H-i-s.u', $timestampString);
                
                $matchingVods[] = [
                    'name' => $vodId,
                    'timestamp' => $date ? $date->getTimestamp() : 0,
                ];
            }
        }

        // 3. Ordenar por fecha (timestamp) de forma descendente (el más reciente primero)
        if (empty($matchingVods)) {
            return response()->json(['url' => null]);
        }

        usort($matchingVods, function($a, $b) {
            return $b['timestamp'] <=> $a['timestamp']; 
        });

        // 4. Construir la URL completa
        $latestVodName = $matchingVods[0]['name'];
        $fullUrl = $vodBaseUrl . $latestVodName . '.mp4'; // AMS devuelve el ID, Angular espera el .mp4

        return response()->json(['url' => $fullUrl]);
    }
}





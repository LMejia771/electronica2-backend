<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Semestre;
use App\Models\Subject; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class SemestreController extends Controller
{
    // MÉTODO INDEX: Filtra por área para que Angular reciba solo lo que corresponde
    public function index(Request $request) {
        $area = $request->query('area');
        $query = Semestre::with('subjects');

        if (!empty($area)) {
            $query->where('area', $area);
        }

        return response()->json([
        'success' => true,
        'data' => $query->get() // Lo envolvemos en 'data' para que Angular lo lea fácil
       ], 200);
    }

    public function store(Request $request) {
        $request->validate([
            'semestre_nombre' => 'required|string',
            'area'            => 'required|string',
            'materias'        => 'required|array|min:1'
        ]);

        try {
            return DB::transaction(function () use ($request) {
                
                // Buscamos o creamos el semestre dentro de su área
                $semestre = Semestre::firstOrCreate([
                    'name' => $request->semestre_nombre,
                    'area' => $request->area,
                ]);

                if ($request->has('materias')) {
                    // Tu lógica de extracción de número de semestre
                    preg_match('/\d+/', $request->semestre_nombre, $matches);
                    $semestreNumero = isset($matches[0]) ? (int)$matches[0] : 1;

                    foreach ($request->materias as $nombreMateria) {
                        if (!empty($nombreMateria)) {
                            
                            // SOLUCIÓN AL SOLAPAMIENTO:
                            // Buscamos la materia por Nombre Y ÁREA. 
                            // Así "Cálculo I" de Sistemas será un ID diferente al de Control.
                            $materia = Subject::firstOrCreate(
                                [
                                    'name' => $nombreMateria,
                                    'area' => $request->area // Clave para evitar el solapamiento
                                ], 
                                [                                                           
                                    'semestre'      => $semestreNumero,
                                    'has_vod'       => false,
                                    'description'   => 'Carga académica automática',
                                    'last_vod_name' => '0',
                                    'stream_id'     => '0',
                                    'stream_name'   => '0'
                                ]
                            );
                            
                            // Vinculamos al semestre_id actual
                            $materia->semestre_id = $semestre->id;
                            $materia->save();
                        }
                    }
                }

                return response()->json([
                    'success' => true, 
                    'message' => 'Semestre y materias guardados correctamente',
                    'data' => $semestre->load('subjects')
                ], 201);
                
            }); 
        } catch (\Exception $e) {
            Log::error("Error en configurar-academia: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error interno en el servidor',
                'error'   => $e->getMessage() 
            ], 500);
        }
    }

    // MÉTODO UPDATE: Permite editar nombre y área
    public function update(Request $request, $id) {
        try {
            return DB::transaction(function () use ($request, $id) {
                // 1. Buscar el semestre existente
                $semestre = Semestre::findOrFail($id);

                /**
                 * 2. Actualizar datos básicos del semestre.
                 * Usamos 'name' => $request->semestre_nombre porque así 
                 * lo envías desde tu componente Angular.
                 */
                $semestre->update([
                    'name' => $request->semestre_nombre,
                    'area' => $request->area
                ]);

                // 3. ACTUALIZACIÓN DE MATERIAS (El paso que faltaba)
                if ($request->has('materias')) {
                    // Borramos las materias actuales vinculadas a este ID
                    // Esto elimina "Control VI" de la base de datos
                    Subject::where('semestre_id', $id)->delete();

                    // Creamos las materias nuevas (incluyendo "Máquinas")
                    foreach ($request->materias as $nombreMateria) {
                        if (!empty($nombreMateria)) {
                            Subject::create([
                                'name'        => $nombreMateria,
                                'area'        => $request->area,
                                'semestre_id' => $semestre->id,
                                // 'semestre'     => $semestre->name,
                                'semestre' => $semestre->id,
                                'description' => 'Materia actualizada'
                            ]);
                        }
                    }
                }

            // 4. Respuesta para Angular con los datos frescos
            return response()->json([
                'success' => true,
                'data'    => $semestre->load('subjects') ,
                'message' => 'Semestre y materias actualizados correctamente'
                
            ]);
        });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    // MÉTODO DESTROY: Elimina el semestre y limpia los vínculos de las materias
    public function destroy($id) {
        try {

            Subject::where('semestre_id', $id)->forceDelete();
            // DB::table('subjects')->where('semestre_id', $id)->delete();
            $semestre = Semestre::findOrFail($id);
                    

            $semestre->forceDelete();
            
            return response()->json([
                'success' => true,
                'message' => 'Semestre eliminado correctamente'
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
}
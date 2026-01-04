<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class AntMediaWebhookController extends Controller
{
    public function vodReady(Request $request)
    {
        $data = $request->all();
        Log::info('Webhook recibido', $data);

        // Ant Media puede enviar streamId o id, y a veces con espacios
        $streamId = $request->input('streamId');
        $vodName  = $request->input('vodName');

    if ($streamId && $vodName) {
        // Buscamos la materia por stream_name
        $subject = DB::table('subjects')->where('stream_name', $streamId)->first();

        if ($subject) {
            // Guardamos TODAS las grabaciones
            DB::table('subject_recordings')->insert([
                'subject_id' => $subject->id,
                'vod_name'    => $vodName,
                'recorded_at' => now()
            ]);

            // Actualizamos la última (para el botón rápido)
            DB::table('subjects')
              ->where('id', $subject->id)
              ->update(['ultima_grabacion' => $vodName]);
        }
    }

    return response()->json(['success' => true]);
        // LIMPIAMOS EL streamId: quitamos espacios, guiones, etc.
        $cleanStreamId = preg_replace('/[^a-zA-Z0-9]/', '', strtolower($rawStreamId));
        // Ej: "control 1" → "control1"
        // Ej: "sistemas-101" → "sistemas101"

        Log::info('Buscando materia con stream_name limpio', ['original' => $rawStreamId, 'limpio' => $cleanStreamId]);

        // BUSCAMOS CON EL stream_name LIMPIO
        // $subject = Subject::whereRaw('REPLACE(LOWER(stream_name), " ", "") = ?', [$cleanStreamId])
        //                  ->orWhere('stream_name', $rawStreamId)
        //                  ->orWhere('stream_name', $cleanStreamId)
        //                  ->first();

       $subject = Subject::where('stream_name', $cleanStreamId)
                 ->orWhere('stream_name', $rawStreamId)
                 ->orWhereRaw('LOWER(name) LIKE ?', ['%' . strtolower($rawStreamId) . '%'])
                 ->first();


        if (!$subject) {
            Log::warning('Materia NO encontrada', [
                'streamId_recibido' => $rawStreamId,
                'streamId_limpio' => $cleanStreamId,
                'todas_las_materias' => Subject::pluck('name', 'stream_name')->toArray()
            ]);
            return response()->json([
                'message' => 'Materia no encontrada',
                'streamId_recibido' => $rawStreamId,
                'streamId_limpio' => $cleanStreamId
            ], 404);
        }

        $subject->update([
            'last_vod_name' => $data['vodName'] ?? 'grabacion_' . now()->format('Y-m-d_His'),
            'last_vod_duration' => $data['duration'] ?? null,
            'last_vod_date' => now(),
            'has_vod' => true
        ]);

        Log::info('VOD creado correctamente', [
            'materia' => $subject->name,
            'stream_name' => $subject->stream_name
        ]);

        return response()->json([
            'success' => true,
            'message' => 'VOD procesado',
            'materia' => $subject->name
        ]);
    }
} 
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class VodController extends Controller
{
   public function list()
  {
        $user = auth('sanctum')->user();
        if (!$user) {
            return response()->json(['message' => 'No autenticado'], 401);
        }

        try {
            // IP CORRECTA DE TU ANT MEDIA
            $response = Http::timeout(15)->get('http://192.168.0.111:5080/LiveApp/rest/v2/vods/list/0/50');

            if ($response->failed()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se pudieron cargar las grabaciones'
                ], 500);
            }

            $vods = $response->json() ?? [];

            $grabaciones = array_map(function ($vod) {
                return [
                    'id'       => $vod['vodId'],
                    'vodName'  => $vod['vodName'],
                    'materia'  => $this->extraerMateria($vod['vodName']),
                    'fecha'    => date('d/m/Y H:i', $vod['creationDate'] / 1000),
                    'duracion' => $this->formatearDuracion($vod['duration'] ?? 0),
                    'url'      => "http://192.168.0.111:5080/LiveApp/streams/{$vod['vodName']}.mp4"
                ];
            }, $vods);

            return response()->json([
                'success'     => true,
                'grabaciones' => $grabaciones
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error conectando con Ant Media'
            ], 500);
        }
    }
  }
<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class AntMediaService
{
    // La IP donde está tu AMS, accesible desde tu PC con Windows.
    private $baseUrl = 'http://192.168.0.111:5080/LiveApp/rest/v2';
    
    // Si la API de AMS para listar VODs está protegida, pon la clave aquí. Si no, déjala vacía.
    private $apiKey = '12345678'; 
    protected $client;

    public function __construct()
    {
        // Inicializa el cliente HTTP
        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'timeout'  => 5.0, 
        ]);
    }

    /**
     * Obtiene la lista de todos los Video-On-Demand (VODs) de Ant Media Server a través de la red.
     */
    public function getVodsList()
    {
        try {
            // Llama al endpoint de AMS para listar todos los VODs
            $response = $this->client->get('vods/list', [
                // 'query' => [
                //     'apiKey' => $this->apiKey ],
                'headers' => [
                    'Accept' => 'application/json',
                    // Si el endpoint necesita autenticación, descomenta la línea de abajo.
                    // 'Authorization' => 'Basic ' . base64_encode('username:' . $this->apiKey), 
                ],
            ]);

            if ($response->getStatusCode() === 200) {
                // Decodifica la respuesta JSON de AMS y la devuelve como un array
                return json_decode($response->getBody()->getContents(), true);
            }
            
            // Si hay un error de conexión o el estado no es 200
            Log::error('Error de respuesta HTTP de AMS: ' . $response->getStatusCode());
            return [];
        } catch (\Exception $e) {
            // Si no se pudo conectar con el servidor AMS (ej: Firewall, IP incorrecta)
            Log::error('Fallo de conexión al obtener VODs de AMS: ' . $e->getMessage());
            return [];
        }
    }
}
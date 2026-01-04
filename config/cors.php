<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    */

    // Define qué rutas están protegidas por CORS. 
    // Usamos api/* y sanctum/csrf-cookie para el login [cite: 2025-12-17].
    'paths' => ['api/*', 'sanctum/csrf-cookie', 'login', 'logout'],

    'allowed_methods' => ['*'],

    // ¡ESTA ES LA PARTE CLAVE! 
    // Debes incluir tanto localhost como la IP de tu red [cite: 2025-12-17].
    'allowed_origins' => [
        'http://localhost:4200',
        'http://127.0.0.1:4200',
        'http://192.168.0.104:4200', 
    ],

    'allowed_origins_patterns' => [],

    // Permitimos todos los headers para evitar bloqueos por tokens o tipos de contenido [cite: 2025-12-17].
    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // OBLIGATORIO: Debe ser true para que Sanctum pueda enviar las cookies de sesión [cite: 2025-12-17].
    'supports_credentials' => true,

];
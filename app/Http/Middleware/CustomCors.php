<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomCors
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Headers CORS para TODAS las respuestas (incluyendo errores)
        $response->headers->set('Access-Control-Allow-Origin', 'http://192.168.0.104:4200');
        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With, X-XSRF-TOKEN');
        $response->headers->set('Access-Control-Allow-Credentials', 'true');
        $response->headers->set('Access-Control-Expose-Headers', 'Authorization');

        // Manejo de preflight (OPTIONS)
        if ($request->isMethod('OPTIONS')) {
            $response->setStatusCode(200);
            return $response;
        }

        return $response;
    }
}
<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    protected $except = [
        'admin/*', 
        'admin/login',
        'api/*',  // ← EXCLUYE TODA LA API
        'login',
        '/login'
    ];
}

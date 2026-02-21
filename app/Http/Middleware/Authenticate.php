<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    protected function redirectTo($request): ?string
    {
        // Se non è una richiesta JSON, manda alla login di Filament
        return $request->expectsJson() ? null : '/admin/login';
    }
}
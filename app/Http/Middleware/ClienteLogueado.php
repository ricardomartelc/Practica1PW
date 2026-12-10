<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// Solo deja pasar a quien ha iniciado sesión como CLIENTE (session cliente_id).
class ClienteLogueado
{
    public function handle(Request $request, Closure $next)
    {
        if (! session('cliente_id')) {
            return redirect()->route('login')
                ->with('problema', 'Para comprar tienes que iniciar sesión como cliente (o registrarte).');
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// Práctica 6 — Deja pasar a cualquier usuario registrado con sesión iniciada (cliente o vendedor).
class UsuarioLogueado
{
    public function handle(Request $request, Closure $next)
    {
        if (! session('cliente_id') && ! session('vendedor_id')) {
            return redirect()->route('login')
                ->with('problema', 'Para ver el muro tienes que iniciar sesión.');
        }

        return $next($request);
    }
}
